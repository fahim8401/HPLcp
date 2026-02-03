package actions

import (
	"encoding/json"
	"fmt"
	"io/ioutil"
	"log"
	"os"
	"sync"
)

const WpToolkitDataFile = "/HPLpanel/paneld/data/wptoolkit.json"

type WpSite struct {
	ID        string `json:"id"`
	Name      string `json:"name"` // Site name / Domain
	Path      string `json:"path"`
	Status    string `json:"status"` // Running, Stopped
	SSL       string `json:"ssl"`    // Enabled, Disabled, Expired
	PHPVer    string `json:"php_ver"`
	Requests  int    `json:"requests"`
	Backup    string `json:"backup"` // "None" or date
}

var (
	wpMutex sync.Mutex
)

// Helper to load sites
func loadWpSites() ([]WpSite, error) {
	wpMutex.Lock()
	defer wpMutex.Unlock()

	if _, err := os.Stat(WpToolkitDataFile); os.IsNotExist(err) {
		return []WpSite{}, nil
	}

	data, err := ioutil.ReadFile(WpToolkitDataFile)
	if err != nil {
		return nil, err
	}

	var sites []WpSite
	if err := json.Unmarshal(data, &sites); err != nil {
		return nil, err
	}
	return sites, nil
}

// Helper to save sites
func saveWpSites(sites []WpSite) error {
	wpMutex.Lock()
	defer wpMutex.Unlock()

	data, err := json.MarshalIndent(sites, "", "  ")
	if err != nil {
		return err
	}
	return ioutil.WriteFile(WpToolkitDataFile, data, 0644)
}

// --- Actions ---

func ListWpSites(paramsRaw json.RawMessage) (any, error) {
	sites, err := loadWpSites()
	if err != nil {
		return nil, fmt.Errorf("failed to load wp sites: %v", err)
	}
	return sites, nil
}

func CreateWpSite(paramsRaw json.RawMessage) (any, error) {
	var p WpSite
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	if p.Name == "" {
		return nil, fmt.Errorf("site name required")
	}

    // Defaults
    if p.Status == "" { p.Status = "Running" }
    if p.SSL == "" { p.SSL = "Not Set" }
    if p.ID == "" { p.ID = p.Name } // Simple ID gen

	sites, err := loadWpSites()
	if err != nil {
		return nil, err
	}

	// Check duplicate
	for _, s := range sites {
		if s.Name == p.Name {
			return nil, fmt.Errorf("wp site already exists")
		}
	}

	sites = append(sites, p)
	if err := saveWpSites(sites); err != nil {
		return nil, err
	}

	log.Printf("Created WP site: %s", p.Name)
	return map[string]string{"status": "created"}, nil
}

func DeleteWpSite(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Name string `json:"name"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	sites, err := loadWpSites()
	if err != nil {
		return nil, err
	}

	newSites := []WpSite{}
	found := false
	for _, s := range sites {
		if s.Name != p.Name {
			newSites = append(newSites, s)
		} else {
			found = true
		}
	}

	if !found {
		return nil, fmt.Errorf("site not found")
	}

	if err := saveWpSites(newSites); err != nil {
		return nil, err
	}

	log.Printf("Deleted WP site: %s", p.Name)
	return map[string]string{"status": "deleted"}, nil
}
