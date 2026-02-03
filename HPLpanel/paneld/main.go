package main

import (
	"encoding/json"
	"log"
	"net"
	"net/http"
	"os"
	"os/signal"
	"syscall"

	"github.com/hpl/paneld/internal/actions"
)

const SocketPath = "/run/paneld.sock"

func main() {
	// 1. Setup Signal Handling
	c := make(chan os.Signal, 1)
	signal.Notify(c, os.Interrupt, syscall.SIGTERM)

	// Start Background Monitoring
	actions.StartMonitoring()

	// 2. Clean up old socket
	if err := os.RemoveAll(SocketPath); err != nil {
		log.Fatalf("Failed to remove old socket: %v", err)
	}

	// 3. Listen on Unix Socket
	listener, err := net.Listen("unix", SocketPath)
	if err != nil {
		log.Fatalf("Failed to listen on socket: %v", err)
	}
	defer listener.Close()

	// 4. Secure the socket (chmod 777 for www-data access)
	if err := os.Chmod(SocketPath, 0777); err != nil {
		log.Fatalf("Failed to chmod socket: %v", err)
	}
	// TODO: Lookup GID for 'panel' group and Chown
	// group, err := user.LookupGroup("panel")
	// if err == nil {
	//     gid, _ := strconv.Atoi(group.Gid)
	//     os.Chown(SocketPath, 0, gid)
	// }

	log.Printf("paneld listening on %s", SocketPath)

	// 5. Setup Router
	mux := http.NewServeMux()
	mux.HandleFunc("/api/v1/execute", handleExecute)
	mux.HandleFunc("/health", func(w http.ResponseWriter, r *http.Request) {
		w.WriteHeader(http.StatusOK)
		w.Write([]byte(`{"status":"ok"}`))
	})

	// 6. Start Server
	go func() {
		if err := http.Serve(listener, mux); err != nil {
			log.Printf("Server error: %v", err)
		}
	}()

	// Wait for signal
	<-c
	log.Println("Shutting down paneld...")
}

type RequestPayload struct {
	Action string          `json:"action"`
	Params json.RawMessage `json:"params"`
}

type ResponsePayload struct {
	Success bool   `json:"success"`
	Message string `json:"message,omitempty"`
	Data    any    `json:"data,omitempty"`
}

func handleExecute(w http.ResponseWriter, r *http.Request) {
	if r.Method != "POST" {
		http.Error(w, "Method not allowed", http.StatusMethodNotAllowed)
		return
	}

	var req RequestPayload
	if err := json.NewDecoder(r.Body).Decode(&req); err != nil {
		sendError(w, "Invalid JSON", http.StatusBadRequest)
		return
	}

	log.Printf("Received action: %s", req.Action)

	// Dispatcher
	var err error
	var result any

	switch req.Action {
	case "tenant.create":
		result, err = actions.CreateTenant(req.Params)
	case "service.reload":
		result, err = actions.ReloadService(req.Params)
	// --- Extra Actions ---
	case "app.create":
		result, err = actions.CreateApp(req.Params)
	case "database.create":
		result, err = actions.CreateDatabase(req.Params)
	case "ssl.issue":
		result, err = actions.IssueSSL(req.Params)
	// --- Ops Actions ---
	case "cron.status":
		result, err = actions.GetCronStatus(req.Params)
	case "cron.list":
		result, err = actions.ListCronJobs(req.Params)
	case "cron.create":
		result, err = actions.CreateCronJob(req.Params)
	case "cron.toggle":
		result, err = actions.ToggleCronJob(req.Params)
	case "cron.run":
		result, err = actions.RunCronJob(req.Params)
	case "cron.delete":
		result, err = actions.DeleteCronJob(req.Params)
	case "cron.history":
		result, err = actions.GetCronHistory(req.Params)
	case "file.read":
		result, err = actions.ReadFile(req.Params)
	case "file.write":
		result, err = actions.WriteFile(req.Params)
	case "file.delete":
		result, err = actions.DeleteFile(req.Params)
	case "file.list":
		result, err = actions.ListFiles(req.Params)
	case "file.mkdir":
		result, err = actions.MakeDir(req.Params)
	case "file.rename":
		result, err = actions.RenameFile(req.Params)
	case "file.chmod":
		result, err = actions.ChmodFile(req.Params)
	case "ftp.create":
		result, err = actions.CreateFtp(req.Params)
	case "ftp.list":
		result, err = actions.ListFtp(req.Params)
	case "ftp.delete":
		result, err = actions.DeleteFtp(req.Params)
	case "ftp.update":
		result, err = actions.UpdateFtp(req.Params)
	case "ftp.config":
		result, err = actions.GetFtpConfig(req.Params)
	case "ftp.set_port":
		result, err = actions.SetFtpPort(req.Params)
	case "php.install_ext":
		result, err = actions.InstallExtension(req.Params)
	case "system.stats":
		result, err = actions.GetSystemStats(req.Params)
	case "wptoolkit.list":
		result, err = actions.ListWpSites(req.Params)
	case "wptoolkit.create":
		result, err = actions.CreateWpSite(req.Params)
	case "wptoolkit.delete":
		result, err = actions.DeleteWpSite(req.Params)
	// case "docker.container.list": moved to Docker Actions
	// case "docker.image.list": moved to Docker Actions
	// case "docker.container.action": moved to Docker Actions
	// --- Website Management Actions ---
	case "website.list":
		result, err = actions.ListWebsites(req.Params)
	case "website.get":
		result, err = actions.GetWebsite(req.Params)
	case "website.create":
		result, err = actions.CreateWebsite(req.Params)
	case "website.delete":
		result, err = actions.DeleteWebsite(req.Params)
	case "website.validate_domain":
		result, err = actions.ValidateDomain(req.Params)
	case "website.verify_config":
		result, err = actions.VerifyNginxConfig(req.Params)
	case "website.toggle":
		result, err = actions.ToggleWebsite(req.Params)
	// --- Security Actions ---
	case "security.status":
		result, err = actions.GetSecurityStatus(req.Params)
	case "firewall.manage":
		result, err = actions.ManageFirewall(req.Params)
	case "firewall.list": // Added back for compatibility if UI needs it
		result, err = actions.GetSecurityStatus(req.Params) // Using GetSecurityStatus instead
	case "ssh.manage":
		result, err = actions.ManageSSH(req.Params)
	// --- Monitor Actions ---
	case "monitor.stats":
		result, err = actions.GetMonitorStats(req.Params)
	case "monitor.services":
		result, err = actions.GetServiceStatus(req.Params)
	// --- WordPress Actions ---
	case "wordpress.detect":
		result, err = actions.DetectWordPress(req.Params)
	case "wordpress.install":
		result, err = actions.InstallWordPress(req.Params)
	// --- WAF Actions ---
	case "waf.status":
		result, err = actions.GetWafStatus(req.Params)
	case "waf.global_settings":
		result, err = actions.UpdateWafGlobal(req.Params)
	case "waf.site_config":
		result, err = actions.GetWafSiteConfig(req.Params)
	case "waf.site_update":
		result, err = actions.UpdateWafSite(req.Params)
	// --- Database Module Actions ---
	case "db.stats":
		result, err = actions.GetDbStats(req.Params)
	case "db.list":
		result, err = actions.ListDatabases(req.Params)
	// case "db.create" is already handled by database.create but let's standardize
	case "db.create":
		result, err = actions.CreateDatabase(req.Params)
	case "db.delete":
		result, err = actions.DeleteDatabase(req.Params)
	case "db.backup":
		result, err = actions.CreateDbBackup(req.Params)
	case "db.restore":
		result, err = actions.RestoreDbBackup(req.Params)
	case "db.slowlog":
		result, err = actions.GetSlowQueryLog(req.Params)
	// --- Server Module Actions ---
	case "server.info":
		result, err = actions.GetServerInfo(req.Params)
	case "server.services":
		result, err = actions.ListServices(req.Params)
	case "server.service.action":
		result, err = actions.ManageService(req.Params)
	case "server.nginx.test":
		result, err = actions.TestNginxConfig(req.Params)
	case "server.updates":
		result, err = actions.ListUpdates(req.Params)
	case "server.updates.apply":
		result, err = actions.ApplyUpdates(req.Params)
	case "server.config.rollback":
		result, err = actions.RollbackConfig(req.Params)
	case "waf.logs":
		result, err = actions.GetWafLogs(req.Params)
	case "waf.whitelist":
		result, err = actions.AddWafWhitelist(req.Params)
	// --- Mail Actions ---
	case "mail.status":
		result, err = actions.GetMailStatus(req.Params)
	case "mail.install":
		result, err = actions.InstallMail(req.Params)
	case "mail.domains":
		result, err = actions.GetMailDomains(req.Params)
	case "mail.mailboxes":
		result, err = actions.GetMailboxes(req.Params)
	case "mail.mailbox_create":
		result, err = actions.CreateMailbox(req.Params)
	case "mail.queue":
		result, err = actions.GetMailQueue(req.Params)
	case "mail.logs":
		result, err = actions.GetMailLogs(req.Params)
	// --- Docker Actions ---
	case "docker.status":
		result, err = actions.GetDockerStatus(req.Params)
	case "docker.install":
		result, err = actions.InstallDocker(req.Params)
	case "docker.container.list":
		result, err = actions.ListDockerContainers(req.Params)
	case "docker.container.action":
		result, err = actions.DockerContainerAction(req.Params)
	case "docker.image.list":
		result, err = actions.ListDockerImages(req.Params)
	case "docker.image.pull":
		result, err = actions.PullDockerImage(req.Params)
	case "docker.network.list":
		result, err = actions.ListDockerNetworks(req.Params)
	case "docker.volume.list":
		result, err = actions.ListDockerVolumes(req.Params)
	// --- Log Actions ---
	case "log.overview":
		result, err = actions.GetLogOverview(req.Params)
	case "log.sources":
		result, err = actions.GetLogSources(req.Params)
	case "log.tail":
		result, err = actions.TailLogs(req.Params)
	case "log.search":
		result, err = actions.SearchLogs(req.Params)
	case "log.rotate":
		result, err = actions.RotateLogs(req.Params)
	case "log.export":
		result, err = actions.ExportLogs(req.Params)
	// --- Module Actions ---
	case "db.server.list":
		result, err = actions.ListDbServers(req.Params)
	case "db.server.add":
		result, err = actions.AddDbServer(req.Params)
	case "db.server.delete":
		result, err = actions.DeleteDbServer(req.Params)
	// case "db.list": moved to Database Module Actions section
	// case "db.create": moved to Database Module Actions section
	// case "db.delete": moved to Database Module Actions section
	case "php.version.list":
		result, err = actions.ListPhpVersions(req.Params)
	case "php.version.install":
		result, err = actions.InstallPhpVersion(req.Params)
	case "php.extension.list":
		result, err = actions.ListPhpExtensions(req.Params)
	case "php.extension.manage":
		result, err = actions.ManagePhpExtension(req.Params)
	// --- Backup Actions ---
	case "backup.list":
		result, err = actions.BackupList(req.Params)
	case "backup.create":
		result, err = actions.BackupCreate(req.Params)
	case "backup.delete":
		result, err = actions.BackupDelete(req.Params)
	// --- Migration Actions ---
	case "migration.list":
		result, err = actions.MigrationList(req.Params)
	case "migration.start":
		result, err = actions.MigrationStart(req.Params)
	case "migration.cancel":
		result, err = actions.MigrationCancel(req.Params)
	// --- Malware Actions ---
	case "malware.list":
		result, err = actions.MalwareList(req.Params)
	case "malware.scan":
		result, err = actions.MalwareScanStart(req.Params)
	// --- OneClick Actions ---
	case "oneclick.catalog":
		result, err = actions.OneClickCatalog(req.Params)
	case "oneclick.list":
		result, err = actions.OneClickList(req.Params)
	case "oneclick.install":
		result, err = actions.OneClickInstallApp(req.Params)
	// --- Task Log Actions ---
	case "tasklog.list":
		result, err = actions.TaskLogList(req.Params)
	// --- Node.js Actions ---
	case "node.status":
		result, err = actions.GetNodeStatus(req.Params)
	case "node.versions":
		result, err = actions.ListNodeVersions(req.Params)
	case "node.apps":
		result, err = actions.ListNodeApps(req.Params)
	case "node.app.create":
		result, err = actions.CreateNodeApp(req.Params)
	case "node.app.action":
		result, err = actions.NodeAppAction(req.Params)
	case "node.version.install":
		result, err = actions.InstallNodeVersion(req.Params)
	// --- Domain Actions ---
	case "domain.list":
		result, err = actions.ListDomains(req.Params)
	case "domain.create":
		result, err = actions.CreateDomain(req.Params)
	case "domain.health":
		result, err = actions.CheckDomainHealth(req.Params)
	case "domain.bind":
		result, err = actions.BindWebsite(req.Params)
	case "dns.zone.get":
		result, err = actions.GetDNSZone(req.Params)
	case "dns.zone.update":
		result, err = actions.UpdateDNSZone(req.Params)
	// --- Account Actions ---
	case "account.profile.get":
		result, err = actions.GetUserProfile(req.Params)
	case "account.profile.update":
		result, err = actions.UpdateUserProfile(req.Params)
	case "account.password.change":
		result, err = actions.ChangePassword(req.Params)
	case "account.2fa.toggle":
		result, err = actions.ToggleTwoFA(req.Params)
	case "account.sessions.list":
		result, err = actions.GetUserSessions(req.Params)
	case "account.sessions.revoke":
		result, err = actions.RevokeSession(req.Params)
	case "account.tokens.list":
		result, err = actions.GetAPITokens(req.Params)
	case "account.tokens.create":
		result, err = actions.CreateAPIToken(req.Params)
	case "account.tokens.revoke":
		result, err = actions.RevokeAPIToken(req.Params)
	case "audit.log":
		result, err = actions.GetAuditLog(req.Params)
	// --- Terminal Actions ---
	case "terminal.status":
		result, err = actions.GetTerminalStatus(req.Params)
	case "terminal.toggle":
		result, err = actions.ToggleTerminal(req.Params)
	case "terminal.session.create":
		result, err = actions.CreateTerminalSession(req.Params)
	case "terminal.sessions.list":
		result, err = actions.ListTerminalSessions(req.Params)
	case "terminal.session.terminate":
		result, err = actions.TerminateSession(req.Params)
	case "terminal.session.logs":
		result, err = actions.GetSessionLogs(req.Params)
	// --- App Store Actions ---
	case "appstore.catalog":
		result, err = actions.GetAppCatalog(req.Params)
	case "appstore.get":
		result, err = actions.GetAppDetails(req.Params)
	case "appstore.install":
		result, err = actions.InstallApp(req.Params)
	case "appstore.installed.list":
		result, err = actions.ListInstalledApps(req.Params)
	case "appstore.uninstall":
		result, err = actions.UninstallApp(req.Params)
	case "appstore.update":
		result, err = actions.UpdateApp(req.Params)
	// --- Settings Actions ---
	case "settings.get":
		result, err = actions.GetSettings(req.Params)
	case "settings.update":
		result, err = actions.UpdateSettings(req.Params)
	case "settings.history":
		result, err = actions.GetSettingsHistory(req.Params)
	case "settings.rollback":
		result, err = actions.RollbackSettings(req.Params)
	case "settings.service_action":
		result, err = actions.ServiceAction(req.Params)
	case "settings.updates.check":
		result, err = actions.CheckUpdates(req.Params)
	case "settings.updates.apply":
		result, err = actions.ApplyUpdate(req.Params)
	default:
		log.Printf("Unknown action: '%s'", req.Action)
		sendError(w, "Unknown action", http.StatusBadRequest)
		return
	}

	if err != nil {
		sendError(w, err.Error(), http.StatusInternalServerError)
		return
	}

	sendSuccess(w, result)
}

func sendError(w http.ResponseWriter, msg string, code int) {
	w.Header().Set("Content-Type", "application/json")
	w.WriteHeader(code)
	json.NewEncoder(w).Encode(ResponsePayload{
		Success: false,
		Message: msg,
	})
}

func sendSuccess(w http.ResponseWriter, data any) {
	w.Header().Set("Content-Type", "application/json")
	w.WriteHeader(http.StatusOK)
	json.NewEncoder(w).Encode(ResponsePayload{
		Success: true,
		Data:    data,
	})
}
