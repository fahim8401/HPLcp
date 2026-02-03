package actions

import (
	"encoding/json"
	"fmt"
	"log"
	"os"
	"os/exec"
	"path/filepath"
	"strings"
	"sync"
	"time"
)

// --- Structs ---

type PanelSettings struct {
	PanelName      string `json:"panel_name"`
	BaseURL        string `json:"base_url"`
	Timezone       string `json:"timezone"`
	SessionTimeout int    `json:"session_timeout"` // minutes
	MinPasswordLen int    `json:"min_password_len"`
	TwoFAPolicy    string `json:"two_fa_policy"` // optional, admin_required, all_required
}

type NginxSettings struct {
	Http2             bool   `json:"http2"`
	ClientMaxBodySize string `json:"client_max_body_size"`
	Gzip              bool   `json:"gzip"`
	RateLimit         int    `json:"rate_limit"` // req/sec
}

type PhpSettings struct {
	DefaultVersion    string `json:"default_version"`
	UploadMaxFilesize string `json:"upload_max_filesize"`
	MemoryLimit       string `json:"memory_limit"`
	SlowLog           bool   `json:"slow_log"`
}

type MariaDBSettings struct {
	MaxConnections int    `json:"max_connections"`
	SlowQueryLog   bool   `json:"slow_query_log"`
	BackupMethod   string `json:"backup_method"` // mysqldump, mariabackup
}

type FeatureToggles struct {
	WpToolkit   bool `json:"wp_toolkit"`
	MailServer  bool `json:"mail_server"`
	Waf         bool `json:"waf"`
	Docker      bool `json:"docker"`
	NodeJs      bool `json:"node_js"`
	Terminal    bool `json:"terminal"`
	AppStore    bool `json:"app_store"`
	FileManager bool `json:"file_manager"`
}

type SecuritySettings struct {
	IpAllowlist []string `json:"ip_allowlist"`
	Fail2ban    bool     `json:"fail2ban"`
	SshPort     int      `json:"ssh_port"`
	TlsPolicy   string   `json:"tls_policy"` // modern, intermediate, old
}

type BackupSettings struct {
	StoragePath   string `json:"storage_path"`
	RetentionDays int    `json:"retention_days"`
	Schedule      string `json:"schedule"` // daily, weekly
	Encryption    bool   `json:"encryption"`
}

type UpdateConfig struct {
	Channel            string `json:"channel"` // stable, beta
	UnattendedUpgrades bool   `json:"unattended_upgrades"`
}

type AllSettings struct {
	Panel    PanelSettings    `json:"panel"`
	Nginx    NginxSettings    `json:"nginx"`
	Php      PhpSettings      `json:"php"`
	MariaDB  MariaDBSettings  `json:"mariadb"`
	Features FeatureToggles   `json:"features"`
	Security SecuritySettings `json:"security"`
	Backup   BackupSettings   `json:"backup"`
	Update   UpdateConfig     `json:"update"`
}

type SettingsHistoryEntry struct {
	ID        string      `json:"id"`
	Timestamp string      `json:"timestamp"`
	User      string      `json:"user"`
	Category  string      `json:"category"`
	Diff      string      `json:"diff"` // Simplified diff description
	Snapshot  AllSettings `json:"snapshot"`
}

// --- Persistence ---

const SettingsFile = "/HPLpanel/paneld/data/settings.json"
const SettingsHistoryFile = "/HPLpanel/paneld/data/settings_history.json"

var settingsMu sync.Mutex

func getDefaultSettings() AllSettings {
	return AllSettings{
		Panel: PanelSettings{
			PanelName:      "HPLpanel",
			BaseURL:        "https://panel.example.com",
			Timezone:       "UTC",
			SessionTimeout: 60,
			MinPasswordLen: 12,
			TwoFAPolicy:    "optional",
		},
		Nginx: NginxSettings{
			Http2:             true,
			ClientMaxBodySize: "50M",
			Gzip:              true,
			RateLimit:         100,
		},
		Php: PhpSettings{
			DefaultVersion:    "8.2",
			UploadMaxFilesize: "50M",
			MemoryLimit:       "256M",
			SlowLog:           false,
		},
		MariaDB: MariaDBSettings{
			MaxConnections: 150,
			SlowQueryLog:   true,
			BackupMethod:   "mysqldump",
		},
		Features: FeatureToggles{
			WpToolkit:   true,
			MailServer:  true,
			Waf:         true,
			Docker:      true,
			NodeJs:      true,
			Terminal:    true,
			AppStore:    true,
			FileManager: true,
		},
		Security: SecuritySettings{
			IpAllowlist: []string{},
			Fail2ban:    true,
			SshPort:     22,
			TlsPolicy:   "intermediate",
		},
		Backup: BackupSettings{
			StoragePath:   "/var/backups/hplpanel",
			RetentionDays: 30,
			Schedule:      "daily",
			Encryption:    true,
		},
		Update: UpdateConfig{
			Channel:            "stable",
			UnattendedUpgrades: true,
		},
	}
}

func loadSettings() (AllSettings, error) {
	settingsMu.Lock()
	defer settingsMu.Unlock()

	data, err := os.ReadFile(SettingsFile)
	if os.IsNotExist(err) {
		// Return default settings if file doesn't exist
		return getDefaultSettings(), nil
	}
	if err != nil {
		return AllSettings{}, err
	}

	var settings AllSettings
	if err := json.Unmarshal(data, &settings); err != nil {
		return AllSettings{}, err
	}
	return settings, nil
}

func saveSettings(settings AllSettings) error {
	settingsMu.Lock()
	defer settingsMu.Unlock()

	data, err := json.MarshalIndent(settings, "", "  ")
	if err != nil {
		return err
	}

	// Ensure directory exists
	dir := filepath.Dir(SettingsFile)
	if err := os.MkdirAll(dir, 0755); err != nil {
		return err
	}

	return os.WriteFile(SettingsFile, data, 0644)
}

func loadSettingsHistory() ([]SettingsHistoryEntry, error) {
	data, err := os.ReadFile(SettingsHistoryFile)
	if os.IsNotExist(err) {
		return []SettingsHistoryEntry{}, nil
	}
	if err != nil {
		return nil, err
	}
	var history []SettingsHistoryEntry
	if err := json.Unmarshal(data, &history); err != nil {
		return nil, err
	}
	return history, nil
}

func saveSettingsHistory(history []SettingsHistoryEntry) error {
	data, err := json.MarshalIndent(history, "", "  ")
	if err != nil {
		return err
	}
	return os.WriteFile(SettingsHistoryFile, data, 0644)
}

// --- Actions ---

func GetSettings(paramsRaw json.RawMessage) (any, error) {
	return loadSettings()
}

func UpdateSettings(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Category string          `json:"category"`
		Data     json.RawMessage `json:"data"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	currentSettings, err := loadSettings()
	if err != nil {
		return nil, err
	}

	// Create snapshot for history
	snapshot := currentSettings
	user := "admin" // In a real system, get this from context/session

	var diff string

	switch p.Category {
	case "panel":
		var newSettings PanelSettings
		if err := json.Unmarshal(p.Data, &newSettings); err != nil {
			return nil, err
		}
		diff = fmt.Sprintf("Updated Panel Settings")
		currentSettings.Panel = newSettings
	case "nginx":
		var newSettings NginxSettings
		if err := json.Unmarshal(p.Data, &newSettings); err != nil {
			return nil, err
		}
		diff = fmt.Sprintf("Updated Nginx Settings")
		currentSettings.Nginx = newSettings
	case "php":
		var newSettings PhpSettings
		if err := json.Unmarshal(p.Data, &newSettings); err != nil {
			return nil, err
		}
		diff = fmt.Sprintf("Updated PHP Settings")
		currentSettings.Php = newSettings
	case "mariadb":
		var newSettings MariaDBSettings
		if err := json.Unmarshal(p.Data, &newSettings); err != nil {
			return nil, err
		}
		diff = fmt.Sprintf("Updated MariaDB Settings")
		currentSettings.MariaDB = newSettings
	case "features":
		var newSettings FeatureToggles
		if err := json.Unmarshal(p.Data, &newSettings); err != nil {
			return nil, err
		}
		diff = fmt.Sprintf("Updated Features")
		currentSettings.Features = newSettings
	case "security":
		var newSettings SecuritySettings
		if err := json.Unmarshal(p.Data, &newSettings); err != nil {
			return nil, err
		}
		diff = fmt.Sprintf("Updated Security Settings")
		currentSettings.Security = newSettings
	case "backup":
		var newSettings BackupSettings
		if err := json.Unmarshal(p.Data, &newSettings); err != nil {
			return nil, err
		}
		diff = fmt.Sprintf("Updated Backup Settings")
		currentSettings.Backup = newSettings
	case "update":
		var newSettings UpdateConfig
		if err := json.Unmarshal(p.Data, &newSettings); err != nil {
			return nil, err
		}
		diff = fmt.Sprintf("Updated Update Settings")
		currentSettings.Update = newSettings
	default:
		return nil, fmt.Errorf("unknown category: %s", p.Category)
	}

	// Save Settings
	if err := saveSettings(currentSettings); err != nil {
		return nil, fmt.Errorf("failed to save settings: %v", err)
	}

	// Record History
	history, _ := loadSettingsHistory()
	newEntry := SettingsHistoryEntry{
		ID:        fmt.Sprintf("hist_%d", time.Now().Unix()),
		Timestamp: time.Now().Format(time.RFC3339),
		User:      user,
		Category:  p.Category,
		Diff:      diff,
		Snapshot:  snapshot, // Save OLD state for rollback
	}
	history = append([]SettingsHistoryEntry{newEntry}, history...)
	// Limit history to 50 entries
	if len(history) > 50 {
		history = history[:50]
	}
	saveSettingsHistory(history)

	log.Printf("Settings updated: %s by %s", p.Category, user)
	return map[string]string{"status": "success"}, nil
}

func GetSettingsHistory(paramsRaw json.RawMessage) (any, error) {
	return loadSettingsHistory()
}

func RollbackSettings(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		HistoryID string `json:"history_id"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	history, err := loadSettingsHistory()
	if err != nil {
		return nil, err
	}

	for _, entry := range history {
		if entry.ID == p.HistoryID {
			currentSettings, err := loadSettings()
			if err != nil {
				return nil, err
			}

			// Restore specific category from snapshot
			switch entry.Category {
			case "panel":
				currentSettings.Panel = entry.Snapshot.Panel
			case "nginx":
				currentSettings.Nginx = entry.Snapshot.Nginx
			case "php":
				currentSettings.Php = entry.Snapshot.Php
			case "mariadb":
				currentSettings.MariaDB = entry.Snapshot.MariaDB
			case "features":
				currentSettings.Features = entry.Snapshot.Features
			case "security":
				currentSettings.Security = entry.Snapshot.Security
			case "backup":
				currentSettings.Backup = entry.Snapshot.Backup
			case "update":
				currentSettings.Update = entry.Snapshot.Update
			}

			if err := saveSettings(currentSettings); err != nil {
				return nil, fmt.Errorf("failed to save settings during rollback: %v", err)
			}

			log.Printf("Rolled back settings for %s to state before %s", entry.Category, entry.ID)
			return map[string]string{"status": "success", "message": "Rollback successful"}, nil
		}
	}
	return nil, fmt.Errorf("history entry not found")
}

func ServiceAction(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Service string `json:"service"` // nginx, phpfpm, mariadb
		Action  string `json:"action"`  // test, reload, restart
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	log.Printf("Service Action: %s %s", p.Service, p.Action)

	// Map generic service names to systemd unit names
	serviceName := p.Service
	switch p.Service {
	case "phpfpm":
		// Try to detect version or use default
		// For now, hardcode to php8.1-fpm as per common setups
		serviceName = "php8.1-fpm"
	case "mariadb":
		serviceName = "mariadb"
	case "nginx":
		serviceName = "nginx"
	}

	if p.Action == "test" && p.Service == "nginx" {
		cmd := exec.Command("nginx", "-t")
		out, err := cmd.CombinedOutput()
		if err != nil {
			return map[string]string{"status": "error", "output": string(out)}, nil
		}
		return map[string]string{"status": "ok", "output": string(out)}, nil
	}

	// Validate action
	validActions := map[string]bool{"reload": true, "restart": true, "start": true, "stop": true}
	if !validActions[p.Action] {
		return nil, fmt.Errorf("invalid action: %s", p.Action)
	}

	cmd := exec.Command("systemctl", p.Action, serviceName)
	if out, err := cmd.CombinedOutput(); err != nil {
		return nil, fmt.Errorf("service action failed: %v, output: %s", err, string(out))
	}

	return map[string]string{"status": "success"}, nil
}

func CheckUpdates(paramsRaw json.RawMessage) (any, error) {
	// Check for OS updates using apt-get simulate
	cmd := exec.Command("apt-get", "-s", "upgrade")
	out, err := cmd.CombinedOutput()
	if err != nil {
		return nil, fmt.Errorf("failed to check updates: %v", err)
	}

	output := string(out)
	updateCount := strings.Count(output, "Inst ")
	securityCount := strings.Count(output, "security")

	return map[string]any{
		"panel_version":    "1.2.0", // Still hardcoded as we don't have version file yet
		"os_updates":       updateCount,
		"security_updates": securityCount,
		"update_available": updateCount > 0,
		"raw_output":       output, // For debug
	}, nil
}

func ApplyUpdate(paramsRaw json.RawMessage) (any, error) {
	// Running actual system updates is dangerous to automate without strict controls.
	// We'll return a not implemented error for safety, or we could run a specific safe script.
	// For now, let's just allow package list update.
	
	go func() {
		exec.Command("apt-get", "update").Run()
	}()

	return map[string]string{"status": "success", "message": "Package list update started in background"}, nil
}
