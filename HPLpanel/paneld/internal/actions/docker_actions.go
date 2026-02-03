package actions

import (
	"encoding/json"
	"fmt"
	"log"
	"os/exec"
	"strings"
)

// --- Structs ---

type DockerStatus struct {
	Installed      bool   `json:"installed"`
	Running        bool   `json:"running"`
	Version        string `json:"version"`
	TotalContainers int   `json:"total_containers"`
	RunningContainers int `json:"running_containers"`
	TotalImages    int    `json:"total_images"`
	DiskUsage      string `json:"disk_usage"`
}

type DockerContainer struct {
	ID      string `json:"id"`
	Image   string `json:"image"`
	Name    string `json:"name"`
	Status  string `json:"status"` // Up 2 hours, Exited, etc.
	State   string `json:"state"`  // running, exited
	Ports   string `json:"ports"`
	Created string `json:"created"`
	// Cpu/Mem usage would require 'docker stats' which is slow/streaming
	// For now we might skip or do a quick check if feasible
}

type DockerImage struct {
	ID         string `json:"id"`
	Repository string `json:"repository"`
	Tag        string `json:"tag"`
	Size       string `json:"size"`
	Created    string `json:"created"`
}

type DockerNetwork struct {
	ID      string `json:"id"`
	Name    string `json:"name"`
	Driver  string `json:"driver"`
	Subnet  string `json:"subnet"`
}

type DockerVolume struct {
	Name       string `json:"name"`
	MountPoint string `json:"mount_point"`
	Size       string `json:"size"`
}

// --- Helper ---

func runDockerCmd(args ...string) (string, error) {
	cmd := exec.Command("docker", args...)
	out, err := cmd.CombinedOutput()
	return strings.TrimSpace(string(out)), err
}

// --- Actions ---

func GetDockerStatus(paramsRaw json.RawMessage) (any, error) {
	status := DockerStatus{}

	// Check if docker executable exists
	if _, err := exec.LookPath("docker"); err != nil {
		status.Installed = false
		return status, nil
	}
	
	// Check Install
	ver, err := runDockerCmd("version", "--format", "{{.Server.Version}}")
	if err == nil {
		status.Installed = true
		status.Running = true
		status.Version = ver
	} else {
		// Try client version if server not running
		ver, err := runDockerCmd("version", "--format", "{{.Client.Version}}")
		if err == nil {
			status.Installed = true
			status.Version = ver
			status.Running = false
		} else {
			return status, nil // Not installed
		}
	}

	if status.Running {
		// Counts
		if out, err := runDockerCmd("info", "--format", "{{.Containers}}"); err == nil {
			fmt.Sscanf(out, "%d", &status.TotalContainers)
		}
		if out, err := runDockerCmd("info", "--format", "{{.ContainersRunning}}"); err == nil {
			fmt.Sscanf(out, "%d", &status.RunningContainers)
		}
		if out, err := runDockerCmd("info", "--format", "{{.Images}}"); err == nil {
			fmt.Sscanf(out, "%d", &status.TotalImages)
		}
		// Disk Usage (df)
		// docker system df --format "{{.Size}}" (this gives total, but let's just grab the summary)
		// Simpler: just leave empty or run 'docker system df'
	}

	return status, nil
}

func InstallDocker(paramsRaw json.RawMessage) (any, error) {
	// This is heavy. Usually handled by installer.
	// But if requested:
	if _, err := exec.LookPath("docker"); err == nil {
		return map[string]string{"status": "already_installed"}, nil
	}
	
	// Basic install script
	cmd := exec.Command("sh", "-c", "curl -fsSL https://get.docker.com | sh")
	if err := cmd.Run(); err != nil {
		return nil, fmt.Errorf("install failed: %v", err)
	}
	return map[string]string{"status": "installed"}, nil
}

func ListDockerContainers(paramsRaw json.RawMessage) (any, error) {
	if _, err := exec.LookPath("docker"); err != nil {
		return []DockerContainer{}, nil
	}

	// Use --format json (Docker 20.10+) or construct json manually
	// {{json .}} is safest
	out, err := runDockerCmd("ps", "-a", "--format", "{{json .}}")
	if err != nil {
		return nil, err
	}

	var containers []DockerContainer
	lines := strings.Split(out, "\n")
	for _, line := range lines {
		if line == "" { continue }
		var raw map[string]interface{}
		if err := json.Unmarshal([]byte(line), &raw); err != nil {
			continue
		}
		
		c := DockerContainer{
			ID:      raw["ID"].(string),
			Image:   raw["Image"].(string),
			Name:    raw["Names"].(string),
			Status:  raw["Status"].(string),
			State:   raw["State"].(string),
			Ports:   raw["Ports"].(string),
			Created: raw["CreatedAt"].(string),
		}
		containers = append(containers, c)
	}

	return containers, nil
}

func ListDockerImages(paramsRaw json.RawMessage) (any, error) {
	out, err := runDockerCmd("images", "--format", "{{json .}}")
	if err != nil {
		return nil, err
	}

	var images []DockerImage
	lines := strings.Split(out, "\n")
	for _, line := range lines {
		if line == "" { continue }
		var raw map[string]interface{}
		if err := json.Unmarshal([]byte(line), &raw); err != nil {
			continue
		}

		img := DockerImage{
			ID:         raw["ID"].(string),
			Repository: raw["Repository"].(string),
			Tag:        raw["Tag"].(string),
			Size:       raw["Size"].(string),
			Created:    raw["CreatedAt"].(string),
		}
		images = append(images, img)
	}
	return images, nil
}

func DockerContainerAction(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		ID     string `json:"id"`
		Action string `json:"action"` // start, stop, restart, remove
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	cmdAction := p.Action
	if p.Action == "remove" {
		cmdAction = "rm"
	}

	if _, err := runDockerCmd(cmdAction, p.ID); err != nil {
		return nil, err
	}
	
	return map[string]string{"status": "ok", "action": p.Action}, nil
}

func PullDockerImage(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Image string `json:"image"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}
	
	log.Printf("Pulling image: %s", p.Image)
	// This might time out if blocking. In real app, run async.
	if _, err := runDockerCmd("pull", p.Image); err != nil {
		return nil, err
	}
	return map[string]string{"status": "pulled"}, nil
}

func ListDockerNetworks(paramsRaw json.RawMessage) (any, error) {
	out, err := runDockerCmd("network", "ls", "--format", "{{json .}}")
	if err != nil {
		return nil, err
	}

	var networks []DockerNetwork
	lines := strings.Split(out, "\n")
	for _, line := range lines {
		if line == "" { continue }
		var raw map[string]interface{}
		if err := json.Unmarshal([]byte(line), &raw); err != nil {
			continue
		}
		// Docker network ls json keys: ID, Name, Driver, Scope... Subnet not in basic ls
		// We might need 'inspect' for subnet, but let's stick to basic list for now.
		
		n := DockerNetwork{
			ID:     raw["ID"].(string),
			Name:   raw["Name"].(string),
			Driver: raw["Driver"].(string),
		}
		networks = append(networks, n)
	}
	return networks, nil
}

func ListDockerVolumes(paramsRaw json.RawMessage) (any, error) {
	out, err := runDockerCmd("volume", "ls", "--format", "{{json .}}")
	if err != nil {
		return nil, err
	}

	var volumes []DockerVolume
	lines := strings.Split(out, "\n")
	for _, line := range lines {
		if line == "" { continue }
		var raw map[string]interface{}
		if err := json.Unmarshal([]byte(line), &raw); err != nil {
			continue
		}
		v := DockerVolume{
			Name:       raw["Name"].(string),
			MountPoint: raw["Mountpoint"].(string),
			// Size requires 'du' on mountpoint, skip for now
		}
		volumes = append(volumes, v)
	}
	return volumes, nil
}
