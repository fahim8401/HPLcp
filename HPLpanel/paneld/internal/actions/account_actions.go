package actions

import (
	"encoding/json"
	"fmt"
	"os/exec"
	"os/user"
	"strings"
	"time"
)

// --- Structs ---

type UserProfile struct {
	ID             string   `json:"id"`
	Username       string   `json:"username"`
	Email          string   `json:"email"`
	Role           string   `json:"role"` // Admin, Operator, Support, Read-only
	Tenants        []string `json:"tenants"` // List of Tenant IDs or ["*"] for all
	TwoFAEnabled   bool     `json:"two_fa_enabled"`
	LastLogin      string   `json:"last_login"`
	LastLoginIP    string   `json:"last_login_ip"`
	PasswordChanged string  `json:"password_changed"`
}

type UserSession struct {
	ID          string `json:"id"`
	IP          string `json:"ip"`
	UserAgent   string `json:"user_agent"`
	Location    string `json:"location"`
	Created     string `json:"created"`
	LastActive  string `json:"last_active"`
	IsCurrent   bool   `json:"is_current"`
}

type APIToken struct {
	ID        string   `json:"id"`
	Name      string   `json:"name"`
	Scopes    []string `json:"scopes"`
	Created   string   `json:"created"`
	LastUsed  string   `json:"last_used"`
	Expires   string   `json:"expires"`
	Status    string   `json:"status"` // active, revoked
	TokenRaw  string   `json:"token_raw,omitempty"` // Only shown on creation
}

type AuditLogEntry struct {
	ID        string `json:"id"`
	Action    string `json:"action"`
	Details   string `json:"details"`
	IP        string `json:"ip"`
	Timestamp string `json:"timestamp"`
}

// --- Actions ---

func GetUserProfile(paramsRaw json.RawMessage) (any, error) {
	// Return system user info
	u, err := user.Current()
	if err != nil {
		return nil, err
	}

	return UserProfile{
		ID:             u.Uid,
		Username:       u.Username,
		Email:          "system@" + u.Username, // Placeholder
		Role:           "System User",
		Tenants:        []string{"*"},
		TwoFAEnabled:   false,
		LastLogin:      time.Now().Format("2006-01-02 15:04:05"),
		LastLoginIP:    "127.0.0.1",
		PasswordChanged: "unknown",
	}, nil
}

func UpdateUserProfile(paramsRaw json.RawMessage) (any, error) {
	// System user updates via daemon not supported for security
	return nil, fmt.Errorf("updating system profile via API is restricted")
}

func ChangePassword(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		CurrentPassword string `json:"current_password"`
		NewPassword     string `json:"new_password"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	// changing system password via stdin to passwd command is risky and complex
	return nil, fmt.Errorf("password change not supported via this interface")
}

func ToggleTwoFA(paramsRaw json.RawMessage) (any, error) {
	return nil, fmt.Errorf("2FA management not available for system accounts")
}

func GetUserSessions(paramsRaw json.RawMessage) (any, error) {
	// Parse 'who' command
	out, err := exec.Command("who").Output()
	if err != nil {
		return []UserSession{}, nil
	}

	var sessions []UserSession
	lines := strings.Split(string(out), "\n")
	for i, line := range lines {
		if line == "" { continue }
		fields := strings.Fields(line)
		if len(fields) < 3 { continue }
		
		// who output: user pts/0 2023-10-25 10:00 (1.2.3.4)
		sess := UserSession{
			ID:         fmt.Sprintf("sess_%d", i),
			UserAgent:  fields[1], // pts/0
			Created:    fmt.Sprintf("%s %s", fields[2], fields[3]),
			LastActive: fmt.Sprintf("%s %s", fields[2], fields[3]),
			IsCurrent:  false,
		}
		if len(fields) > 4 {
			sess.IP = strings.Trim(fields[4], "()")
		}
		sessions = append(sessions, sess)
	}
	return sessions, nil
}

func RevokeSession(paramsRaw json.RawMessage) (any, error) {
	// kill session by pty? 'pkill -t pts/X'
	return nil, fmt.Errorf("session revocation not implemented")
}

func GetAPITokens(paramsRaw json.RawMessage) (any, error) {
	// No persistence for tokens yet
	return []APIToken{}, nil
}

func CreateAPIToken(paramsRaw json.RawMessage) (any, error) {
	return nil, fmt.Errorf("token creation not implemented")
}

func RevokeAPIToken(paramsRaw json.RawMessage) (any, error) {
	return nil, fmt.Errorf("token revocation not implemented")
}

func GetAuditLog(paramsRaw json.RawMessage) (any, error) {
	// Could read /var/log/auth.log but requires permissions and parsing
	return []AuditLogEntry{}, nil
}
