<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\ExtensionController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\FirewallController;
use App\Http\Controllers\FileManagerController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\GlobalDatabaseController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\FtpController;
use App\Http\Controllers\WpToolkitController;
use App\Http\Controllers\DockerController;
use App\Http\Controllers\MonitorController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\WafController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\NodeController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\TerminalController;

use App\Http\Controllers\AppStoreController;

use App\Http\Controllers\BackupController;
use App\Http\Controllers\MigrationController;
use App\Http\Controllers\ApiManagerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\MalwareScannerController;
use App\Http\Controllers\OneClickInstallController;
use App\Http\Controllers\PhpSettingsController;
use App\Http\Controllers\TaskLogController;

// Public Routes (Setup & Login)
Route::get('/setup', [SetupController::class, 'index'])->name('setup.index');
Route::post('/setup', [SetupController::class, 'store'])->name('setup.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');
    Route::resource('tenants', TenantController::class);
    
    // Logs
    Route::get('logs', [LogController::class, 'index'])->name('logs.index');
    Route::get('logs/viewer', [LogController::class, 'viewer'])->name('logs.viewer');
    Route::get('logs/search', [LogController::class, 'search'])->name('logs.search');
    Route::get('logs/export', [LogController::class, 'export'])->name('logs.export');
    Route::get('tenants/{tenant}/logs/{type}', [LogController::class, 'show'])->name('tenants.logs');
    
    // App Store
    Route::get('apps', [AppStoreController::class, 'index'])->name('appstore.index');
    Route::get('apps/{id}', [AppStoreController::class, 'show'])->name('appstore.show');
    Route::post('apps/install', [AppStoreController::class, 'install'])->name('appstore.install');
    Route::post('apps/uninstall', [AppStoreController::class, 'uninstall'])->name('appstore.uninstall');
    Route::post('apps/update', [AppStoreController::class, 'update'])->name('appstore.update');

    // Extensions (Legacy / Low-level PHP extensions)
    Route::get('extensions', [ExtensionController::class, 'index'])->name('extensions.index');
    Route::post('extensions', [ExtensionController::class, 'store'])->name('extensions.store');
    
    // Cron Jobs
    Route::get('cron', [CronController::class, 'index'])->name('cron.index');
    Route::post('cron', [CronController::class, 'store'])->name('cron.store');
    Route::post('cron/toggle', [CronController::class, 'toggle'])->name('cron.toggle');
    Route::post('cron/run', [CronController::class, 'run'])->name('cron.run');
    Route::post('cron/delete', [CronController::class, 'destroy'])->name('cron.destroy');
    Route::get('cron/history', [CronController::class, 'history'])->name('cron.history');
    
    // Firewall (Security)
    Route::get('security', [SecurityController::class, 'index'])->name('security.index');
    Route::get('security/api/status', [SecurityController::class, 'status'])->name('security.api.status');
    Route::post('security/firewall', [SecurityController::class, 'manageFirewall'])->name('security.firewall.manage');
    Route::post('security/ssh', [SecurityController::class, 'manageSSH'])->name('security.ssh.manage');

    Route::get('firewall', [FirewallController::class, 'index'])->name('firewall.index'); // Keeping for backward compatibility or merge
    Route::post('firewall', [FirewallController::class, 'store'])->name('firewall.store');
    
    // New Modules (BoostonCP)
    Route::resource('backups', BackupController::class);
    Route::resource('migration', MigrationController::class);
    Route::resource('api', ApiManagerController::class);
    Route::resource('users', UserController::class);
    Route::resource('packages', PackageController::class);
    Route::resource('malware', MalwareScannerController::class);
    Route::resource('oneclick', OneClickInstallController::class);
    Route::resource('php', PhpSettingsController::class);
    Route::resource('tasklogs', TaskLogController::class);

    // File Manager (System/Global)
    Route::prefix('admin/files')->name('admin.files.')->group(function () {
        Route::get('/', [FileManagerController::class, 'globalIndex'])->name('index');
        Route::post('mkdir', [FileManagerController::class, 'systemMkdir'])->name('mkdir');
        Route::post('rename', [FileManagerController::class, 'systemRename'])->name('rename');
        Route::post('delete', [FileManagerController::class, 'systemDelete'])->name('delete');
        Route::post('chmod', [FileManagerController::class, 'systemChmod'])->name('chmod');
        Route::get('download', [FileManagerController::class, 'systemDownload'])->name('download');
        Route::post('upload', [FileManagerController::class, 'systemUpload'])->name('upload');
        Route::get('edit', [FileManagerController::class, 'systemEdit'])->name('edit');
        Route::post('save', [FileManagerController::class, 'systemUpdate'])->name('update');
    });

    // File Manager (Tenant)
    Route::get('files', [FileManagerController::class, 'globalIndex'])->name('filemanager.index'); // Alias for global
    Route::get('tenants/{tenant}/files', [FileManagerController::class, 'index'])->name('files.index');
    Route::get('tenants/{tenant}/files/edit', [FileManagerController::class, 'edit'])->name('files.edit');
    Route::post('tenants/{tenant}/files/save', [FileManagerController::class, 'update'])->name('files.update');
    Route::post('tenants/{tenant}/files/mkdir', [FileManagerController::class, 'createDirectory'])->name('files.mkdir');
    Route::post('tenants/{tenant}/files/rename', [FileManagerController::class, 'rename'])->name('files.rename');
    Route::post('tenants/{tenant}/files/delete', [FileManagerController::class, 'delete'])->name('files.delete');
    Route::post('tenants/{tenant}/files/chmod', [FileManagerController::class, 'chmod'])->name('files.chmod');
    Route::get('tenants/{tenant}/files/download', [FileManagerController::class, 'download'])->name('files.download');
    Route::post('tenants/{tenant}/files/upload', [FileManagerController::class, 'upload'])->name('files.upload');
    
    // Databases
    Route::get('databases', [GlobalDatabaseController::class, 'index'])->name('databases.global');
    Route::post('databases', [GlobalDatabaseController::class, 'store'])->name('databases.store');
    Route::delete('databases', [GlobalDatabaseController::class, 'destroy'])->name('databases.destroy');
    Route::post('databases/backup', [GlobalDatabaseController::class, 'createBackup'])->name('databases.backup.create');
    Route::post('databases/restore', [GlobalDatabaseController::class, 'restoreBackup'])->name('databases.restore');

    // Server (replaces Monitor)
    Route::get('server', [App\Http\Controllers\ServerController::class, 'index'])->name('server.index');
    Route::post('server/service', [App\Http\Controllers\ServerController::class, 'manageService'])->name('server.service');
    Route::post('server/nginx/test', [App\Http\Controllers\ServerController::class, 'testNginx'])->name('server.nginx.test');
    Route::post('server/updates', [App\Http\Controllers\ServerController::class, 'applyUpdates'])->name('server.updates.apply');
    Route::post('server/rollback', [App\Http\Controllers\ServerController::class, 'rollbackConfig'])->name('server.config.rollback');

    // Monitor (Keeping as alias or sub-view if needed, but sidebar points to Server now)
    // Route::get('monitor', [MonitorController::class, 'index'])->name('monitor.index');
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');

    // New Routes from Sidebar
    // Website Management
    Route::get('websites', [WebsiteController::class, 'index'])->name('website.index');
    Route::get('websites/create', [WebsiteController::class, 'create'])->name('website.create');
    Route::post('websites', [WebsiteController::class, 'store'])->name('website.store');
    Route::get('websites/{id}', [WebsiteController::class, 'show'])->name('website.show');
    Route::delete('websites/{id}', [WebsiteController::class, 'destroy'])->name('website.destroy');
    Route::post('websites/validate-domain', [WebsiteController::class, 'validateDomain'])->name('website.validate_domain');
    
    // Website -> WordPress Actions
    Route::get('websites/{id}/wordpress/detect', [WebsiteController::class, 'detectWordPress'])->name('website.wordpress.detect');
    Route::post('websites/{id}/wordpress/install', [WebsiteController::class, 'installWordPress'])->name('website.wordpress.install');

    Route::get('wptoolkit', [WpToolkitController::class, 'index'])->name('wptoolkit.index');
    Route::post('wptoolkit', [WpToolkitController::class, 'store'])->name('wptoolkit.store');
    Route::delete('wptoolkit/{name}', [WpToolkitController::class, 'destroy'])->name('wptoolkit.destroy');
    
    // FTP
    Route::get('ftp', [FtpController::class, 'index'])->name('ftp.index');
    Route::post('ftp/port', [FtpController::class, 'updatePort'])->name('ftp.port');
    Route::post('ftp', [FtpController::class, 'store'])->name('ftp.store');
    Route::put('ftp/{username}', [FtpController::class, 'update'])->name('ftp.update');
    Route::delete('ftp/{username}', [FtpController::class, 'destroy'])->name('ftp.destroy');

    // Docker
    Route::get('docker', [DockerController::class, 'index'])->name('docker.index');
    Route::post('docker/install', [DockerController::class, 'install'])->name('docker.install');
    Route::post('docker/action', [DockerController::class, 'action'])->name('docker.action');
    Route::post('docker/pull', [DockerController::class, 'pullImage'])->name('docker.pull');
   // Monitor
    Route::get('monitor', [MonitorController::class, 'index'])->name('monitor.index');
    Route::get('monitor/api/stats', [MonitorController::class, 'stats'])->name('monitor.api.stats');
    
    // WAF
    Route::get('waf', [WafController::class, 'index'])->name('waf.index');
    Route::get('waf/api/status', [WafController::class, 'status'])->name('waf.api.status');
    Route::post('waf/api/global', [WafController::class, 'updateGlobal'])->name('waf.api.global');
    Route::get('waf/api/site', [WafController::class, 'siteConfig'])->name('waf.api.site');
    Route::post('waf/api/site', [WafController::class, 'updateSite'])->name('waf.api.site.update');
    Route::get('waf/api/logs', [WafController::class, 'logs'])->name('waf.api.logs');
    Route::post('waf/api/whitelist', [WafController::class, 'whitelist'])->name('waf.api.whitelist');

    // Mail Server
    Route::get('mail', [MailController::class, 'index'])->name('mail.index');
    Route::get('mail/api/status', [MailController::class, 'status'])->name('mail.api.status');
    Route::post('mail/api/install', [MailController::class, 'install'])->name('mail.api.install');
    Route::get('mail/api/domains', [MailController::class, 'domains'])->name('mail.api.domains');
    Route::get('mail/api/mailboxes', [MailController::class, 'mailboxes'])->name('mail.api.mailboxes');
    Route::post('mail/api/mailbox', [MailController::class, 'createMailbox'])->name('mail.api.mailbox.create');
    Route::get('mail/api/queue', [MailController::class, 'queue'])->name('mail.api.queue');
    Route::get('mail/api/logs', [MailController::class, 'logs'])->name('mail.api.logs');

    // Node.js
    Route::get('node', [NodeController::class, 'index'])->name('node.index');
    Route::get('node/create', [NodeController::class, 'create'])->name('node.create');
    Route::post('node', [NodeController::class, 'store'])->name('node.store');
    Route::post('node/{id}/action', [NodeController::class, 'action'])->name('node.action');
    Route::post('node/install', [NodeController::class, 'installVersion'])->name('node.install_version');
    // Domains
    Route::get('domains', [DomainController::class, 'index'])->name('domains.index');
    Route::get('domains/create', [DomainController::class, 'create'])->name('domains.create');
    Route::post('domains', [DomainController::class, 'store'])->name('domains.store');
    Route::get('domains/{id}', [DomainController::class, 'show'])->name('domains.show');
    Route::post('domains/{id}/zone', [DomainController::class, 'updateZone'])->name('domains.zone.update');
    Route::post('domains/{id}/bind', [DomainController::class, 'bindWebsite'])->name('domains.bind');
    // Account
    Route::get('account', [AccountController::class, 'index'])->name('account.index');
    Route::post('account/profile', [AccountController::class, 'updateProfile'])->name('account.update_profile');
    Route::post('account/password', [AccountController::class, 'changePassword'])->name('account.change_password');
    Route::post('account/2fa', [AccountController::class, 'toggleTwoFA'])->name('account.toggle_2fa');
    Route::post('account/sessions/revoke', [AccountController::class, 'revokeSession'])->name('account.revoke_session');
    Route::post('account/tokens/create', [AccountController::class, 'createToken'])->name('account.create_token');
    Route::post('account/tokens/revoke', [AccountController::class, 'revokeToken'])->name('account.revoke_token');

    // Terminal
    Route::get('terminal', [TerminalController::class, 'index'])->name('terminal.index');
    Route::post('terminal/toggle', [TerminalController::class, 'toggle'])->name('terminal.toggle');
    Route::post('terminal/create', [TerminalController::class, 'createSession'])->name('terminal.create');
    Route::get('terminal/session/{id}', [TerminalController::class, 'showSession'])->name('terminal.session');
    Route::post('terminal/terminate', [TerminalController::class, 'terminateSession'])->name('terminal.terminate');
    Route::get('terminal/logs/{id}', [TerminalController::class, 'logs'])->name('terminal.logs');
});
