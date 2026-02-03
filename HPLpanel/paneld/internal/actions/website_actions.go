package actions

import (
	"encoding/json"
	"fmt"
	"log"
	"os"
	"os/exec"
	"path/filepath"
	"sync"
	"time"
)

const WebsitesDataFile = "/HPLpanel/paneld/data/websites.json"

type Website struct {
	ID          string    `json:"id"`
	Domain      string    `json:"domain"`
	Aliases     []string  `json:"aliases"`
	Tenant      string    `json:"tenant"`
	RootPath    string    `json:"root_path"`
	PHPVersion  string    `json:"php_version"`
	PoolName    string    `json:"pool_name"`
	SSLStatus   string    `json:"ssl_status"` // "Enabled", "Disabled", "Expiring"
	SSLExpiry   time.Time `json:"ssl_expiry,omitempty"`
	Status      string    `json:"status"` // "Enabled", "Disabled"
	CreatedAt   time.Time `json:"created_at"`
	UpdatedAt   time.Time `json:"updated_at"`
	NginxConfig string    `json:"nginx_config"` // Content of the config
	PhpConfig   string    `json:"php_config"`   // Content of the pool config
}

var (
	websiteMutex sync.Mutex
)

// --- Persistence ---

func loadWebsites() ([]Website, error) {
	websiteMutex.Lock()
	defer websiteMutex.Unlock()

	if _, err := os.Stat(WebsitesDataFile); os.IsNotExist(err) {
		return []Website{}, nil
	}

	data, err := os.ReadFile(WebsitesDataFile)
	if err != nil {
		return nil, err
	}

	var sites []Website
	if err := json.Unmarshal(data, &sites); err != nil {
		return nil, err
	}
	return sites, nil
}

func saveWebsites(sites []Website) error {
	websiteMutex.Lock()
	defer websiteMutex.Unlock()

	data, err := json.MarshalIndent(sites, "", "  ")
	if err != nil {
		return err
	}
	
	dir := filepath.Dir(WebsitesDataFile)
	if err := os.MkdirAll(dir, 0755); err != nil {
		return err
	}

	return os.WriteFile(WebsitesDataFile, data, 0644)
}

// --- Helpers ---

func execCmd(name string, args ...string) error {
	cmd := exec.Command(name, args...)
	output, err := cmd.CombinedOutput()
	if err != nil {
		return fmt.Errorf("command failed: %s %v. Output: %s", name, args, string(output))
	}
	return nil
}

// --- Actions ---

func ListWebsites(paramsRaw json.RawMessage) (any, error) {
	sites, err := loadWebsites()
	if err != nil {
		return nil, fmt.Errorf("failed to load websites: %v", err)
	}
	return sites, nil
}

func GetWebsite(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		ID string `json:"id"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	sites, err := loadWebsites()
	if err != nil {
		return nil, err
	}

	for _, s := range sites {
		if s.ID == p.ID {
			return s, nil
		}
	}
	return nil, fmt.Errorf("website not found")
}

func ValidateDomain(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Domain string `json:"domain"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	sites, err := loadWebsites()
	if err != nil {
		return nil, err
	}

	for _, s := range sites {
		if s.Domain == p.Domain {
			return map[string]bool{"valid": false, "exists": true}, nil
		}
		for _, alias := range s.Aliases {
			if alias == p.Domain {
				return map[string]bool{"valid": false, "exists": true}, nil
			}
		}
	}

	return map[string]bool{"valid": true, "exists": false}, nil
}

func CreateWebsite(paramsRaw json.RawMessage) (any, error) {
	var p Website
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	// Basic Validation
	if p.Domain == "" || p.Tenant == "" {
		return nil, fmt.Errorf("domain and tenant are required")
	}

	sites, err := loadWebsites()
	if err != nil {
		return nil, err
	}

	// Check duplicates
	for _, s := range sites {
		if s.Domain == p.Domain {
			return nil, fmt.Errorf("domain already exists")
		}
	}

	// Set Defaults
	p.ID = fmt.Sprintf("web_%d", time.Now().Unix())
	p.CreatedAt = time.Now()
	p.UpdatedAt = time.Now()
	if p.Status == "" {
		p.Status = "Enabled"
	}
	if p.SSLStatus == "" {
		p.SSLStatus = "Disabled"
	}
	if p.RootPath == "" {
		p.RootPath = fmt.Sprintf("/home/%s/web/%s/public_html", p.Tenant, p.Domain)
	}
	if p.PHPVersion == "" {
		p.PHPVersion = "8.1" // Default to 8.1
	}

	// 1. Create System User (if not exists)
	if err := execCmd("id", p.Tenant); err != nil {
		// User does not exist, create it
		if err := execCmd("useradd", "-m", "-s", "/bin/bash", p.Tenant); err != nil {
			return nil, fmt.Errorf("failed to create user %s: %v", p.Tenant, err)
		}
	}

	// 2. Create Web Directory
	if err := os.MkdirAll(p.RootPath, 0755); err != nil {
		return nil, fmt.Errorf("failed to create root path: %v", err)
	}
	
	// Set Permissions
	// chown -R tenant:tenant /home/tenant/web
	webRoot := fmt.Sprintf("/home/%s/web", p.Tenant)
	if err := execCmd("chown", "-R", p.Tenant+":"+p.Tenant, webRoot); err != nil {
		return nil, fmt.Errorf("failed to chown web root: %v", err)
	}

	// Create a default index.html
	indexFile := filepath.Join(p.RootPath, "index.html")
	if _, err := os.Stat(indexFile); os.IsNotExist(err) {
		content := []byte(fmt.Sprintf("<h1>Welcome to %s</h1><p>Hosted by HPLpanel</p>", p.Domain))
		if err := os.WriteFile(indexFile, content, 0644); err == nil {
			execCmd("chown", p.Tenant+":"+p.Tenant, indexFile)
		}
	}

	// 3. Generate Nginx Config
	// Use configured PHP version if available
	phpSocket := fmt.Sprintf("unix:/var/run/php/php%s-fpm.sock", p.PHPVersion)
	
	nginxConfig := fmt.Sprintf(`server {
    listen 80;
    server_name %s www.%s;
    root %s;
    index index.php index.html;

    location / {
        try_files $uri $uri/ =404;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass %s;
    }
}`, p.Domain, p.Domain, p.RootPath, phpSocket)
	p.NginxConfig = nginxConfig

	configPath := fmt.Sprintf("/etc/nginx/sites-available/%s", p.Domain)
	if err := os.WriteFile(configPath, []byte(nginxConfig), 0644); err != nil {
		return nil, fmt.Errorf("failed to write nginx config: %v", err)
	}

	// Symlink
	symlinkPath := fmt.Sprintf("/etc/nginx/sites-enabled/%s", p.Domain)
	if _, err := os.Lstat(symlinkPath); err == nil {
		os.Remove(symlinkPath)
	}
	if err := os.Symlink(configPath, symlinkPath); err != nil {
		return nil, fmt.Errorf("failed to symlink nginx config: %v", err)
	}

	// Reload Nginx
	if err := execCmd("systemctl", "reload", "nginx"); err != nil {
		return nil, fmt.Errorf("failed to reload nginx: %v", err)
	}

	// 4. Persist
	sites = append(sites, p)
	if err := saveWebsites(sites); err != nil {
		return nil, err
	}

	return map[string]string{"status": "created", "id": p.ID}, nil
}

func DeleteWebsite(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		ID string `json:"id"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	sites, err := loadWebsites()
	if err != nil {
		return nil, err
	}

	newSites := []Website{}
	found := false
	for _, s := range sites {
		if s.ID != p.ID {
			newSites = append(newSites, s)
		} else {
			found = true
			// Cleanup logic
			log.Printf("Deleting configs for %s", s.Domain)
			
			// Remove Nginx Config
			os.Remove(fmt.Sprintf("/etc/nginx/sites-enabled/%s", s.Domain))
			os.Remove(fmt.Sprintf("/etc/nginx/sites-available/%s", s.Domain))
			execCmd("systemctl", "reload", "nginx")

			// Ideally, we might archive the webroot instead of deleting it immediately
			// os.RemoveAll(s.RootPath)
		}
	}

	if !found {
		return nil, fmt.Errorf("website not found")
	}

	if err := saveWebsites(newSites); err != nil {
		return nil, err
	}

	return map[string]string{"status": "deleted"}, nil
}

func ToggleWebsite(paramsRaw json.RawMessage) (any, error) {
    var p struct {
        ID string `json:"id"`
        Status string `json:"status"` // "Enabled" or "Disabled"
    }
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}
	
	sites, err := loadWebsites()
	if err != nil {
		return nil, err
	}

	found := false
	for i, s := range sites {
		if s.ID == p.ID {
			sites[i].Status = p.Status
			found = true
			
			// Logic to enable/disable site in Nginx
			symlinkPath := fmt.Sprintf("/etc/nginx/sites-enabled/%s", s.Domain)
			if p.Status == "Disabled" {
				os.Remove(symlinkPath)
			} else {
				configPath := fmt.Sprintf("/etc/nginx/sites-available/%s", s.Domain)
				os.Symlink(configPath, symlinkPath)
			}
			execCmd("systemctl", "reload", "nginx")
			break
		}
	}
	
	if !found {
		return nil, fmt.Errorf("website not found")
	}
	
	if err := saveWebsites(sites); err != nil {
		return nil, err
	}
	
	return map[string]string{"status": "updated"}, nil
}

func VerifyNginxConfig(paramsRaw json.RawMessage) (any, error) {
	cmd := exec.Command("nginx", "-t")
	out, err := cmd.CombinedOutput()
	if err != nil {
		return map[string]interface{}{"valid": false, "output": string(out)}, nil
	}
	return map[string]interface{}{"valid": true, "output": string(out)}, nil
}

func BindWebsite(paramsRaw json.RawMessage) (any, error) {
	// Stub: Logic to update website aliases or domain
	return map[string]string{"status": "bound"}, nil
}
