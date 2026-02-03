package actions

import (
	"encoding/json"
	"fmt"
	"log"
	"os"
	"os/exec"
	"regexp"
	"strings"
	"time"
)

// --- Structs ---

type DbStats struct {
	Uptime       string `json:"uptime"`
	Threads      int    `json:"threads"`
	Questions    int    `json:"questions"`
	SlowQueries  int    `json:"slow_queries"`
	OpenTables   int    `json:"open_tables"`
	Qps          float64 `json:"qps"`
	BufferPool   string `json:"buffer_pool_usage"`
	DiskUsage    string `json:"disk_usage"`
	Version      string `json:"version"`
	Status       string `json:"status"`
}

type DbBackupParams struct {
	Database string `json:"database"`
	Tenant   string `json:"tenant"`
	Type     string `json:"type"` // "demand" or "schedule"
}

// --- Helpers ---

// Validate identifiers to prevent SQL injection
func isValidIdentifier(s string) bool {
	matched, _ := regexp.MatchString(`^[a-zA-Z0-9_]+$`, s)
	return matched
}

func runMysql(query string) error {
	// Assumes root access via .my.cnf or passwordless local socket
	cmd := exec.Command("mysql", "-e", query)
	if out, err := cmd.CombinedOutput(); err != nil {
		return fmt.Errorf("mysql error: %v, output: %s", err, out)
	}
	return nil
}

// --- Actions ---

func GetDbStats(paramsRaw json.RawMessage) (any, error) {
	stats := DbStats{Status: "stopped"}

	// mysqladmin status
	// Output format: Uptime: 12345  Threads: 1  Questions: 123  Slow queries: 0  Opens: 123  Flush tables: 1  Open tables: 123  Queries per second avg: 0.123
	out, err := exec.Command("mysqladmin", "status").CombinedOutput()
	if err != nil {
		return stats, nil // Not running
	}

	stats.Status = "running"
	s := string(out)
	
	fmt.Sscanf(s, "Uptime: %s", &stats.Uptime) // Simple parse, might need regex for better accuracy
	
	// Regex parsing is safer
	parse := func(key string) int {
		re := regexp.MustCompile(key + `: (\d+)`)
		matches := re.FindStringSubmatch(s)
		if len(matches) > 1 {
			var val int
			fmt.Sscanf(matches[1], "%d", &val)
			return val
		}
		return 0
	}
	
	stats.Threads = parse("Threads")
	stats.Questions = parse("Questions")
	stats.SlowQueries = parse("Slow queries")
	stats.OpenTables = parse("Open tables")
	
	// QPS
	reQps := regexp.MustCompile(`Queries per second avg: ([\d.]+)`)
	matches := reQps.FindStringSubmatch(s)
	if len(matches) > 1 {
		fmt.Sscanf(matches[1], "%f", &stats.Qps)
	}

	// Version
	verOut, _ := exec.Command("mysql", "--version").CombinedOutput()
	stats.Version = strings.TrimSpace(string(verOut))

	return stats, nil
}

func ListDatabases(paramsRaw json.RawMessage) (any, error) {
	// We still rely on the JSON store for metadata (like tenant owner),
	// but we should verify against real DB or sync it.
	// For now, let's just return what's in the store, as 'CreateDatabase' updates it.
	// If we wanted to be purely real-time, we'd query 'SHOW DATABASES' and 'SELECT user FROM mysql.user'.
	
	dbs, err := loadDatabases()
	if err != nil {
		return nil, err
	}
	
	// Optional: verify existence in MySQL
	// ...

	return dbs, nil
}

func CreateDatabase(paramsRaw json.RawMessage) (any, error) {
	var p DbParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	if p.Name == "" || p.Username == "" || p.Password == "" {
		return nil, fmt.Errorf("name, username and password required")
	}

	if !isValidIdentifier(p.Name) || !isValidIdentifier(p.Username) {
		return nil, fmt.Errorf("invalid characters in name or username")
	}

	dbs, err := loadDatabases()
	if err != nil { return nil, err }

	// Check duplicates in store
	for _, db := range dbs {
		if db.Name == p.Name {
			return nil, fmt.Errorf("database already exists")
		}
	}

	// Real Creation
	// 1. Create DB
	if err := runMysql(fmt.Sprintf("CREATE DATABASE `%s`", p.Name)); err != nil {
		return nil, err
	}
	// 2. Create User
	// Note: In MariaDB/MySQL 8, syntax might vary slightly (IDENTIFIED BY).
	// This covers standard MySQL 5.7/8.0
	createUserQuery := fmt.Sprintf("CREATE USER '%s'@'localhost' IDENTIFIED BY '%s'", p.Username, p.Password)
	if err := runMysql(createUserQuery); err != nil {
		// Rollback DB?
		runMysql(fmt.Sprintf("DROP DATABASE `%s`", p.Name))
		return nil, fmt.Errorf("failed to create user: %v", err)
	}
	// 3. Grant
	grantQuery := fmt.Sprintf("GRANT ALL PRIVILEGES ON `%s`.* TO '%s'@'localhost'", p.Name, p.Username)
	if err := runMysql(grantQuery); err != nil {
		return nil, fmt.Errorf("failed to grant privileges: %v", err)
	}
	runMysql("FLUSH PRIVILEGES")

	p.ID = fmt.Sprintf("db_%d", time.Now().UnixNano())
	dbs = append(dbs, p)
	if err := saveDatabases(dbs); err != nil {
		return nil, err
	}

	return map[string]string{
		"status": "created", 
		"connection": fmt.Sprintf("mysql://%s:***@localhost/%s", p.Username, p.Name),
	}, nil
}

func DeleteDatabase(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Name string `json:"name"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	if !isValidIdentifier(p.Name) {
		return nil, fmt.Errorf("invalid database name")
	}

	dbs, err := loadDatabases()
	if err != nil { return nil, err }

	var newDbs []DbParams
	var targetDb *DbParams
	found := false
	for _, db := range dbs {
		if db.Name == p.Name {
			found = true
			targetDb = &db
			continue // Skip (Delete from store)
		}
		newDbs = append(newDbs, db)
	}

	if !found {
		return nil, fmt.Errorf("database not found in registry")
	}

	// Real Drop
	if err := runMysql(fmt.Sprintf("DROP DATABASE IF EXISTS `%s`", p.Name)); err != nil {
		return nil, err
	}
	if targetDb != nil {
		runMysql(fmt.Sprintf("DROP USER IF EXISTS '%s'@'localhost'", targetDb.Username))
	}

	if err := saveDatabases(newDbs); err != nil {
		return nil, err
	}

	log.Printf("Dropped database %s", p.Name)

	return map[string]string{"status": "deleted"}, nil
}

func CreateDbBackup(paramsRaw json.RawMessage) (any, error) {
	var p DbBackupParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}
	
	if !isValidIdentifier(p.Database) {
		return nil, fmt.Errorf("invalid database name")
	}

	backupDir := "/HPLpanel/backups"
	os.MkdirAll(backupDir, 0700)
	
	filename := fmt.Sprintf("%s_%s.sql.gz", p.Database, time.Now().Format("20060102_150405"))
	filepath := fmt.Sprintf("%s/%s", backupDir, filename)

	// mysqldump | gzip > file
	cmd := exec.Command("sh", "-c", fmt.Sprintf("mysqldump %s | gzip > %s", p.Database, filepath))
	if err := cmd.Run(); err != nil {
		return nil, fmt.Errorf("backup failed: %v", err)
	}
	
	// Get size
	fi, _ := os.Stat(filepath)
	size := "0B"
	if fi != nil {
		size = fmt.Sprintf("%.2fMB", float64(fi.Size())/1024/1024)
	}

	return map[string]string{
		"status": "success", 
		"file": filepath,
		"size": size,
	}, nil
}

func RestoreDbBackup(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Database string `json:"database"`
		File     string `json:"file"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}
	
	if !isValidIdentifier(p.Database) {
		return nil, fmt.Errorf("invalid database name")
	}
	
	// Security check for file path
	if strings.Contains(p.File, "..") {
		return nil, fmt.Errorf("invalid file path")
	}

	// gunzip < file | mysql db
	cmd := exec.Command("sh", "-c", fmt.Sprintf("gunzip < %s | mysql %s", p.File, p.Database))
	if err := cmd.Run(); err != nil {
		return nil, fmt.Errorf("restore failed: %v", err)
	}
	
	return map[string]string{"status": "restored"}, nil
}

func GetSlowQueryLog(paramsRaw json.RawMessage) (any, error) {
	// Real implementation would read the slow query log file defined in my.cnf
	// For now, return empty or implement file reading if path is known
	return []map[string]string{}, nil
}
