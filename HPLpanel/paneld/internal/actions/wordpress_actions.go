package actions

import (
	"encoding/json"
	"fmt"
	"io/ioutil"
	"os"
	"path/filepath"
	"regexp"
)

// WordPressInfo struct to hold detection results
type WordPressInfo struct {
	Installed   bool   `json:"installed"`
	Version     string `json:"version,omitempty"`
	DBName      string `json:"db_name,omitempty"`
	DBUser      string `json:"db_user,omitempty"`
	TablePrefix string `json:"table_prefix,omitempty"`
	DebugMode   bool   `json:"debug_mode"`
	Path        string `json:"path"`
}

// DetectWordPress scans a website's root path for WordPress installation
func DetectWordPress(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		WebsiteID string `json:"website_id"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	// Load website to get root path
	sites, err := loadWebsites()
	if err != nil {
		return nil, fmt.Errorf("failed to load websites: %v", err)
	}

	var targetSite *Website
	for _, s := range sites {
		if s.ID == p.WebsiteID {
			targetSite = &s
			break
		}
	}

	if targetSite == nil {
		return nil, fmt.Errorf("website not found")
	}

	rootPath := targetSite.RootPath
	configFile := filepath.Join(rootPath, "wp-config.php")

	info := WordPressInfo{
		Installed: false,
		Path:      rootPath,
	}

	// Check if wp-config.php exists
	if _, err := os.Stat(configFile); os.IsNotExist(err) {
		return info, nil
	}

	info.Installed = true

	// Read wp-config.php
	configContent, err := ioutil.ReadFile(configFile)
	if err == nil {
		contentStr := string(configContent)
		
		// Regex extraction (Simple, not perfect but usually sufficient for wp-config.php)
		dbNameRegex := regexp.MustCompile(`define\(\s*['"]DB_NAME['"]\s*,\s*['"](.*?)['"]\s*\);`)
		dbUserRegex := regexp.MustCompile(`define\(\s*['"]DB_USER['"]\s*,\s*['"](.*?)['"]\s*\);`)
		tablePrefixRegex := regexp.MustCompile(`\$table_prefix\s*=\s*['"](.*?)['"];`)
		debugRegex := regexp.MustCompile(`define\(\s*['"]WP_DEBUG['"]\s*,\s*true\s*\);`)

		if match := dbNameRegex.FindStringSubmatch(contentStr); len(match) > 1 {
			info.DBName = match[1]
		}
		if match := dbUserRegex.FindStringSubmatch(contentStr); len(match) > 1 {
			info.DBUser = match[1]
		}
		if match := tablePrefixRegex.FindStringSubmatch(contentStr); len(match) > 1 {
			info.TablePrefix = match[1]
		}
		if debugRegex.MatchString(contentStr) {
			info.DebugMode = true
		}
	}

	// Check version.php
	versionFile := filepath.Join(rootPath, "wp-includes", "version.php")
	versionContent, err := ioutil.ReadFile(versionFile)
	if err == nil {
		versionStr := string(versionContent)
		versionRegex := regexp.MustCompile(`\$wp_version\s*=\s*['"](.*?)['"];`)
		if match := versionRegex.FindStringSubmatch(versionStr); len(match) > 1 {
			info.Version = match[1]
		}
	}

	return info, nil
}

// InstallWordPress installs WordPress
func InstallWordPress(paramsRaw json.RawMessage) (any, error) {
	// Real installation is complex and depends on many factors.
	// We return "Not Implemented" to avoid returning fake success data.
	return nil, fmt.Errorf("automatic WordPress installation is not yet implemented in this version")
}
