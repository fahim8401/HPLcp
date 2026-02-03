package actions

import (
	"encoding/json"
	"fmt"
	"log"
	"os/user"
	"sync"
	"time"
)

// --- Structs ---

type TerminalStatus struct {
	Enabled            bool     `json:"enabled"`
	ActiveSessions     int      `json:"active_sessions"`
	AllowedRoles       []string `json:"allowed_roles"`
	MaxSessions        int      `json:"max_sessions"`
	SessionTimeout     string   `json:"session_timeout"`
	AllowedShells      []string `json:"allowed_shells"`
}

type TerminalSession struct {
	ID        string `json:"id"`
	Tenant    string `json:"tenant"`
	User      string `json:"user"`
	Scope     string `json:"scope"` // "home", "web_root"
	Shell     string `json:"shell"`
	Status    string `json:"status"` // "active", "terminated"
	StartedAt string `json:"started_at"`
	IP        string `json:"ip"`
}

// --- State ---

var (
	termMu          sync.Mutex
	terminalConfig  = TerminalStatus{
		Enabled:        true,
		ActiveSessions: 0,
		AllowedRoles:   []string{"Admin", "Operator"},
		MaxSessions:    10,
		SessionTimeout: "30m",
		AllowedShells:  []string{"/bin/bash", "/bin/sh", "/bin/rbash"},
	}
	terminalSessions = make(map[string]TerminalSession)
)

// --- Actions ---

func GetTerminalStatus(paramsRaw json.RawMessage) (any, error) {
	termMu.Lock()
	defer termMu.Unlock()
	terminalConfig.ActiveSessions = len(terminalSessions)
	return terminalConfig, nil
}

func ToggleTerminal(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Enable bool `json:"enable"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	termMu.Lock()
	terminalConfig.Enabled = p.Enable
	termMu.Unlock()
	
	log.Printf("Terminal Global Status: %v", p.Enable)
	return map[string]string{"status": "updated", "enabled": fmt.Sprintf("%v", p.Enable)}, nil
}

func CreateTerminalSession(paramsRaw json.RawMessage) (any, error) {
	termMu.Lock()
	defer termMu.Unlock()

	if !terminalConfig.Enabled {
		return nil, fmt.Errorf("terminal feature is disabled")
	}

	var p struct {
		Tenant string `json:"tenant"`
		Scope  string `json:"scope"`
		Shell  string `json:"shell"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	// Validate Shell
	validShell := false
	for _, s := range terminalConfig.AllowedShells {
		if s == p.Shell {
			validShell = true
			break
		}
	}
	if !validShell {
		// Fallback to default
		p.Shell = "/bin/bash"
	}

	// Verify System User
	// In a real panel, 'Tenant' often maps to a system user.
	// Map 'admin' to 'root'
	targetUser := p.Tenant
	if p.Tenant == "admin" {
		targetUser = "root"
	}

	sysUser, err := user.Lookup(targetUser)
	if err != nil {
		// If tenant is not a system user, we might run as a shared user or fail.
		// For safety, let's require a valid user or fallback to 'nobody' (or fail).
		// Assuming tenant == system user for full isolation.
		return nil, fmt.Errorf("tenant system user '%s' not found: %v", p.Tenant, err)
	}

	sessionID := fmt.Sprintf("term_%d_%s", time.Now().Unix(), p.Tenant)
	newSession := TerminalSession{
		ID:        sessionID,
		Tenant:    p.Tenant,
		User:      sysUser.Username,
		Scope:     p.Scope,
		Shell:     p.Shell,
		Status:    "active",
		StartedAt: time.Now().Format("2006-01-02 15:04:05"),
		IP:        "127.0.0.1", // Real IP would come from request context if passed
	}

	terminalSessions[sessionID] = newSession
	log.Printf("Created Terminal Session: %s for %s", sessionID, p.Tenant)

	// Return a WebSocket URL that the frontend can connect to.
	// Note: The actual WebSocket handler needs to be mounted in main.go
	// For now, we point to the standard location.
	return map[string]string{
		"session_id": sessionID,
		"ws_url":     fmt.Sprintf("/api/v1/terminal/ws?session=%s", sessionID),
		"token":      "auth_token_placeholder", // In real app, generate JWT
	}, nil
}

func ListTerminalSessions(paramsRaw json.RawMessage) (any, error) {
	termMu.Lock()
	defer termMu.Unlock()
	
	sessions := []TerminalSession{}
	for _, s := range terminalSessions {
		sessions = append(sessions, s)
	}
	return sessions, nil
}

func TerminateSession(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		ID string `json:"id"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	termMu.Lock()
	defer termMu.Unlock()

	if _, exists := terminalSessions[p.ID]; !exists {
		return nil, fmt.Errorf("session not found")
	}

	// In a real implementation with PTYs, we would find the process/PTY associated with this ID and kill it.
	// ptyMap[p.ID].Close()
	
	delete(terminalSessions, p.ID)
	log.Printf("Terminated Session: %s", p.ID)
	return map[string]string{"status": "terminated"}, nil
}

func GetSessionLogs(paramsRaw json.RawMessage) (any, error) {
	// Logs are not recorded in this version.
	return []string{}, nil
}
