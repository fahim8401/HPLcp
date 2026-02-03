package actions

import (
	"encoding/json"
	"fmt"
	"log"
	"os/exec"
	"regexp"
	"strings"
	"time"
)

// --- Structs ---

type CronJob struct {
	ID          string `json:"id"`
	Name        string `json:"name"`
	Tenant      string `json:"tenant"`
	Website     string `json:"website"`
	Schedule    string `json:"schedule"` // "* * * * *"
	Type        string `json:"type"`     // "url", "php", "command"
	Command     string `json:"command"`  // The actual command or URL
	Status      string `json:"status"`   // "enabled", "disabled"
	LastRun     string `json:"last_run"`
	NextRun     string `json:"next_run"`
	LastResult  string `json:"last_result"` // "success", "failed"
}

type CronStatus struct {
	ServiceStatus string `json:"service_status"` // "active", "failed"
	TotalJobs     int    `json:"total_jobs"`
	FailingJobs   int    `json:"failing_jobs"`
}

type CronRunLog struct {
	ID        string `json:"id"`
	JobID     string `json:"job_id"`
	StartTime string `json:"start_time"`
	Duration  string `json:"duration"`
	Status    string `json:"status"` // "success", "failed", "timeout"
	Output    string `json:"output"` // Truncated output
}

// --- Helpers ---

func getCrontab(user string) ([]string, error) {
	cmd := exec.Command("crontab", "-u", user, "-l")
	output, err := cmd.CombinedOutput()
	if err != nil {
		// crontab -l returns exit status 1 if no crontab exists for user
		// We check for "no crontab" string OR exit code 1
		outputStr := string(output)
		if strings.Contains(outputStr, "no crontab for") || cmd.ProcessState.ExitCode() == 1 {
			return []string{}, nil
		}
		return nil, err
	}
	lines := strings.Split(strings.TrimSpace(string(output)), "\n")
	var cleaned []string
	for _, line := range lines {
		if strings.TrimSpace(line) != "" {
			cleaned = append(cleaned, line)
		}
	}
	return cleaned, nil
}

func saveCrontab(user string, lines []string) error {
	content := strings.Join(lines, "\n") + "\n"
	cmd := exec.Command("crontab", "-u", user, "-")
	cmd.Stdin = strings.NewReader(content)
	output, err := cmd.CombinedOutput()
	if err != nil {
		return fmt.Errorf("failed to save crontab: %s", string(output))
	}
	return nil
}

// Helper to parse line for metadata
// Expected format: <schedule> <command> # HPLPANEL_ID:<id> HPLPANEL_NAME:<name>
var metadataRegex = regexp.MustCompile(`# HPLPANEL_ID:(\S+) HPLPANEL_NAME:(.*)$`)

func parseCronLine(line string, tenant string) CronJob {
	job := CronJob{
		Tenant: tenant,
		Status: "enabled",
	}

	if strings.HasPrefix(strings.TrimSpace(line), "#") {
		// Check if it's a disabled job
		if strings.Contains(line, "HPLPANEL_ID") {
			job.Status = "disabled"
			line = strings.TrimPrefix(strings.TrimSpace(line), "#")
			line = strings.TrimSpace(line)
		} else {
			// Just a comment, return empty
			return CronJob{}
		}
	}

	// Extract metadata
	matches := metadataRegex.FindStringSubmatch(line)
	if len(matches) > 2 {
		job.ID = matches[1]
		job.Name = strings.TrimSpace(matches[2])
		// Remove metadata from line to get schedule/command
		line = strings.TrimSpace(line[:strings.Index(line, "# HPLPANEL")])
	} else {
		// Legacy or external job
		job.ID = fmt.Sprintf("ext_%d", time.Now().UnixNano()) // Unstable ID
		job.Name = "System Job"
	}

	// Split schedule and command
	// Schedule is first 5 parts
	parts := strings.Fields(line)
	if len(parts) >= 6 {
		job.Schedule = strings.Join(parts[:5], " ")
		job.Command = strings.Join(parts[5:], " ")
	} else {
		job.Command = line // Malformed
	}

	return job
}

// --- Actions ---

func GetCronStatus(paramsRaw json.RawMessage) (any, error) {
	// Check if cron service is running
	cmd := exec.Command("systemctl", "is-active", "cron")
	status := "active"
	if err := cmd.Run(); err != nil {
		status = "failed"
	}

	return CronStatus{
		ServiceStatus: status,
		TotalJobs:     0, // In real impl, we'd iterate all users to count
		FailingJobs:   0,
	}, nil
}

func ListCronJobs(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Tenant string `json:"tenant"` // Optional filter
	}
	// Ignore error if params are empty
	_ = json.Unmarshal(paramsRaw, &p)

	if p.Tenant == "" {
		return []CronJob{}, nil // Cannot list all without tenant in this simple impl
	}

	targetUser := p.Tenant
	if p.Tenant == "admin" {
		targetUser = "root"
	}

	lines, err := getCrontab(targetUser)
	if err != nil {
		return nil, fmt.Errorf("failed to list cron jobs: %v", err)
	}

	jobs := []CronJob{}
	for _, line := range lines {
		job := parseCronLine(line, p.Tenant)
		if job.Command != "" {
			jobs = append(jobs, job)
		}
	}
	return jobs, nil
}

func CreateCronJob(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Name     string `json:"name"`
		Tenant   string `json:"tenant"`
		Schedule string `json:"schedule"`
		Type     string `json:"type"`
		Command  string `json:"command"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	if p.Name == "" || p.Schedule == "" || p.Command == "" {
		return nil, fmt.Errorf("missing required fields")
	}

	// Validate user exists
	targetUser := p.Tenant
	if p.Tenant == "admin" {
		targetUser = "root"
	}

	if err := exec.Command("id", targetUser).Run(); err != nil {
		return nil, fmt.Errorf("tenant user %s does not exist", targetUser)
	}

	lines, err := getCrontab(targetUser)
	if err != nil {
		return nil, err
	}

	// Generate ID
	id := fmt.Sprintf("cron_%d", time.Now().Unix())

	// Construct cron line
	// Format: <schedule> <command> # HPLPANEL_ID:<id> HPLPANEL_NAME:<name>
	cronLine := fmt.Sprintf("%s %s # HPLPANEL_ID:%s HPLPANEL_NAME:%s", p.Schedule, p.Command, id, p.Name)
	lines = append(lines, cronLine)

	if err := saveCrontab(targetUser, lines); err != nil {
		return nil, err
	}

	log.Printf("Created Cron Job: %s for %s", p.Name, targetUser)
	return map[string]string{"status": "created", "id": id}, nil
}

func ToggleCronJob(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		ID     string `json:"id"`
		Tenant string `json:"tenant"`
		Enable bool   `json:"enable"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	targetUser := p.Tenant
	if p.Tenant == "admin" {
		targetUser = "root"
	}

	lines, err := getCrontab(targetUser)
	if err != nil {
		return nil, err
	}

	newLines := []string{}
	found := false

	for _, line := range lines {
		if strings.Contains(line, fmt.Sprintf("HPLPANEL_ID:%s", p.ID)) {
			found = true
			if p.Enable {
				// Enable: Remove leading # if present
				line = strings.TrimPrefix(strings.TrimSpace(line), "#")
				line = strings.TrimSpace(line)
			} else {
				// Disable: Add leading # if not present
				if !strings.HasPrefix(strings.TrimSpace(line), "#") {
					line = "# " + line
				}
			}
		}
		newLines = append(newLines, line)
	}

	if !found {
		return nil, fmt.Errorf("job not found")
	}

	if err := saveCrontab(targetUser, newLines); err != nil {
		return nil, err
	}

	return map[string]string{"status": "updated"}, nil
}

func RunCronJob(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		ID     string `json:"id"`
		Tenant string `json:"tenant"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	targetUser := p.Tenant
	if p.Tenant == "admin" {
		targetUser = "root"
	}

	// Find job to get command
	lines, err := getCrontab(targetUser)
	if err != nil {
		return nil, err
	}

	var command string
	for _, line := range lines {
		if strings.Contains(line, fmt.Sprintf("HPLPANEL_ID:%s", p.ID)) {
			job := parseCronLine(line, targetUser)
			command = job.Command
			break
		}
	}

	if command == "" {
		return nil, fmt.Errorf("job not found")
	}

	// Execute as user
	// su - <user> -c "<command>"
	log.Printf("Running cron job manual: %s as %s", command, targetUser)
	cmd := exec.Command("su", "-", targetUser, "-c", command)
	output, err := cmd.CombinedOutput()
	status := "success"
	if err != nil {
		status = "failed"
	}

	return CronRunLog{
		ID:        fmt.Sprintf("run_%d", time.Now().Unix()),
		JobID:     p.ID,
		StartTime: time.Now().Format(time.RFC3339),
		Status:    status,
		Output:    string(output),
	}, nil
}

func DeleteCronJob(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		ID     string `json:"id"`
		Tenant string `json:"tenant"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	targetUser := p.Tenant
	if p.Tenant == "admin" {
		targetUser = "root"
	}

	lines, err := getCrontab(targetUser)
	if err != nil {
		return nil, err
	}

	newLines := []string{}
	found := false

	for _, line := range lines {
		if strings.Contains(line, fmt.Sprintf("HPLPANEL_ID:%s", p.ID)) {
			found = true
			continue // Skip adding this line
		}
		newLines = append(newLines, line)
	}

	if !found {
		return nil, fmt.Errorf("job not found")
	}

	if err := saveCrontab(targetUser, newLines); err != nil {
		return nil, err
	}

	return map[string]string{"status": "deleted"}, nil
}

func GetCronHistory(paramsRaw json.RawMessage) (any, error) {
	// In real system, we'd need to parse syslog or a custom log file
	// For now, return empty list instead of mock
	return []CronRunLog{}, nil
}
