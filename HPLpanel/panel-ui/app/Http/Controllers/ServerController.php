<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class ServerController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $info = $this->daemon->execute('server.info', []);
            $services = $this->daemon->execute('server.services', []);
            $stats = $this->daemon->execute('monitor.stats', []); // Reuse monitor stats
            $updates = $this->daemon->execute('server.updates', []);

            return view('server.index', compact('info', 'services', 'stats', 'updates'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function manageService(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'action' => 'required|in:start,stop,restart,reload'
        ]);

        try {
            $this->daemon->execute('server.service.action', [
                'name' => $request->name,
                'action' => $request->action
            ]);
            return back()->with('success', "Service {$request->name} {$request->action} initiated.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function testNginx()
    {
        try {
            $result = $this->daemon->execute('server.nginx.test', []);
            return back()->with('success', "Nginx Test: " . ($result['output'] ?? 'OK'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function applyUpdates(Request $request)
    {
        try {
            // In real app, receive list of packages
            $this->daemon->execute('server.updates.apply', ['packages' => ['all']]);
            return back()->with('success', 'Updates started in background.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function rollbackConfig()
    {
        try {
            $result = $this->daemon->execute('server.config.rollback', []);
            return back()->with('success', "Rolled back to " . ($result['version'] ?? 'unknown'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
