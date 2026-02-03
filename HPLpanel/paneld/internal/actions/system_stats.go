package actions

import (
	"encoding/json"
	"fmt"
	"io"
	"io/ioutil"
	"net/http"
	"runtime"
	"strconv"
	"strings"
	"sync"
	"syscall"
	"time"
)

type SystemStats struct {
	CpuLoad    []float64 `json:"cpu_load"` // [1min, 5min, 15min]
	CpuPercent float64   `json:"cpu_percent"`
	RamTotal   uint64    `json:"ram_total"` // MB
	RamUsed    uint64    `json:"ram_used"`  // MB
	DiskUsage  uint64    `json:"disk_usage"` // Percent
	Uptime     uint64    `json:"uptime"`     // Seconds
	OS         string    `json:"os"`
	PublicIP   string    `json:"public_ip"`
}

var (
	currentCpuUsage float64
	cpuMutex        sync.RWMutex
	cachedPublicIP  string
	ipCacheTime     time.Time
)

func getPublicIP() string {
	if cachedPublicIP != "" && time.Since(ipCacheTime) < 1*time.Hour {
		return cachedPublicIP
	}

	services := []string{
		"https://api.ipify.org?format=text",
		"https://ifconfig.me/ip",
		"https://icanhazip.com",
	}

	for _, svc := range services {
		client := &http.Client{Timeout: 2 * time.Second}
		resp, err := client.Get(svc)
		if err == nil {
			defer resp.Body.Close()
			body, err := io.ReadAll(resp.Body)
			if err == nil {
				ip := strings.TrimSpace(string(body))
				if len(ip) > 0 && len(ip) < 46 { // IPv6 is max 45 chars
					cachedPublicIP = ip
					ipCacheTime = time.Now()
					return ip
				}
			}
		}
	}
	return "Unknown"
}

func StartMonitoring() {
	go func() {
		var prevIdle, prevTotal uint64
		for {
			idle, total := getCpuSample()
			if prevTotal > 0 {
				idleDelta := float64(idle - prevIdle)
				totalDelta := float64(total - prevTotal)
				usage := 0.0
				if totalDelta > 0 {
					usage = (1.0 - (idleDelta / totalDelta)) * 100.0
				}
				cpuMutex.Lock()
				currentCpuUsage = usage
				cpuMutex.Unlock()
			}
			prevIdle = idle
			prevTotal = total
			time.Sleep(1 * time.Second)
		}
	}()
}

func getCpuSample() (uint64, uint64) {
	data, err := ioutil.ReadFile("/proc/stat")
	if err != nil {
		return 0, 0
	}
	lines := strings.Split(string(data), "\n")
	for _, line := range lines {
		fields := strings.Fields(line)
		if len(fields) > 4 && fields[0] == "cpu" {
			user, _ := strconv.ParseUint(fields[1], 10, 64)
			nice, _ := strconv.ParseUint(fields[2], 10, 64)
			system, _ := strconv.ParseUint(fields[3], 10, 64)
			idle, _ := strconv.ParseUint(fields[4], 10, 64)
			iowait, _ := strconv.ParseUint(fields[5], 10, 64)
			irq, _ := strconv.ParseUint(fields[6], 10, 64)
			softirq, _ := strconv.ParseUint(fields[7], 10, 64)
			steal, _ := strconv.ParseUint(fields[8], 10, 64)
			
			total := user + nice + system + idle + iowait + irq + softirq + steal
			return idle + iowait, total
		}
	}
	return 0, 0
}

func GetSystemStats(paramsRaw json.RawMessage) (any, error) {
	fmt.Println("Getting system stats...")
	stats := SystemStats{
		OS:       runtime.GOOS + "/" + runtime.GOARCH,
		PublicIP: getPublicIP(),
	}
	fmt.Printf("Public IP: %s\n", stats.PublicIP)

	// 0. CPU Percent
	cpuMutex.RLock()
	stats.CpuPercent = currentCpuUsage
	cpuMutex.RUnlock()

	// 1. Load Average
	if data, err := ioutil.ReadFile("/proc/loadavg"); err == nil {
		fields := strings.Fields(string(data))
		if len(fields) >= 3 {
			l1, _ := strconv.ParseFloat(fields[0], 64)
			l2, _ := strconv.ParseFloat(fields[1], 64)
			l3, _ := strconv.ParseFloat(fields[2], 64)
			stats.CpuLoad = []float64{l1, l2, l3}
		}
	}

	// 2. Memory
	if data, err := ioutil.ReadFile("/proc/meminfo"); err == nil {
		lines := strings.Split(string(data), "\n")
		var total, free, available, buffers, cached uint64
		for _, line := range lines {
			parts := strings.Fields(line)
			if len(parts) < 2 {
				continue
			}
			val, _ := strconv.ParseUint(parts[1], 10, 64)
			key := strings.TrimSuffix(parts[0], ":")
			switch key {
			case "MemTotal":
				total = val
			case "MemFree":
				free = val
			case "MemAvailable":
				available = val
			case "Buffers":
				buffers = val
			case "Cached":
				cached = val
			}
		}
		stats.RamTotal = total / 1024
		// Used = Total - Free - Buffers - Cached (standard Linux calculation)
		// Or simpler: Total - Available
		if available > 0 {
			stats.RamUsed = (total - available) / 1024
		} else {
			stats.RamUsed = (total - free - buffers - cached) / 1024
		}
	}

	// 3. Disk
	var stat syscall.Statfs_t
	if err := syscall.Statfs("/", &stat); err == nil {
		total := stat.Blocks * uint64(stat.Bsize)
		free := stat.Bfree * uint64(stat.Bsize)
		if total > 0 {
			stats.DiskUsage = 100 - (free * 100 / total)
		}
	}

	// 4. Uptime
	if data, err := ioutil.ReadFile("/proc/uptime"); err == nil {
		fields := strings.Fields(string(data))
		if len(fields) > 0 {
			val, _ := strconv.ParseFloat(fields[0], 64)
			stats.Uptime = uint64(val)
		}
	}

	// Return struct (raw values) so Controller can format
	return stats, nil
}
