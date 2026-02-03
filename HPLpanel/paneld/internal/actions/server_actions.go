package actions

import (
	"bufio"
	"encoding/json"
	"fmt"
	"log"
	"net"
	"os"
	"os/exec"
	"strings"
)

// --- Structs ---

type ServerInfo struct {
	Hostname   string   `json:"hostname"`
	OS         string   `json:"os"`
	Kernel     string   `json:"kernel"`
	Timezone   string   `json:"timezone"`
	Uptime     string   `json:"uptime"`
	IPs        []string `json:"ips"`
}

type ServiceActionParams struct {
	Name   string `json:"name"`
	Action string `json:"action"` // start, stop, restart, reload
}

type UpdateParams struct {
	Packages []string `json:"packages"`
}

// --- Actions ---

func GetServerInfo(paramsRaw json.RawMessage) (any, error) {
	info := ServerInfo{}

	// Hostname
	if h, err := os.Hostname(); err == nil {
		info.Hostname = h
	}

	// OS (Read /etc/os-release)
	if data, err := os.ReadFile("/etc/os-release"); err == nil {
		scanner := bufio.NewScanner(strings.NewReader(string(data)))
		for scanner.Scan() {
			line := scanner.Text()
			if strings.HasPrefix(line, "PRETTY_NAME=") {
				info.OS = strings.Trim(strings.TrimPrefix(line, "PRETTY_NAME="), "\"")
				break
			}
		}
	}

	// Kernel (uname -r)
	if out, err := exec.Command("uname", "-r").Output(); err == nil {
		info.Kernel = strings.TrimSpace(string(out))
	}

	// Timezone (date +%Z)
	if out, err := exec.Command("date", "+%Z").Output(); err == nil {
		info.Timezone = strings.TrimSpace(string(out))
	}

	// Uptime (uptime -p)
	if out, err := exec.Command("uptime", "-p").Output(); err == nil {
		info.Uptime = strings.TrimSpace(string(out))
	}

	// IPs
	if ifaces, err := net.Interfaces(); err == nil {
		for _, i := range ifaces {
			addrs, err := i.Addrs()
			if err != nil {
				continue
			}
			for _, addr := range addrs {
				var ip net.IP
				switch v := addr.(type) {
				case *net.IPNet:
					ip = v.IP
				case *net.IPAddr:
					ip = v.IP
				}
				if ip != nil && !ip.IsLoopback() && ip.To4() != nil {
					info.IPs = append(info.IPs, ip.String())
				}
			}
		}
	}

	return info, nil
}

func ListServices(paramsRaw json.RawMessage) (any, error) {
	// List managed services
	// In real world, we might want to allow this list to be dynamic
	services := []string{"nginx", "php8.1-fpm", "mariadb", "cron", "fail2ban", "ssh"}
	var result []map[string]string

	for _, name := range services {
		status := "inactive"
		cmd := exec.Command("systemctl", "is-active", name)
		if err := cmd.Run(); err == nil {
			status = "active"
		}
		
		// Get uptime/start time if active
		// systemctl show -p ActiveEnterTimestamp <service>
		uptime := "unknown"
		if status == "active" {
			out, _ := exec.Command("systemctl", "show", "-p", "ActiveEnterTimestamp", name).Output()
			// Format: ActiveEnterTimestamp=Wed 2023-10-25 10:00:00 UTC
			parts := strings.Split(strings.TrimSpace(string(out)), "=")
			if len(parts) > 1 {
				uptime = parts[1]
			}
		}

		result = append(result, map[string]string{
			"name":   name,
			"status": status,
			"uptime": uptime,
		})
	}
	return result, nil
}

func ManageService(paramsRaw json.RawMessage) (any, error) {
	var p ServiceActionParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	allowedServices := map[string]bool{
		"nginx": true, "php8.1-fpm": true, "mariadb": true, 
		"cron": true, "fail2ban": true, "ssh": true,
	}

	if !allowedServices[p.Name] {
		// Allow generic php-fpm if needed
		if !strings.HasPrefix(p.Name, "php") {
			return nil, fmt.Errorf("service not allowed")
		}
	}

	log.Printf("Service Action: %s %s", p.Action, p.Name)

	// Validate action
	validActions := map[string]bool{"start": true, "stop": true, "restart": true, "reload": true}
	if !validActions[p.Action] {
		return nil, fmt.Errorf("invalid action")
	}

	// Special check for Nginx reload/restart
	if p.Name == "nginx" && (p.Action == "reload" || p.Action == "restart") {
		if err := exec.Command("nginx", "-t").Run(); err != nil {
			return nil, fmt.Errorf("nginx config test failed, aborting %s", p.Action)
		}
	}

	if out, err := exec.Command("systemctl", p.Action, p.Name).CombinedOutput(); err != nil {
		return nil, fmt.Errorf("failed to %s %s: %v, output: %s", p.Action, p.Name, err, string(out))
	}

	return map[string]string{"status": "ok", "message": fmt.Sprintf("%s %s initiated", p.Name, p.Action)}, nil
}

func TestNginxConfig(paramsRaw json.RawMessage) (any, error) {
	cmd := exec.Command("nginx", "-t")
	out, err := cmd.CombinedOutput()
	status := "ok"
	if err != nil {
		status = "error"
	}
	return map[string]string{
		"status": status,
		"output": string(out),
	}, nil
}

func ListUpdates(paramsRaw json.RawMessage) (any, error) {
	// apt list --upgradable
	// Note: this command might return nothing if 'apt update' hasn't been run recently
	cmd := exec.Command("apt", "list", "--upgradable")
	out, err := cmd.CombinedOutput()
	if err != nil {
		// Return empty list instead of error if apt fails or returns non-zero (e.g. no updates? or command missing)
		// To be safe, just return empty list
		return []map[string]string{}, nil
	}

	lines := strings.Split(string(out), "\n")
	var updates []map[string]string

	for _, line := range lines {
		if strings.Contains(line, "Listing...") { continue }
		if strings.TrimSpace(line) == "" { continue }
		
		// Format: package/release version arch [upgradable from: version]
		parts := strings.Fields(line)
		if len(parts) >= 2 {
			pkgName := strings.Split(parts[0], "/")[0]
			newVer := parts[1]
			updates = append(updates, map[string]string{
				"package": pkgName,
				"new":     newVer,
				"current": "unknown", // parsing installed version requires dpkg -l
			})
		}
	}

	return updates, nil
}

func ApplyUpdates(paramsRaw json.RawMessage) (any, error) {
	var p UpdateParams
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}
	
	if len(p.Packages) == 0 {
		return nil, fmt.Errorf("no packages specified")
	}

	log.Printf("Updating packages: %v", p.Packages)
	
	// apt-get install --only-upgrade -y pkg1 pkg2 ...
	args := append([]string{"install", "--only-upgrade", "-y"}, p.Packages...)
	cmd := exec.Command("apt-get", args...)
	
	// This takes time, usually we should run in background or return stream
	// For now, we block but with a timeout logic in caller usually
	// Or we just return success and let it run in background?
	// Safety first: run and wait.
	
	if out, err := cmd.CombinedOutput(); err != nil {
		return nil, fmt.Errorf("update failed: %v, output: %s", err, string(out))
	}
	
	return map[string]string{"status": "updated", "count": fmt.Sprintf("%d", len(p.Packages))}, nil
}

func RollbackConfig(paramsRaw json.RawMessage) (any, error) {
	// This action is ambiguous in server context vs settings context.
	// If it refers to reverting a file edit, we need a specific file path.
	// For now, return error as it's not safe to implement vaguely.
	return nil, fmt.Errorf("rollback not implemented for generic server config")
}
