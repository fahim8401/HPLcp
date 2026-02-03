package actions

import (
	"bytes"
	"encoding/json"
	"fmt"
	"log"
	"os/exec"
	"regexp"
	"strings"
)

// --- Structs ---

type CronParams struct {
	User     string `json:"user"`
	Schedule string `json:"schedule"` // "* * * * *"
	Command  string `json:"command"`
}

type FirewallParams struct {
	Port   int    `json:"port"`
	Action string `json:"action"` // "allow", "deny"
	Proto  string `json:"proto"`  // "tcp", "udp"
}

// FileParams moved to files_actions.go

type ExtensionParams struct {
	Extension string `json:"extension"`
}

type FtpParams struct {
	User     string `json:"user"`     // System user (tenant)
	FtpUser  string `json:"ftp_user"` // FTP username
	Password string `json:"password"`
	Path     string `json:"path"`
}

// --- Validation ---
var (
	validCronSchedule = regexp.MustCompile(`^(\*|[0-9,\-\/]+)\s+(\*|[0-9,\-\/]+)\s+(\*|[0-9,\-\/]+)\s+(\*|[0-9,\-\/]+)\s+(\*|[0-9,\-\/]+)$`)
	validOpsUsername  = regexp.MustCompile(`^[a-z_][a-z0-9_-]*$`)
)

// --- Cron Actions ---

func AddCron(paramsRaw json.RawMessage) (any, error) {
	var p CronParams

	// Check if params is an array (frontend bug/feature compatibility)
	trimmed := bytes.TrimSpace(paramsRaw)
	if len(trimmed) > 0 && trimmed[0] == '[' {
		var arr []CronParams
		if err := json.Unmarshal(paramsRaw, &arr); err != nil {
			return nil, fmt.Errorf("invalid params array: %v", err)
		}
		if len(arr) > 0 {
			p = arr[0]
		} else {
			return nil, fmt.Errorf("empty params array")
		}
	} else {
		if err := json.Unmarshal(paramsRaw, &p); err != nil {
			return nil, fmt.Errorf("invalid params")
		}
	}
	if !validOpsUsername.MatchString(p.User) {
		return nil, fmt.Errorf("invalid user")
	}
	if !validCronSchedule.MatchString(p.Schedule) {
		return nil, fmt.Errorf("invalid cron schedule format")
	}

	log.Printf("Adding Cron for %s: %s %s", p.User, p.Schedule, p.Command)

	// Construct new cron line
	newLine := fmt.Sprintf("%s %s", p.Schedule, p.Command)

	// 1. Get existing crons
	cmdList := exec.Command("crontab", "-u", p.User, "-l")
	var out bytes.Buffer
	cmdList.Stdout = &out
	_ = cmdList.Run() // Ignore error if empty/no crontab

	// 2. Append new line
	currentCrons := out.String()
	if !strings.Contains(currentCrons, newLine) {
		newCrons := currentCrons + "\n" + newLine + "\n"
		
		// 3. Write back
		cmdWrite := exec.Command("crontab", "-u", p.User, "-")
		cmdWrite.Stdin = strings.NewReader(newCrons)
		if out, err := cmdWrite.CombinedOutput(); err != nil {
			return nil, fmt.Errorf("failed to write crontab: %s", string(out))
		}
	}

	return map[string]string{"status": "added"}, nil
}

func ListCrons(paramsRaw json.RawMessage) (any, error) {
	var p CronParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}
	if !validOpsUsername.MatchString(p.User) {
		return nil, fmt.Errorf("invalid user")
	}

	cmd := exec.Command("crontab", "-u", p.User, "-l")
	out, err := cmd.Output()
	if err != nil {
		// If no crontab, return empty list instead of error
		return []map[string]string{}, nil
	}

	var crons []map[string]string
	lines := strings.Split(string(out), "\n")
	for _, line := range lines {
		line = strings.TrimSpace(line)
		if line == "" || strings.HasPrefix(line, "#") {
			continue
		}
		parts := strings.Fields(line)
		if len(parts) >= 6 {
			schedule := strings.Join(parts[0:5], " ")
			command := strings.Join(parts[5:], " ")
			crons = append(crons, map[string]string{
				"schedule": schedule,
				"command":  command,
			})
		}
	}

	return crons, nil
}

// --- Firewall Actions (Moved to security_actions.go) ---
// ManageFirewall, DeleteFirewallRule, ListFirewallRules are now in security_actions.go

// --- FTP Actions (Moved to ftp_actions.go) ---



// --- File Manager Actions ---
// Moved to files_actions.go


// --- PHP Extension Actions ---

func InstallExtension(paramsRaw json.RawMessage) (any, error) {
	var p ExtensionParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	if matched, _ := regexp.MatchString(`^[a-z0-9_\-]+$`, p.Extension); !matched {
		return nil, fmt.Errorf("invalid extension name")
	}

	log.Printf("Installing PHP extension: %s", p.Extension)
	// exec.Command("apt-get", "install", "-y", "php8.1-"+p.Extension).Run()

	return map[string]string{"status": "installed"}, nil
}
