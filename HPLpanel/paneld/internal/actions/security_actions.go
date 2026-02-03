package actions

import (
	"encoding/json"
	"fmt"
	"os"
	"os/exec"
	"regexp"
	"strings"
)

// SecurityStatus holds aggregated security metrics
type SecurityStatus struct {
	Firewall FirewallStatus `json:"firewall"`
	SSH      SSHStatus      `json:"ssh"`
	Fail2Ban Fail2BanStatus `json:"fail2ban"`
}

type FirewallStatus struct {
	Enabled bool     `json:"enabled"`
	Rules   []string `json:"rules"`
}

type SSHStatus struct {
	Port         string `json:"port"`
	RootLogin    bool   `json:"root_login"`
	PasswordAuth bool   `json:"password_auth"`
}

type Fail2BanStatus struct {
	Enabled     bool     `json:"enabled"`
	Jails       []string `json:"jails"`
	BannedCount int      `json:"banned_count"`
}

// GetSecurityStatus aggregates system security state
func GetSecurityStatus(paramsRaw json.RawMessage) (any, error) {
	status := SecurityStatus{}

	// 1. Firewall (UFW)
	// Check if active
	cmd := exec.Command("ufw", "status")
	out, err := cmd.Output()
	if err == nil {
		if strings.Contains(string(out), "Status: active") {
			status.Firewall.Enabled = true
			// Parse rules (simple)
			lines := strings.Split(string(out), "\n")
			for _, line := range lines {
				if strings.Contains(line, "ALLOW") {
					status.Firewall.Rules = append(status.Firewall.Rules, strings.TrimSpace(line))
				}
			}
		} else {
			status.Firewall.Enabled = false
		}
	}

	// 2. SSH Config
	// Read /etc/ssh/sshd_config
	sshConfig, err := os.ReadFile("/etc/ssh/sshd_config")
	if err == nil {
		configStr := string(sshConfig)
		
		// Port
		portRegex := regexp.MustCompile(`(?m)^Port\s+(\d+)`)
		if match := portRegex.FindStringSubmatch(configStr); len(match) > 1 {
			status.SSH.Port = match[1]
		} else {
			status.SSH.Port = "22" // Default
		}

		// Root Login
		rootRegex := regexp.MustCompile(`(?m)^PermitRootLogin\s+(yes|no|prohibit-password)`)
		if match := rootRegex.FindStringSubmatch(configStr); len(match) > 1 {
			status.SSH.RootLogin = match[1] == "yes"
		} else {
			status.SSH.RootLogin = true // Default is often yes/prohibit-password
		}

		// Password Auth
		passRegex := regexp.MustCompile(`(?m)^PasswordAuthentication\s+(yes|no)`)
		if match := passRegex.FindStringSubmatch(configStr); len(match) > 1 {
			status.SSH.PasswordAuth = match[1] == "yes"
		} else {
			status.SSH.PasswordAuth = true // Default
		}
	}

	// 3. Fail2Ban
	// Check service
	cmd = exec.Command("systemctl", "is-active", "fail2ban")
	if err := cmd.Run(); err == nil {
		status.Fail2Ban.Enabled = true
		
		// Get jails
		cmd = exec.Command("fail2ban-client", "status")
		out, err = cmd.Output()
		if err == nil {
			// Parse jails list "Jail list: sshd, nginx-http-auth"
			jailRegex := regexp.MustCompile(`Jail list:\s+(.*)`)
			if match := jailRegex.FindStringSubmatch(string(out)); len(match) > 1 {
				jails := strings.Split(match[1], ",")
				for _, j := range jails {
					status.Fail2Ban.Jails = append(status.Fail2Ban.Jails, strings.TrimSpace(j))
				}
			}
		}
	} else {
		status.Fail2Ban.Enabled = false
	}

	return status, nil
}

// ManageFirewall handles UFW commands
func ManageFirewall(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Action string `json:"action"` // enable, disable, add_rule
		Port   string `json:"port,omitempty"`
		Proto  string `json:"proto,omitempty"` // tcp, udp
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	switch p.Action {
	case "enable":
		// ufw --force enable
		exec.Command("ufw", "--force", "enable").Run()
	case "disable":
		exec.Command("ufw", "disable").Run()
	case "add_rule":
		// Validate port
		if matched, _ := regexp.MatchString(`^\d+$`, p.Port); !matched {
			return nil, fmt.Errorf("invalid port")
		}
		// ufw allow <port>/<proto>
		rule := p.Port
		if p.Proto != "" {
			rule += "/" + p.Proto
		}
		exec.Command("ufw", "allow", rule).Run()
	}

	return map[string]string{"status": "ok"}, nil
}

// ManageSSH handles sshd_config updates
func ManageSSH(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Setting string `json:"setting"` // port, root_login, password_auth
		Value   string `json:"value"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}
    
	configPath := "/etc/ssh/sshd_config"
	contentBytes, err := os.ReadFile(configPath)
	if err != nil {
		return nil, fmt.Errorf("failed to read sshd_config: %v", err)
	}
	content := string(contentBytes)
	lines := strings.Split(content, "\n")
	newLines := []string{}
	found := false

	// Helper to determine if we should modify the line
	// We want to match: ^Setting\s+... or ^#Setting\s+...
	
	targetKey := ""
	newValue := ""

	switch p.Setting {
	case "port":
		if matched, _ := regexp.MatchString(`^\d+$`, p.Value); !matched {
			return nil, fmt.Errorf("invalid port")
		}
		targetKey = "Port"
		newValue = p.Value
	case "root_login":
		if p.Value != "yes" && p.Value != "no" && p.Value != "prohibit-password" {
			return nil, fmt.Errorf("invalid value for root_login")
		}
		targetKey = "PermitRootLogin"
		newValue = p.Value
	case "password_auth":
		if p.Value != "yes" && p.Value != "no" {
			return nil, fmt.Errorf("invalid value for password_auth")
		}
		targetKey = "PasswordAuthentication"
		newValue = p.Value
	default:
		return nil, fmt.Errorf("unknown setting: %s", p.Setting)
	}

	for _, line := range lines {
		trimmed := strings.TrimSpace(line)
		
		// Check if line starts with key or #key
		isMatch := false
		if strings.HasPrefix(trimmed, targetKey+" ") {
			isMatch = true
		} else if strings.HasPrefix(trimmed, "#"+targetKey+" ") {
			isMatch = true
		}

		if isMatch && !found {
			// Replace this line
			newLines = append(newLines, fmt.Sprintf("%s %s", targetKey, newValue))
			found = true
		} else {
			// Keep existing line
			newLines = append(newLines, line)
		}
	}

	// If not found, append to end
	if !found {
		newLines = append(newLines, fmt.Sprintf("%s %s", targetKey, newValue))
	}

	// Write back
	newContent := strings.Join(newLines, "\n")
	if err := os.WriteFile(configPath, []byte(newContent), 0644); err != nil {
		return nil, fmt.Errorf("failed to write sshd_config: %v", err)
	}

	// Restart SSH
	exec.Command("systemctl", "restart", "sshd").Run()

	return map[string]string{"status": "updated"}, nil
}
