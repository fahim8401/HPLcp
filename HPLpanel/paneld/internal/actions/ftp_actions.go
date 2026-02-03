package actions

import (
	"encoding/json"
	"fmt"
	"io/ioutil"
	"log"
	"os"
	"sync"
)

const FtpDataFile = "/HPLpanel/paneld/data/ftp_users.json"
const FtpConfigFile = "/HPLpanel/paneld/data/ftp_config.json"

type FtpUser struct {
	Username string `json:"username"`
	Password string `json:"password"` // In real app, hash this!
	Status   string `json:"status"`   // "Running", "Stopped"
	RootPath string `json:"root_path"`
	Quota    string `json:"quota"`    // e.g., "1000MB" or "Unlimited"
	Note     string `json:"note"`
}

type FtpConfig struct {
    Port int `json:"port"`
}

var (
	ftpMutex sync.Mutex
)

// Helper to load users
func loadFtpUsers() ([]FtpUser, error) {
	ftpMutex.Lock()
	defer ftpMutex.Unlock()

	if _, err := os.Stat(FtpDataFile); os.IsNotExist(err) {
		return []FtpUser{}, nil
	}

	data, err := ioutil.ReadFile(FtpDataFile)
	if err != nil {
		return nil, err
	}

	var users []FtpUser
	if err := json.Unmarshal(data, &users); err != nil {
		return nil, err
	}
	return users, nil
}

// Helper to save users
func saveFtpUsers(users []FtpUser) error {
	ftpMutex.Lock()
	defer ftpMutex.Unlock()

	data, err := json.MarshalIndent(users, "", "  ")
	if err != nil {
		return err
	}
	return ioutil.WriteFile(FtpDataFile, data, 0644)
}

func loadFtpConfig() (FtpConfig, error) {
    ftpMutex.Lock()
    defer ftpMutex.Unlock()

    defaultConfig := FtpConfig{Port: 21}

    if _, err := os.Stat(FtpConfigFile); os.IsNotExist(err) {
        return defaultConfig, nil
    }

    data, err := ioutil.ReadFile(FtpConfigFile)
    if err != nil {
        return defaultConfig, err
    }

    var config FtpConfig
    if err := json.Unmarshal(data, &config); err != nil {
        return defaultConfig, err
    }
    return config, nil
}

func saveFtpConfig(config FtpConfig) error {
    ftpMutex.Lock()
    defer ftpMutex.Unlock()

    data, err := json.MarshalIndent(config, "", "  ")
    if err != nil {
        return err
    }
    return ioutil.WriteFile(FtpConfigFile, data, 0644)
}

// --- Actions ---

func GetFtpConfig(paramsRaw json.RawMessage) (any, error) {
    return loadFtpConfig()
}

func SetFtpPort(paramsRaw json.RawMessage) (any, error) {
    var p struct {
        Port int `json:"port"`
    }
    if err := json.Unmarshal(paramsRaw, &p); err != nil {
        return nil, fmt.Errorf("invalid params")
    }

    if p.Port <= 0 || p.Port > 65535 {
        return nil, fmt.Errorf("invalid port number")
    }

    config, err := loadFtpConfig()
    if err != nil {
        return nil, err
    }

    config.Port = p.Port
    if err := saveFtpConfig(config); err != nil {
        return nil, err
    }
    
    log.Printf("Updated FTP Port to %d", p.Port)
    return map[string]string{"status": "updated"}, nil
}

func ListFtp(paramsRaw json.RawMessage) (any, error) {
	users, err := loadFtpUsers()
	if err != nil {
		return nil, fmt.Errorf("failed to load ftp users: %v", err)
	}
	return users, nil
}

func CreateFtp(paramsRaw json.RawMessage) (any, error) {
	var p FtpUser
	// Using FtpUser struct directly for params for simplicity
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	if p.Username == "" || p.Password == "" {
		return nil, fmt.Errorf("username and password required")
	}

    // Defaults
    if p.Status == "" { p.Status = "Running" }
    if p.Quota == "" { p.Quota = "Unlimited" }

	users, err := loadFtpUsers()
	if err != nil {
		return nil, err
	}

	// Check duplicate
	for _, u := range users {
		if u.Username == p.Username {
			return nil, fmt.Errorf("ftp user already exists")
		}
	}

	users = append(users, p)
	if err := saveFtpUsers(users); err != nil {
		return nil, err
	}

	log.Printf("Created FTP user: %s", p.Username)
	return map[string]string{"status": "created"}, nil
}

func DeleteFtp(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Username string `json:"username"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	users, err := loadFtpUsers()
	if err != nil {
		return nil, err
	}

	newUsers := []FtpUser{}
	found := false
	for _, u := range users {
		if u.Username != p.Username {
			newUsers = append(newUsers, u)
		} else {
			found = true
		}
	}

	if !found {
		return nil, fmt.Errorf("user not found")
	}

	if err := saveFtpUsers(newUsers); err != nil {
		return nil, err
	}

	log.Printf("Deleted FTP user: %s", p.Username)
	return map[string]string{"status": "deleted"}, nil
}

func UpdateFtp(paramsRaw json.RawMessage) (any, error) {
    var p struct {
        Username string `json:"username"`
        Password string `json:"password,omitempty"`
        Status   string `json:"status,omitempty"`
        RootPath string `json:"root_path,omitempty"`
        Note     string `json:"note,omitempty"`
        Quota    string `json:"quota,omitempty"`
    }
    
    if err := json.Unmarshal(paramsRaw, &p); err != nil {
        return nil, fmt.Errorf("invalid params")
    }
    
    users, err := loadFtpUsers()
    if err != nil {
        return nil, err
    }
    
    found := false
    for i, u := range users {
        if u.Username == p.Username {
            if p.Password != "" { users[i].Password = p.Password }
            if p.Status != "" { users[i].Status = p.Status }
            if p.RootPath != "" { users[i].RootPath = p.RootPath }
            if p.Note != "" { users[i].Note = p.Note }
            if p.Quota != "" { users[i].Quota = p.Quota }
            found = true
            break
        }
    }
    
    if !found {
        return nil, fmt.Errorf("user not found")
    }
    
    if err := saveFtpUsers(users); err != nil {
        return nil, err
    }
    
    return map[string]string{"status": "updated"}, nil
}
