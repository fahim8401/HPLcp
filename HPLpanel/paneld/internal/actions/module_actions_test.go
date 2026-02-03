package actions

import (
	"encoding/json"
	"os"
	"path/filepath"
	"testing"
)

func TestMain(m *testing.M) {
	// Setup temp config dir
	tmpDir, err := os.MkdirTemp("", "paneld_test")
	if err != nil {
		panic(err)
	}
	defer os.RemoveAll(tmpDir)

	// Override configDir in actions.go (we need to export it or make it accessible, 
	// but since it's same package, we can access it if it's var)
	// Wait, configDir is var in module_actions.go, so we can override it.
	configDir = tmpDir
	dbServersFile = filepath.Join(configDir, "db_servers.json")

	// Run tests
	os.Exit(m.Run())
}

func TestListDbServers(t *testing.T) {
	// Initial list should be empty
	res, err := ListDbServers(json.RawMessage(`{}`))
	if err != nil {
		t.Fatalf("ListDbServers failed: %v", err)
	}

	servers, ok := res.([]DbServerParams)
	if !ok {
		t.Fatalf("Expected []DbServerParams, got %T", res)
	}

	if len(servers) != 0 {
		t.Errorf("Expected 0 servers, got %d", len(servers))
	}
}

func TestAddDbServer(t *testing.T) {
	// Add a server
	params := `{"type":"mysql", "host":"localhost", "port":"3306", "username":"root", "password":"password", "name":"New Server"}`
	res, err := AddDbServer(json.RawMessage(params))
	if err != nil {
		t.Fatalf("AddDbServer failed: %v", err)
	}

	resMap, ok := res.(map[string]string)
	if !ok {
		t.Fatalf("Expected map[string]string, got %T", res)
	}

	if resMap["status"] != "added" {
		t.Errorf("Expected status 'added', got %s", resMap["status"])
	}

	// Verify it's in the list
	resList, _ := ListDbServers(json.RawMessage(`{}`))
	servers := resList.([]DbServerParams)
	if len(servers) != 1 {
		t.Errorf("Expected 1 server, got %d", len(servers))
	}
	if servers[0].Name != "New Server" {
		t.Errorf("Expected server name 'New Server', got '%s'", servers[0].Name)
	}
}
