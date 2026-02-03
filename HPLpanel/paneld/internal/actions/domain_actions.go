package actions

import (
	"encoding/json"
	"fmt"
	"log"
	"net"
	"net/http"
	"os"
	"strings"
	"sync"
	"time"
)

// --- Structs ---

type Domain struct {
	ID           string `json:"id"`
	Name         string `json:"name"`
	Tenant       string `json:"tenant"`
	Mode         string `json:"mode"` // "managed" or "external"
	Status       string `json:"status"` // "active", "pending", "error"
	Nameservers  []string `json:"nameservers"`
	WebsiteID    string `json:"website_id,omitempty"` // Linked website
	LastDNSChange string `json:"last_dns_change"`
}

type DNSRecord struct {
	ID       string `json:"id"`
	Type     string `json:"type"` // A, AAAA, CNAME, MX, TXT, etc.
	Name     string `json:"name"` // @ or subdomain
	Value    string `json:"value"`
	TTL      int    `json:"ttl"`
	Priority int    `json:"priority,omitempty"` // For MX
}

type DNSZone struct {
	DomainID    string      `json:"domain_id"`
	Records     []DNSRecord `json:"records"`
	Revision    int         `json:"revision"`
	LastUpdated string      `json:"last_updated"`
}

type DomainHealth struct {
	Domain         string `json:"domain"`
	Resolution     string `json:"resolution"` // "ok", "failed"
	Nameservers    string `json:"nameservers"` // "ok", "mismatch"
	WebReachability string `json:"web_reachability"` // "200 OK", "404", "Connection Refused"
	SslReadiness   bool   `json:"ssl_readiness"`
	Warnings       []string `json:"warnings"`
}

// --- Persistence ---

const DataDir = "/HPLpanel/paneld/data"
const DomainsFile = DataDir + "/domains.json"
const ZonesFile = DataDir + "/zones.json"

var (
	domainMu sync.Mutex
)

func init() {
	os.MkdirAll(DataDir, 0755)
}

func loadDomains() ([]Domain, error) {
	domainMu.Lock()
	defer domainMu.Unlock()
	
	f, err := os.ReadFile(DomainsFile)
	if os.IsNotExist(err) {
		return []Domain{}, nil
	}
	if err != nil {
		return nil, err
	}
	var domains []Domain
	if err := json.Unmarshal(f, &domains); err != nil {
		return nil, err
	}
	return domains, nil
}

func saveDomains(domains []Domain) error {
	domainMu.Lock()
	defer domainMu.Unlock()
	
	data, err := json.MarshalIndent(domains, "", "  ")
	if err != nil {
		return err
	}
	return os.WriteFile(DomainsFile, data, 0644)
}

func loadZones() (map[string]DNSZone, error) {
	domainMu.Lock()
	defer domainMu.Unlock()
	
	f, err := os.ReadFile(ZonesFile)
	if os.IsNotExist(err) {
		return make(map[string]DNSZone), nil
	}
	if err != nil {
		return nil, err
	}
	var zones map[string]DNSZone
	if err := json.Unmarshal(f, &zones); err != nil {
		return nil, err
	}
	return zones, nil
}

func saveZones(zones map[string]DNSZone) error {
	domainMu.Lock()
	defer domainMu.Unlock()
	
	data, err := json.MarshalIndent(zones, "", "  ")
	if err != nil {
		return err
	}
	return os.WriteFile(ZonesFile, data, 0644)
}

// --- Actions ---

func ListDomains(paramsRaw json.RawMessage) (any, error) {
	return loadDomains()
}

func CreateDomain(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Name   string `json:"name"`
		Tenant string `json:"tenant"`
		Mode   string `json:"mode"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	if p.Name == "" {
		return nil, fmt.Errorf("domain name required")
	}
	if !strings.Contains(p.Name, ".") {
		return nil, fmt.Errorf("invalid domain name")
	}

	domains, err := loadDomains()
	if err != nil { return nil, err }

	// Check duplicates
	for _, d := range domains {
		if d.Name == p.Name {
			return nil, fmt.Errorf("domain already exists")
		}
	}

	newID := fmt.Sprintf("dom_%d", time.Now().Unix())
	newDomain := Domain{
		ID:           newID,
		Name:         p.Name,
		Tenant:       p.Tenant,
		Mode:         p.Mode,
		Status:       "pending",
		LastDNSChange: time.Now().Format("2006-01-02 15:04:05"),
	}

	if p.Mode == "managed" {
		newDomain.Nameservers = []string{"ns1.panel.host", "ns2.panel.host"}
		// Initialize empty zone
		zones, _ := loadZones()
		zones[newID] = DNSZone{
			DomainID: newID,
			Revision: 1,
			LastUpdated: time.Now().Format("2006-01-02 15:04:05"),
			Records: []DNSRecord{
				{ID: "rec_def_1", Type: "A", Name: "@", Value: "127.0.0.1", TTL: 3600},
				{ID: "rec_def_2", Type: "CNAME", Name: "www", Value: "@", TTL: 3600},
			},
		}
		saveZones(zones)
	}

	domains = append(domains, newDomain)
	if err := saveDomains(domains); err != nil {
		return nil, err
	}
	
	log.Printf("Created Domain: %s (%s)", p.Name, p.Mode)
	return newDomain, nil
}

func GetDNSZone(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		DomainID string `json:"domain_id"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	zones, err := loadZones()
	if err != nil { return nil, err }

	zone, exists := zones[p.DomainID]
	if !exists {
		return DNSZone{DomainID: p.DomainID, Records: []DNSRecord{}}, nil
	}

	return zone, nil
}

func UpdateDNSZone(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		DomainID string      `json:"domain_id"`
		Records  []DNSRecord `json:"records"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	// Validate Records
	for _, r := range p.Records {
		if r.Type == "A" && !strings.Contains(r.Value, ".") {
			return nil, fmt.Errorf("invalid A record value: %s", r.Value)
		}
	}

	zones, err := loadZones()
	if err != nil { return nil, err }

	zone, exists := zones[p.DomainID]
	if !exists {
		zone = DNSZone{DomainID: p.DomainID, Revision: 0}
	}

	zone.Records = p.Records
	zone.Revision++
	zone.LastUpdated = time.Now().Format("2006-01-02 15:04:05")
	zones[p.DomainID] = zone

	if err := saveZones(zones); err != nil {
		return nil, err
	}

	log.Printf("Updated Zone for %s, Revision %d", p.DomainID, zone.Revision)
	return zone, nil
}

func CheckDomainHealth(paramsRaw json.RawMessage) (any, error) {
	var p struct {
		Domain string `json:"domain"`
	}
	if err := json.Unmarshal(paramsRaw, &p); err != nil {
		return nil, fmt.Errorf("invalid params")
	}

	health := DomainHealth{
		Domain:      p.Domain,
		Resolution:  "failed",
		Nameservers: "unknown",
		WebReachability: "unknown",
	}

	// Real DNS Lookup
	ips, err := net.LookupHost(p.Domain)
	if err == nil && len(ips) > 0 {
		health.Resolution = "ok"
	} else {
		health.Warnings = append(health.Warnings, "Domain does not resolve")
	}

	// Check NS
	ns, err := net.LookupNS(p.Domain)
	if err == nil && len(ns) > 0 {
		health.Nameservers = "ok"
	} else {
		health.Warnings = append(health.Warnings, "No NS records found")
	}

	// Check Web (HTTP)
	client := http.Client{Timeout: 5 * time.Second}
	resp, err := client.Get("http://" + p.Domain)
	if err == nil {
		health.WebReachability = resp.Status
		resp.Body.Close()
	} else {
		health.WebReachability = "unreachable"
		health.Warnings = append(health.Warnings, fmt.Sprintf("Web check failed: %v", err))
	}

	return health, nil
}
