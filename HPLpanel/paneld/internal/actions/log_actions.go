package actions

import (
	"bufio"
	"bytes"
	"encoding/json"
	"fmt"
	"log"
	"os"
	"os/exec"
	"path/filepath"
	"strings"
	"time"
)

// --- Structs ---

type LogSearchParams struct {
	Source    string `json:"source"`
	Tenant    string `json:"tenant"`
	Query     string `json:"query,omitempty"`
	Lines     int    `json:"lines,omitempty"`
	Offset    int64  `json:"offset,omitempty"`
}

type LogEntry struct {
	Timestamp string `json:"timestamp"`
	Level     string `json:"level"` // INFO, ERROR, WARN
	Message   string `json:"message"`
	Raw       string `json:"raw"`
}

type LogOverviewStats struct {
	TotalSize      string `json:"total_size"`
	ErrorCount     int    `json:"error_count"`
	RecentEvents   []LogEntry `json:"recent_events"`
	Sources        []string   `json:"sources"`
}

// --- Configuration ---

var SystemLogMap = map[string]string{
	"nginx.access":  "/var/log/nginx/access.log",
	"nginx.error":   "/var/log/nginx/error.log",
	"php.error":     "/var/log/php8.1-fpm.log", // Assumption
	"mariadb.error": "/var/log/mysql/error.log",
	"syslog":        "/var/log/syslog",
	"auth.log":      "/var/log/auth.log",
	"ufw":           "/var/log/ufw.log",
}

func resolveLogPath(source string, tenant string) (string, error) {
	// 1. System Logs
	if path, ok := SystemLogMap[source]; ok {
		// Only admin can access system logs. 
		// If tenant is "admin" or empty, allow access.
		if tenant != "" && tenant != "admin" {
			return "", fmt.Errorf("access denied to system logs")
		}
		if _, err := os.Stat(path); os.IsNotExist(err) {
			// Instead of erroring, return empty string or create it?
			// Better to just return error so UI knows it's missing, 
			// but for "Unknown error" debugging, maybe we should be more graceful?
			// Let's stick to error but make sure it's clear.
			return "", fmt.Errorf("log file not found: %s", path)
		}
		return path, nil
	}

	// 2. Tenant Logs
	if tenant != "" && tenant != "admin" {
		// e.g. /home/tenant/logs/website.access.log
		// Validate source filename to prevent traversal
		if strings.Contains(source, "/") || strings.Contains(source, "..") {
			return "", fmt.Errorf("invalid log source name")
		}
		
		// Construct path
		// Assuming standard structure: /home/<tenant>/logs/<source>
		// or /home/<tenant>/web/<domain>/logs/<source>
		// Let's assume a centralized log dir per tenant for now:
		logDir := fmt.Sprintf("/home/%s/logs", tenant)
		logPath := filepath.Join(logDir, source)
		
		if _, err := os.Stat(logPath); os.IsNotExist(err) {
			return "", fmt.Errorf("log file not found: %s", logPath)
		}
		
		// Double check it's within tenant home
		if !strings.HasPrefix(logPath, fmt.Sprintf("/home/%s/", tenant)) {
			return "", fmt.Errorf("access denied")
		}
		
		return logPath, nil
	}

	return "", fmt.Errorf("unknown log source: %s", source)
}

func parseLogLine(line string) LogEntry {
	// Very basic parser, tries to guess timestamp and level
	// Real implementation would need regex per log type
	
	entry := LogEntry{
		Raw: line,
		Level: "INFO", // Default
	}
	
	lowerLine := strings.ToLower(line)
	if strings.Contains(lowerLine, "error") || strings.Contains(lowerLine, "fail") {
		entry.Level = "ERROR"
	} else if strings.Contains(lowerLine, "warn") {
		entry.Level = "WARN"
	}

	// Try to extract timestamp (first few tokens usually)
	// This is brittle but better than nothing
	parts := strings.Fields(line)
	if len(parts) > 2 {
		entry.Timestamp = parts[0] + " " + parts[1] // Guess
		entry.Message = strings.Join(parts[2:], " ")
	} else {
		entry.Message = line
	}

	return entry
}

// --- Actions ---

func GetLogSources(paramsRaw json.RawMessage) (any, error) {
	var sources []string
	for k := range SystemLogMap {
		sources = append(sources, k)
	}
	// TODO: Add discovery of tenant logs if tenant param provided
	return sources, nil
}

func TailLogs(paramsRaw json.RawMessage) (any, error) {
	var p LogSearchParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	limit := p.Lines
	if limit <= 0 { limit = 50 }
	if limit > 1000 { limit = 1000 }

	logPath, err := resolveLogPath(p.Source, p.Tenant)
	if err != nil {
		return nil, err
	}

	// Use system tail command
	cmd := exec.Command("tail", "-n", fmt.Sprintf("%d", limit), logPath)
	out, err := cmd.CombinedOutput()
	if err != nil {
		return nil, fmt.Errorf("failed to tail logs: %v", err)
	}

	var logs []LogEntry
	scanner := bufio.NewScanner(bytes.NewReader(out))
	for scanner.Scan() {
		logs = append(logs, parseLogLine(scanner.Text()))
	}

	return logs, nil
}

func SearchLogs(paramsRaw json.RawMessage) (any, error) {
	var p LogSearchParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	logPath, err := resolveLogPath(p.Source, p.Tenant)
	if err != nil {
		return nil, err
	}

	log.Printf("Searching logs: source=%s query='%s'", p.Source, p.Query)
	
	// Use grep
	// -i: case insensitive
	// -m: max count (limit)
	cmd := exec.Command("grep", "-i", "-m", "100", p.Query, logPath)
	out, err := cmd.CombinedOutput()
	// Grep returns exit code 1 if no matches found, which isn't an error for us
	if err != nil && cmd.ProcessState.ExitCode() != 1 {
		return nil, fmt.Errorf("search failed: %v", err)
	}

	var logs []LogEntry
	scanner := bufio.NewScanner(bytes.NewReader(out))
	for scanner.Scan() {
		logs = append(logs, parseLogLine(scanner.Text()))
	}

	return logs, nil
}

func RotateLogs(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Source string `json:"source"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}
	
	// Only allow rotation of known system logs via logrotate
	// This usually requires root, so paneld must run as root
	
	// 1. Map source to logrotate config file
	// This is a guess/simplification. Real mapping needed.
	// e.g. "nginx" -> /etc/logrotate.d/nginx
	configName := strings.Split(p.Source, ".")[0]
	configPath := "/etc/logrotate.d/" + configName
	
	if _, err := os.Stat(configPath); os.IsNotExist(err) {
		return nil, fmt.Errorf("rotation config not found for %s", configName)
	}

	log.Printf("Rotating log: %s using %s", p.Source, configPath)
	
	cmd := exec.Command("logrotate", "-f", configPath)
	if out, err := cmd.CombinedOutput(); err != nil {
		return nil, fmt.Errorf("rotation failed: %v, output: %s", err, string(out))
	}
	
	return map[string]string{"status": "rotated"}, nil
}

func GetLogOverview(paramsRaw json.RawMessage) (any, error) {
	// Gather real stats
	var totalSize int64
	var errorCount int
	var sources []string
	var recentEvents []LogEntry

	for k, path := range SystemLogMap {
		info, err := os.Stat(path)
		if err == nil {
			totalSize += info.Size()
			sources = append(sources, k)
			
			// Grep for recent errors (last 10 lines)
			cmd := exec.Command("bash", "-c", fmt.Sprintf("tail -n 50 %s | grep -i 'error' | tail -n 5", path))
			out, _ := cmd.CombinedOutput()
			scanner := bufio.NewScanner(bytes.NewReader(out))
			for scanner.Scan() {
				text := scanner.Text()
				if text != "" {
					errorCount++
					recentEvents = append(recentEvents, parseLogLine(text))
				}
			}
		}
	}

	return LogOverviewStats{
		TotalSize:      fmt.Sprintf("%d MB", totalSize/1024/1024),
		ErrorCount:     errorCount,
		Sources:        sources,
		RecentEvents:   recentEvents,
	}, nil
}

func ExportLogs(paramsRaw json.RawMessage) (any, error) {
	var p LogSearchParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}
	
	logPath, err := resolveLogPath(p.Source, p.Tenant)
	if err != nil {
		return nil, err
	}
	
	// Create export directory if not exists
	exportDir := "/HPLpanel/paneld/data/exports"
	if err := os.MkdirAll(exportDir, 0755); err != nil {
		return nil, fmt.Errorf("failed to create export dir: %v", err)
	}

	filename := fmt.Sprintf("export_%s_%d.txt", strings.ReplaceAll(p.Source, ".", "_"), time.Now().Unix())
	destPath := filepath.Join(exportDir, filename)

	// Copy file (filtering optional but skipping for now)
	// Just simple cp for full log export
	// For large files, this might be slow.
	cmd := exec.Command("cp", logPath, destPath)
	if err := cmd.Run(); err != nil {
		return nil, fmt.Errorf("export failed: %v", err)
	}
	
	// In a real app, you'd serve this via a static file handler or dedicated download endpoint
	// We return the path relative to the panel's data/public root
	
	return map[string]string{
		"status": "ready",
		"download_url": "/api/download/exports/" + filename, // Requires handler setup in main.go
		"expires_in": "1h",
	}, nil
}
