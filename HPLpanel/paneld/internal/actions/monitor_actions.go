package actions

import (
	"bufio"
	"encoding/json"
	"os"
	"os/exec"
	"strconv"
	"strings"
)

// MonitorStats holds comprehensive system metrics for the Monitor page
type MonitorStats struct {
	CPU      CPUStats      `json:"cpu"`
	Memory   MemoryStats   `json:"memory"`
	Disk     []DiskStats   `json:"disk"`
	Load     []float64     `json:"load"`
	Network  NetworkStats  `json:"network"`
}

type CPUStats struct {
	UsagePercent float64 `json:"usage_percent"`
	Cores        int     `json:"cores"`
}

type MemoryStats struct {
	Total     uint64 `json:"total"`     // MB
	Used      uint64 `json:"used"`      // MB
	Free      uint64 `json:"free"`      // MB
	Buffers   uint64 `json:"buffers"`   // MB
	Cached    uint64 `json:"cached"`    // MB
	Available uint64 `json:"available"` // MB
}

type DiskStats struct {
	MountPoint  string `json:"mount"`
	Total       string `json:"total"`
	Used        string `json:"used"`
	Free        string `json:"free"`
	UsePercent  string `json:"percent"`
}

type NetworkStats struct {
	RxBytes uint64 `json:"rx_bytes"`
	TxBytes uint64 `json:"tx_bytes"`
}

// ServiceStatus holds status info for a service
type ServiceStatus struct {
	Name    string `json:"name"`
	Status  string `json:"status"` // active, inactive, failed
	Message string `json:"message,omitempty"`
}

// GetMonitorStats collects real-time system metrics specifically for Monitor page
func GetMonitorStats(paramsRaw json.RawMessage) (any, error) {
	stats := MonitorStats{}

	// 1. Load Average (Reusing logic for consistency)
	if load, err := os.ReadFile("/proc/loadavg"); err == nil {
		parts := strings.Fields(string(load))
		if len(parts) >= 3 {
			l1, _ := strconv.ParseFloat(parts[0], 64)
			l2, _ := strconv.ParseFloat(parts[1], 64)
			l3, _ := strconv.ParseFloat(parts[2], 64)
			stats.Load = []float64{l1, l2, l3}
		}
	}

	// 2. Memory
	if mem, err := os.ReadFile("/proc/meminfo"); err == nil {
		scanner := bufio.NewScanner(strings.NewReader(string(mem)))
		memMap := make(map[string]uint64)
		for scanner.Scan() {
			line := scanner.Text()
			parts := strings.Fields(line)
			if len(parts) >= 2 {
				key := strings.TrimSuffix(parts[0], ":")
				val, _ := strconv.ParseUint(parts[1], 10, 64)
				memMap[key] = val / 1024 // Convert to MB
			}
		}
		stats.Memory.Total = memMap["MemTotal"]
		stats.Memory.Free = memMap["MemFree"]
		stats.Memory.Buffers = memMap["Buffers"]
		stats.Memory.Cached = memMap["Cached"]
		stats.Memory.Available = memMap["MemAvailable"]
		stats.Memory.Used = stats.Memory.Total - stats.Memory.Available
	}

	// 3. CPU Usage
	// Use the shared global variable from system_stats.go if possible, or recalculate
	stats.CPU.Cores = 1 // default
	if cpuinfo, err := os.ReadFile("/proc/cpuinfo"); err == nil {
		stats.CPU.Cores = strings.Count(string(cpuinfo), "processor")
	}
    
    // Reuse the global currentCpuUsage from system_stats.go
	cpuMutex.RLock()
	stats.CPU.UsagePercent = currentCpuUsage
	cpuMutex.RUnlock()


	// 4. Disk Usage
	cmd := exec.Command("df", "-h", "--output=target,size,used,avail,pcent")
	if out, err := cmd.Output(); err == nil {
		scanner := bufio.NewScanner(strings.NewReader(string(out)))
		if scanner.Scan() { // Skip header
			for scanner.Scan() {
				parts := strings.Fields(scanner.Text())
				if len(parts) >= 5 {
					mount := parts[0]
					if strings.HasPrefix(mount, "/snap") || strings.HasPrefix(mount, "/run") || strings.HasPrefix(mount, "/sys") || strings.HasPrefix(mount, "/dev") {
						if mount != "/" { continue }
					}
					
					stats.Disk = append(stats.Disk, DiskStats{
						MountPoint: mount,
						Total:      parts[1],
						Used:       parts[2],
						Free:       parts[3],
						UsePercent: strings.TrimSuffix(parts[4], "%"),
					})
				}
			}
		}
	}

	// 5. Network Stats (Real)
	if netDev, err := os.ReadFile("/proc/net/dev"); err == nil {
		scanner := bufio.NewScanner(strings.NewReader(string(netDev)))
		// Skip first 2 header lines
		scanner.Scan()
		scanner.Scan()
		
		var rxTotal, txTotal uint64
		for scanner.Scan() {
			line := scanner.Text()
			parts := strings.Fields(line)
			if len(parts) >= 10 {
				iface := strings.TrimSuffix(parts[0], ":")
				if iface == "lo" { continue } // Skip loopback
				
				rx, _ := strconv.ParseUint(parts[1], 10, 64)
				tx, _ := strconv.ParseUint(parts[9], 10, 64)
				
				rxTotal += rx
				txTotal += tx
			}
		}
		stats.Network = NetworkStats{RxBytes: rxTotal, TxBytes: txTotal}
	}

	return stats, nil
}

// GetServiceStatus checks status of key services
func GetServiceStatus(paramsRaw json.RawMessage) (any, error) {
	services := []string{"nginx", "php8.1-fpm", "mariadb", "cron"} // "freeradius" removed as it might not be installed
	results := make(map[string]ServiceStatus)

	for _, svc := range services {
		cmd := exec.Command("systemctl", "is-active", svc)
		status := "inactive"
		if err := cmd.Run(); err == nil {
			status = "active"
		}
		results[svc] = ServiceStatus{
			Name:   svc,
			Status: status,
		}
	}

	return results, nil
}
