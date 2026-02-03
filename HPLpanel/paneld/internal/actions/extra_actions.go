package actions

import (
	"encoding/json"
	"fmt"
	"log"
	"os"
	"os/exec"
	"regexp"
)

// --- Structs ---

type CreateDatabaseParams struct {
	Database string `json:"database"`
	User     string `json:"user"`
	Password string `json:"password"`
}

type IssueSSLParams struct {
	Domain string `json:"domain"`
	Email  string `json:"email"`
}

type CreateAppParams struct {
	User    string `json:"user"`
	Domain  string `json:"domain"`
	Type    string `json:"type"` // node, python
	Command string `json:"command"` // "npm start", "gunicorn app:app"
	Port    int    `json:"port"`
}

// --- Validation ---
var (
	validDbName = regexp.MustCompile(`^[a-zA-Z0-9_]{3,32}$`)
)

// --- Actions ---

func IssueSSL(paramsRaw json.RawMessage) (any, error) {
	var p IssueSSLParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	if p.Email == "" {
		p.Email = "admin@" + p.Domain
	}

	log.Printf("Issuing SSL for: %s", p.Domain)

	// Certbot Command
	// certbot --nginx -d domain --non-interactive --agree-tos -m email
	cmd := exec.Command("certbot", "--nginx", "-d", p.Domain, "--non-interactive", "--agree-tos", "-m", p.Email)
	if out, err := cmd.CombinedOutput(); err != nil {
		// Log error but maybe return mock success if certbot not installed?
		// No, user requested real integration.
		if _, err := exec.LookPath("certbot"); err != nil {
			return nil, fmt.Errorf("certbot not installed")
		}
		return nil, fmt.Errorf("certbot failed: %s", string(out))
	}

	return map[string]string{"status": "issued", "path": fmt.Sprintf("/etc/letsencrypt/live/%s/", p.Domain)}, nil
}

func CreateApp(paramsRaw json.RawMessage) (any, error) {
	var p CreateAppParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	if p.Port <= 0 || p.Port > 65535 {
		return nil, fmt.Errorf("invalid port")
	}

	log.Printf("Creating Application (%s): %s on Port %d", p.Type, p.Domain, p.Port)

	appName := fmt.Sprintf("%s_%s", p.User, p.Type)
	serviceName := fmt.Sprintf("app-%s.service", appName)

	// 1. Generate Systemd Service
	serviceContent := fmt.Sprintf(`[Unit]
Description=%s Application %s
After=network.target

[Service]
Type=simple
User=%s
WorkingDirectory=/home/%s/web/%s
ExecStart=%s
Restart=always
Environment=PORT=%d

[Install]
WantedBy=multi-user.target
`, p.Type, p.Domain, p.User, p.User, p.Domain, p.Command, p.Port)

	servicePath := fmt.Sprintf("/etc/systemd/system/%s", serviceName)
	if err := os.WriteFile(servicePath, []byte(serviceContent), 0644); err != nil {
		return nil, fmt.Errorf("failed to create systemd service: %v", err)
	}

	// Reload systemd and start service
	exec.Command("systemctl", "daemon-reload").Run()
	if out, err := exec.Command("systemctl", "enable", "--now", serviceName).CombinedOutput(); err != nil {
		return nil, fmt.Errorf("failed to start service: %s", string(out))
	}

	// 2. Generate Nginx Proxy Config
	nginxConfig := fmt.Sprintf(`server {
    listen 80;
    server_name %s;

    location / {
        proxy_pass http://127.0.0.1:%d;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_cache_bypass $http_upgrade;
    }
}
`, p.Domain, p.Port)

	nginxPath := fmt.Sprintf("/etc/nginx/sites-available/%s", p.Domain)
	if err := os.WriteFile(nginxPath, []byte(nginxConfig), 0644); err != nil {
		return nil, fmt.Errorf("failed to create nginx config: %v", err)
	}

	// Link to sites-enabled
	os.Symlink(nginxPath, fmt.Sprintf("/etc/nginx/sites-enabled/%s", p.Domain))

	// Reload Nginx
	exec.Command("systemctl", "reload", "nginx").Run()
	
	return map[string]string{"status": "deployed", "url": "http://" + p.Domain}, nil
}
