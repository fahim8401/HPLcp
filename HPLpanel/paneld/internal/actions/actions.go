package actions

import (
	"bytes"
	"encoding/json"
	"fmt"
	"log"
	"os"
	"os/exec"
	"path/filepath"
	"regexp"
)

// CreateTenantParams defines the strict input schema for creating a tenant
type CreateTenantParams struct {
	Username string `json:"username"`
	Domain   string `json:"domain"`
	Package  string `json:"package"` // e.g., "basic", "pro"
}

// ReloadServiceParams defines input for reloading services
type ReloadServiceParams struct {
	Service string `json:"service"`
}

// Validation regexes
var (
	validUsername = regexp.MustCompile(`^[a-z][a-z0-9_]{2,16}$`)
	validDomain   = regexp.MustCompile(`^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z0-9][a-z0-9-]{0,61}[a-z0-9]$`)
	validService  = regexp.MustCompile(`^(nginx|php8\.2-fpm|mariadb)$`)
)

func CreateTenant(paramsRaw json.RawMessage) (any, error) {
	var p CreateTenantParams

	// Check if params is an array (frontend bug/feature compatibility)
	trimmed := bytes.TrimSpace(paramsRaw)
	if len(trimmed) > 0 && trimmed[0] == '[' {
		var arr []CreateTenantParams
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
			return nil, fmt.Errorf("invalid params: %v", err)
		}
	}

	// 1. Input Validation (Crucial security step)
	if !validUsername.MatchString(p.Username) {
		return nil, fmt.Errorf("invalid username format")
	}
	if !validDomain.MatchString(p.Domain) {
		return nil, fmt.Errorf("invalid domain format")
	}

	log.Printf("Creating tenant: User=%s Domain=%s", p.Username, p.Domain)

	// 2. Create System User
	// useradd -m -s /bin/bash -d /home/username username
	// Using /bin/bash to allow terminal access if feature enabled
	cmd := exec.Command("useradd", "-m", "-s", "/bin/bash", "-d", fmt.Sprintf("/home/%s", p.Username), p.Username)
	if out, err := cmd.CombinedOutput(); err != nil {
		// Check if user already exists
		if regexp.MustCompile(`already exists`).Match(out) {
			log.Printf("User %s already exists, proceeding...", p.Username)
		} else {
			return nil, fmt.Errorf("failed to create user: %s", string(out))
		}
	}

	// 3. Create Directory Structure
	// /home/<user>/web/<domain>/public_html
	webRoot := fmt.Sprintf("/home/%s/web/%s/public_html", p.Username, p.Domain)
	if err := os.MkdirAll(webRoot, 0755); err != nil {
		return nil, fmt.Errorf("failed to create web root: %v", err)
	}

	// Create a default index.html
	indexFile := filepath.Join(webRoot, "index.html")
	if _, err := os.Stat(indexFile); os.IsNotExist(err) {
		defaultContent := fmt.Sprintf("<h1>Welcome to %s</h1><p>Hosted by HPLpanel</p>", p.Domain)
		if err := os.WriteFile(indexFile, []byte(defaultContent), 0644); err != nil {
			log.Printf("Warning: Failed to create index.html: %v", err)
		}
	}

	// 4. Set Permissions
	// chown -R <user>:<user> /home/<user>/web
	cmd = exec.Command("chown", "-R", fmt.Sprintf("%s:%s", p.Username, p.Username), fmt.Sprintf("/home/%s/web", p.Username))
	if err := cmd.Run(); err != nil {
		log.Printf("Warning: Failed to set permissions: %v", err)
	}
	
	// Ensure home dir is executable for Nginx access (drwxr-xr-x)
	cmd = exec.Command("chmod", "755", fmt.Sprintf("/home/%s", p.Username))
	if err := cmd.Run(); err != nil {
		log.Printf("Warning: Failed to chmod home: %v", err)
	}

	// 5. Create Nginx Vhost (Placeholder for real template logic)
	// In a full implementation, we'd write /etc/nginx/sites-available/domain.conf here
	
	// 6. Create PHP Pool (Placeholder)

	return map[string]string{
		"status": "created",
		"user":   p.Username,
		"home":   fmt.Sprintf("/home/%s", p.Username),
		"url":    fmt.Sprintf("http://%s", p.Domain),
	}, nil
}

func ReloadService(paramsRaw json.RawMessage) (any, error) {
	var p ReloadServiceParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	if !validService.MatchString(p.Service) {
		return nil, fmt.Errorf("service not allowed")
	}

	log.Printf("Reloading service: %s", p.Service)

	cmd := exec.Command("systemctl", "reload", p.Service)
	if out, err := cmd.CombinedOutput(); err != nil {
		// Try restart if reload fails (e.g. for mariadb which might not support reload)
		if p.Service == "mariadb" {
			cmd = exec.Command("systemctl", "restart", p.Service)
			if out, err := cmd.CombinedOutput(); err != nil {
				return nil, fmt.Errorf("restart failed: %s", string(out))
			}
		} else {
			return nil, fmt.Errorf("reload failed: %s", string(out))
		}
	}

	return map[string]string{"status": "reloaded"}, nil
}
