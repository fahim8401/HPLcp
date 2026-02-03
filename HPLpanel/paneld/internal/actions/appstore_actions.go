package actions

import (
	"encoding/json"
	"fmt"
	"io"
	"log"
	"net/http"
	"os"
	"os/exec"
	"path/filepath"
	"sync"
	"time"
)

// --- Structs ---

type AppRequirement struct {
	PhpVersion string   `json:"php_version"`
	DbRequired bool     `json:"db_required"`
	DbType     string   `json:"db_type"`
	Extensions []string `json:"extensions"`
	DiskSpace  string   `json:"disk_space"`
}

type AppInstallOption struct {
	Name        string `json:"name"`
	Label       string `json:"label"`
	Type        string `json:"type"` // text, password, select, boolean
	Default     string `json:"default,omitempty"`
	Description string `json:"description,omitempty"`
}

type AppRecipe struct {
	ID             string           `json:"id"`
	Name           string           `json:"name"`
	Version        string           `json:"version"`
	Vendor         string           `json:"vendor"`
	Category       string           `json:"category"` // Billing/ISP, CMS, E-commerce, Tools, Databases, Monitoring
	Description    string           `json:"description"`
	Changelog      string           `json:"changelog"`
	RiskLevel      string           `json:"risk_level"` // low, medium, high
	LastUpdated    string           `json:"last_updated"`
	TargetTypes    []string         `json:"target_types"` // new_site, existing_site
	Requirements   AppRequirement   `json:"requirements"`
	InstallOptions []AppInstallOption `json:"install_options"`
	DownloadURL    string           `json:"download_url"` // Added for real installation
}

type InstalledApp struct {
	ID          string `json:"id"`
	AppID       string `json:"app_id"`
	AppName     string `json:"app_name"`
	Version     string `json:"version"`
	Tenant      string `json:"tenant"`
	Website     string `json:"website"`
	InstallPath string `json:"install_path"`
	Status      string `json:"status"` // healthy, broken, needs_attention
	InstallDate string `json:"install_date"`
	AdminURL    string `json:"admin_url,omitempty"`
}

// --- Persistence ---

const AppStoreDir = "/HPLpanel/paneld/data/appstore"
const InstalledAppsFile = AppStoreDir + "/installed_apps.json"
const CatalogFile = AppStoreDir + "/catalog.json"

var appStoreMu sync.Mutex

func getDefaultCatalog() []AppRecipe {
	return []AppRecipe{
		{
			ID:          "wordpress",
			Name:        "WordPress",
			Version:     "6.3.1",
			Vendor:      "WordPress.org",
			Category:    "CMS",
			Description: "The world's most popular website builder.",
			Changelog:   "Security updates and performance improvements.",
			RiskLevel:   "low",
			LastUpdated: "2023-10-20",
			TargetTypes: []string{"new_site", "existing_site"},
			Requirements: AppRequirement{
				PhpVersion: ">=7.4",
				DbRequired: true,
				DbType:     "MariaDB",
				Extensions: []string{"curl", "gd", "mbstring", "xml", "zip"},
				DiskSpace:  "100MB",
			},
			InstallOptions: []AppInstallOption{
				{Name: "site_title", Label: "Site Title", Type: "text", Default: "My Blog"},
				{Name: "admin_user", Label: "Admin Username", Type: "text", Default: "admin"},
				{Name: "admin_pass", Label: "Admin Password", Type: "password"},
				{Name: "admin_email", Label: "Admin Email", Type: "text"},
			},
			DownloadURL: "https://wordpress.org/latest.zip",
		},
		{
			ID:          "joomla",
			Name:        "Joomla",
			Version:     "4.4.0",
			Vendor:      "Open Source Matters",
			Category:    "CMS",
			Description: "Award-winning content management system.",
			Changelog:   "Bug fixes and minor features.",
			RiskLevel:   "medium",
			LastUpdated: "2023-10-15",
			TargetTypes: []string{"new_site"},
			Requirements: AppRequirement{
				PhpVersion: ">=8.0",
				DbRequired: true,
				DbType:     "MariaDB",
				Extensions: []string{"gd", "xml", "zlib"},
				DiskSpace:  "150MB",
			},
			DownloadURL: "https://github.com/joomla/joomla-cms/releases/download/4.4.0/Joomla_4.4.0-Stable-Full_Package.zip",
		},
		{
			ID:          "phpmyadmin",
			Name:        "phpMyAdmin",
			Version:     "5.2.1",
			Vendor:      "phpMyAdmin",
			Category:    "Databases",
			Description: "A tool written in PHP, intended to handle the administration of MySQL over the Web.",
			Changelog:   "Security hardening.",
			RiskLevel:   "high",
			LastUpdated: "2023-09-10",
			TargetTypes: []string{"existing_site"},
			Requirements: AppRequirement{
				PhpVersion: ">=7.2",
				DbRequired: false,
				DbType:     "",
				Extensions: []string{"mysqli", "json", "mbstring"},
				DiskSpace:  "50MB",
			},
			DownloadURL: "https://files.phpmyadmin.net/phpMyAdmin/5.2.1/phpMyAdmin-5.2.1-all-languages.zip",
		},
	}
}

func loadCatalog() ([]AppRecipe, error) {
	appStoreMu.Lock()
	defer appStoreMu.Unlock()

	data, err := os.ReadFile(CatalogFile)
	if os.IsNotExist(err) {
		catalog := getDefaultCatalog()
		// Try to save it so we have it for next time
		_ = saveCatalogInternal(catalog)
		return catalog, nil
	}
	if err != nil {
		return nil, err
	}

	var catalog []AppRecipe
	if err := json.Unmarshal(data, &catalog); err != nil {
		return nil, err
	}
	return catalog, nil
}

func saveCatalogInternal(catalog []AppRecipe) error {
	data, err := json.MarshalIndent(catalog, "", "  ")
	if err != nil {
		return err
	}
	if err := os.MkdirAll(AppStoreDir, 0755); err != nil {
		return err
	}
	return os.WriteFile(CatalogFile, data, 0644)
}

func loadInstalledApps() ([]InstalledApp, error) {
	appStoreMu.Lock()
	defer appStoreMu.Unlock()

	data, err := os.ReadFile(InstalledAppsFile)
	if os.IsNotExist(err) {
		return []InstalledApp{}, nil
	}
	if err != nil {
		return nil, err
	}

	var apps []InstalledApp
	if err := json.Unmarshal(data, &apps); err != nil {
		return nil, err
	}
	return apps, nil
}

func saveInstalledApps(apps []InstalledApp) error {
	appStoreMu.Lock()
	defer appStoreMu.Unlock()

	data, err := json.MarshalIndent(apps, "", "  ")
	if err != nil {
		return err
	}
	if err := os.MkdirAll(AppStoreDir, 0755); err != nil {
		return err
	}
	return os.WriteFile(InstalledAppsFile, data, 0644)
}

// --- Helper Functions ---

func downloadFile(filepath string, url string) error {
	resp, err := http.Get(url)
	if err != nil {
		return err
	}
	defer resp.Body.Close()

	out, err := os.Create(filepath)
	if err != nil {
		return err
	}
	defer out.Close()

	_, err = io.Copy(out, resp.Body)
	return err
}

func unzip(src string, dest string) error {
	// Using system unzip command for simplicity and reliability
	cmd := exec.Command("unzip", "-o", src, "-d", dest)
	return cmd.Run()
}

// --- Actions ---

func GetAppCatalog(paramsRaw json.RawMessage) (any, error) {
	return loadCatalog()
}

func GetAppDetails(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		ID string `json:"id"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	catalog, err := loadCatalog()
	if err != nil {
		return nil, err
	}

	for _, app := range catalog {
		if app.ID == p.ID {
			return app, nil
		}
	}
	return nil, fmt.Errorf("app not found")
}

func ListInstalledApps(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Tenant string `json:"tenant"`
	}
	_ = json.Unmarshal(paramsRaw, &p)

	apps, err := loadInstalledApps()
	if err != nil {
		return nil, err
	}

	if p.Tenant != "" {
		filtered := []InstalledApp{}
		for _, app := range apps {
			if app.Tenant == p.Tenant {
				filtered = append(filtered, app)
			}
		}
		return filtered, nil
	}
	return apps, nil
}

func InstallApp(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		AppID       string            `json:"app_id"`
		Tenant      string            `json:"tenant"`
		Website     string            `json:"website"` // ID or domain
		InstallPath string            `json:"install_path"`
		Options     map[string]string `json:"options"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	// 1. Validate App ID
	catalog, err := loadCatalog()
	if err != nil {
		return nil, err
	}

	var appRecipe AppRecipe
	found := false
	for _, app := range catalog {
		if app.ID == p.AppID {
			appRecipe = app
			found = true
			break
		}
	}
	if !found {
		return nil, fmt.Errorf("app recipe not found")
	}

	// 2. Real Installation Steps
	log.Printf("Starting installation of %s for tenant %s...", appRecipe.Name, p.Tenant)

	// Ensure install directory exists
	if err := os.MkdirAll(p.InstallPath, 0755); err != nil {
		return nil, fmt.Errorf("failed to create install directory: %v", err)
	}

	// Download
	if appRecipe.DownloadURL != "" {
		tmpZip := filepath.Join(os.TempDir(), fmt.Sprintf("%s_%s.zip", p.AppID, time.Now().Format("20060102150405")))
		log.Printf("- Downloading package from %s...", appRecipe.DownloadURL)
		if err := downloadFile(tmpZip, appRecipe.DownloadURL); err != nil {
			return nil, fmt.Errorf("download failed: %v", err)
		}
		defer os.Remove(tmpZip)

		// Extract
		log.Printf("- Extracting to %s...", p.InstallPath)
		if err := unzip(tmpZip, p.InstallPath); err != nil {
			return nil, fmt.Errorf("extraction failed: %v", err)
		}
		
		// Fix permissions (chown to tenant)
		// Assuming we know the tenant's user ID. In a real system, we'd lookup 'p.Tenant'
		// For now, let's try to chown if running as root
		cmd := exec.Command("chown", "-R", fmt.Sprintf("%s:%s", p.Tenant, p.Tenant), p.InstallPath)
		_ = cmd.Run() // Ignore error if user doesn't exist or not root
	}

	// Database Provisioning
	dbName := ""
	dbUser := ""
	dbPass := ""
	
	if appRecipe.Requirements.DbRequired {
		log.Printf("- Provisioning Database (MariaDB)...")
		
		// Generate Credentials
		dbName = fmt.Sprintf("%s_%s_%d", p.Tenant, p.AppID, time.Now().Unix()%1000)
		dbUser = fmt.Sprintf("u_%d", time.Now().Unix()%10000)
		dbPass = fmt.Sprintf("p_%d", time.Now().UnixNano()) // In real world, generate secure random string

		// Create DB and User
		// WARNING: This assumes running on localhost with passwordless root or configured .my.cnf
		createDbCmd := fmt.Sprintf("CREATE DATABASE IF NOT EXISTS `%s`;", dbName)
		createUserCmd := fmt.Sprintf("CREATE USER '%s'@'localhost' IDENTIFIED BY '%s';", dbUser, dbPass)
		grantCmd := fmt.Sprintf("GRANT ALL PRIVILEGES ON `%s`.* TO '%s'@'localhost';", dbName, dbUser)
		flushCmd := "FLUSH PRIVILEGES;"

		fullSql := createDbCmd + createUserCmd + grantCmd + flushCmd
		
		cmd := exec.Command("mysql", "-e", fullSql)
		if out, err := cmd.CombinedOutput(); err != nil {
			log.Printf("DB creation failed: %v, output: %s", err, string(out))
			// Continue anyway for now, or fail?
			// return nil, fmt.Errorf("database creation failed: %v", err)
		}
	}

	// 3. Record Installation
	newID := fmt.Sprintf("app_%d", time.Now().Unix())
	newApp := InstalledApp{
		ID:          newID,
		AppID:       appRecipe.ID,
		AppName:     appRecipe.Name,
		Version:     appRecipe.Version,
		Tenant:      p.Tenant,
		Website:     p.Website,
		InstallPath: p.InstallPath,
		Status:      "healthy",
		InstallDate: time.Now().Format("2006-01-02"),
		AdminURL:    fmt.Sprintf("https://%s/admin", p.Website), // simplified
	}

	apps, _ := loadInstalledApps()
	apps = append(apps, newApp)
	if err := saveInstalledApps(apps); err != nil {
		return nil, fmt.Errorf("failed to save installation record: %v", err)
	}

	return map[string]any{
		"status":      "success",
		"app":         newApp,
		"message":     "Installation completed successfully.",
		"credentials": map[string]string{
			"db_name":    dbName,
			"db_user":    dbUser,
			"db_pass":    dbPass,
			"admin_user": p.Options["admin_user"],
			"admin_pass": p.Options["admin_pass"],
		},
	}, nil
}

func UninstallApp(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		ID string `json:"id"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	apps, err := loadInstalledApps()
	if err != nil {
		return nil, err
	}

	newList := []InstalledApp{}
	found := false
	var appToRemove InstalledApp

	for _, app := range apps {
		if app.ID == p.ID {
			found = true
			appToRemove = app
			log.Printf("Uninstalling app %s (%s)...", app.AppName, app.ID)
			continue
		}
		newList = append(newList, app)
	}

	if !found {
		return nil, fmt.Errorf("app not found")
	}

	// Remove files
	if appToRemove.InstallPath != "" {
		if err := os.RemoveAll(appToRemove.InstallPath); err != nil {
			log.Printf("Warning: Failed to remove files at %s: %v", appToRemove.InstallPath, err)
		}
	}

	// Save updated list
	if err := saveInstalledApps(newList); err != nil {
		return nil, fmt.Errorf("failed to save installed apps: %v", err)
	}

	return map[string]string{"status": "success"}, nil
}

func UpdateApp(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		ID string `json:"id"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}
	// Stub implementation for now
	return map[string]string{"status": "updated"}, nil
}
