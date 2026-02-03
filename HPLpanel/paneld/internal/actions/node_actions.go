package actions

import (
	"encoding/json"
	"fmt"
	"log"
	"os/exec"
	"strings"
	"time"
)

// --- Structs ---

type NodeStatus struct {
	Installed      bool   `json:"installed"`
	DefaultVersion string `json:"default_version"`
	ActiveApps     int    `json:"active_apps"`
	TotalPorts     int    `json:"total_ports"`
	CpuUsage       string `json:"cpu_usage"`
	MemUsage       string `json:"mem_usage"`
}

type NodeApp struct {
	ID          string `json:"id"`
	Name        string `json:"name"`
	Tenant      string `json:"tenant"`
	Path        string `json:"path"`
	Port        int    `json:"port"`
	Status      string `json:"status"` // online, stopped, errored
	Uptime      string `json:"uptime"`
	RestartCount int   `json:"restart_count"`
	Cpu         string `json:"cpu"`
	Memory      string `json:"memory"`
	NodeVersion string `json:"node_version"`
	Env         string `json:"env"` // production, development
}

type NodeVersion struct {
	Version string `json:"version"`
	Status  string `json:"status"` // installed, available
	IsLTS   bool   `json:"is_lts"`
}

// --- Helpers ---

func runCmd(name string, args ...string) (string, error) {
	cmd := exec.Command(name, args...)
	out, err := cmd.CombinedOutput()
	return strings.TrimSpace(string(out)), err
}

// PM2 Process Struct (Subset of what pm2 jlist returns)
type PM2Process struct {
	Name string `json:"name"`
	PMID int    `json:"pm_id"`
	Monit struct {
		Memory int `json:"memory"`
		Cpu    float64 `json:"cpu"`
	} `json:"monit"`
	PM2Env struct {
		Status      string `json:"status"`
		Uptime      int64  `json:"pm_uptime"`
		RestartTime int    `json:"restart_time"`
		NodeVersion string `json:"node_version"`
		Env         map[string]string `json:"env"`
		PMCWD       string `json:"pm_cwd"`
	} `json:"pm2_env"`
}

// --- Actions ---

func GetNodeStatus(paramsRaw json.RawMessage) (any, error) {
	status := NodeStatus{}
	
	// Check Node Version
	ver, err := runCmd("node", "-v")
	if err == nil {
		status.Installed = true
		status.DefaultVersion = ver
	} else {
		return status, nil
	}

	// Check PM2
	out, err := runCmd("pm2", "jlist")
	if err == nil {
		var processes []PM2Process
		if err := json.Unmarshal([]byte(out), &processes); err == nil {
			status.ActiveApps = 0
			for _, p := range processes {
				if p.PM2Env.Status == "online" {
					status.ActiveApps++
				}
			}
		}
	}

	return status, nil
}

func ListNodeVersions(paramsRaw json.RawMessage) (any, error) {
	// Real implementation would check 'nvm ls' or similar.
	// Fallback to just showing current version as installed.
	ver, _ := runCmd("node", "-v")
	return []NodeVersion{
		{Version: ver, Status: "installed", IsLTS: true},
	}, nil
}

func ListNodeApps(paramsRaw json.RawMessage) (any, error) {
	out, err := runCmd("pm2", "jlist")
	if err != nil {
		// If pm2 fails, maybe no apps or not installed
		return []NodeApp{}, nil
	}

	var processes []PM2Process
	if err := json.Unmarshal([]byte(out), &processes); err != nil {
		return nil, fmt.Errorf("failed to parse pm2 list: %v", err)
	}

	var apps []NodeApp
	for _, p := range processes {
		memMB := p.Monit.Memory / 1024 / 1024
		
		port := 0
		if pPort, ok := p.PM2Env.Env["PORT"]; ok {
			fmt.Sscanf(pPort, "%d", &port)
		}

		app := NodeApp{
			ID:           fmt.Sprintf("%d", p.PMID),
			Name:         p.Name,
			Tenant:       "root", // Global pm2 runs as root usually
			Path:         p.PM2Env.PMCWD,
			Port:         port,
			Status:       p.PM2Env.Status,
			Uptime:       fmt.Sprintf("%d", (time.Now().UnixMilli()-p.PM2Env.Uptime)/1000), // Seconds
			RestartCount: p.PM2Env.RestartTime,
			Cpu:          fmt.Sprintf("%.1f%%", p.Monit.Cpu),
			Memory:       fmt.Sprintf("%dMB", memMB),
			NodeVersion:  p.PM2Env.NodeVersion,
			Env:          p.PM2Env.Env["NODE_ENV"],
		}
		apps = append(apps, app)
	}

	return apps, nil
}

func CreateNodeApp(paramsRaw json.RawMessage) (any, error) {
	var p NodeApp
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	// Validation
	if p.Name == "" || p.Path == "" {
		return nil, fmt.Errorf("name and path required")
	}

	// pm2 start <path> --name <name> --port <port>
	// Note: pm2 doesn't have a direct --port flag for all scripts, 
	// but usually passed as env or arg.
	// We'll use -- start command if it's npm start, or just the script.
	
	args := []string{"start", p.Path, "--name", p.Name}
	if p.Port > 0 {
		// Pass PORT as environment variable
		// Using 'env' command before pm2 might work, or rely on pm2 ecosystem file.
		// For CLI: pm2 start script.js --name "foo" --env "PORT=3000" (needs ecosystem)
		// Or: PORT=3000 pm2 start ...
		// But exec.Command doesn't do shell env easily without "sh -c".
		// We'll set command Env.
	}
	
	cmd := exec.Command("pm2", args...)
	if p.Port > 0 {
		cmd.Env = append(cmd.Env, fmt.Sprintf("PORT=%d", p.Port))
	}
	
	if out, err := cmd.CombinedOutput(); err != nil {
		return nil, fmt.Errorf("pm2 start failed: %v, output: %s", err, out)
	}

	runCmd("pm2", "save") // Persist

	return map[string]string{"status": "created"}, nil
}

func NodeAppAction(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		ID     string `json:"id"`
		Action string `json:"action"` // start, stop, restart, delete
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	cmdAction := p.Action
	if p.Action == "delete" {
		cmdAction = "delete"
	}

	if _, err := runCmd("pm2", cmdAction, p.ID); err != nil {
		return nil, err
	}
	runCmd("pm2", "save")

	return map[string]string{"status": "ok", "action": p.Action}, nil
}

func InstallNodeVersion(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Version string `json:"version"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}
	
	// Requires n, nvm, or apt.
	// Let's assume 'n' or 'npm install -g n'
	if _, err := exec.LookPath("n"); err == nil {
		log.Printf("Installing Node Version with n: %s", p.Version)
		if _, err := runCmd("n", p.Version); err != nil {
			return nil, err
		}
		return map[string]string{"status": "installed"}, nil
	}
	
	return nil, fmt.Errorf("node version manager (n) not found")
}
