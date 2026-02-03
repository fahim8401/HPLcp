<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $settings = $this->daemon->execute('settings.get', []);
            $history = $this->daemon->execute('settings.history', []);
            $updates = $this->daemon->execute('settings.updates.check', []);
            
            return view('settings.index', compact('settings', 'history', 'updates'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
        ]);

        try {
            // Filter inputs to exclude token/category/method
            $data = $request->except(['_token', 'category', '_method']);
            
            // Handle checkboxes that might not be sent if unchecked
            if ($request->category === 'features') {
                 $checkboxes = ['wp_toolkit', 'mail_server', 'waf', 'docker', 'node_js', 'terminal', 'app_store', 'file_manager'];
                 foreach ($checkboxes as $cb) {
                     $data[$cb] = $request->has($cb);
                 }
            }
            if ($request->category === 'nginx') {
                $data['http2'] = $request->has('http2');
                $data['gzip'] = $request->has('gzip');
            }
            if ($request->category === 'php') {
                $data['slow_log'] = $request->has('slow_log');
            }
            if ($request->category === 'mariadb') {
                $data['slow_query_log'] = $request->has('slow_query_log');
            }
            if ($request->category === 'security') {
                $data['fail2ban'] = $request->has('fail2ban');
            }
            if ($request->category === 'backup') {
                $data['encryption'] = $request->has('encryption');
            }
            if ($request->category === 'update') {
                $data['unattended_upgrades'] = $request->has('unattended_upgrades');
            }

            // Convert numeric values
            if (isset($data['session_timeout'])) $data['session_timeout'] = (int)$data['session_timeout'];
            if (isset($data['min_password_len'])) $data['min_password_len'] = (int)$data['min_password_len'];
            if (isset($data['rate_limit'])) $data['rate_limit'] = (int)$data['rate_limit'];
            if (isset($data['max_connections'])) $data['max_connections'] = (int)$data['max_connections'];
            if (isset($data['ssh_port'])) $data['ssh_port'] = (int)$data['ssh_port'];
            if (isset($data['retention_days'])) $data['retention_days'] = (int)$data['retention_days'];

            $this->daemon->execute('settings.update', [
                'category' => $request->category,
                'data' => $data,
            ]);

            return back()->with('success', 'Settings updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function rollback(Request $request)
    {
        $request->validate(['history_id' => 'required']);

        try {
            $this->daemon->execute('settings.rollback', ['history_id' => $request->history_id]);
            return back()->with('success', 'Settings rolled back successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function serviceAction(Request $request)
    {
        $request->validate([
            'service' => 'required',
            'action' => 'required',
        ]);

        try {
            $result = $this->daemon->execute('settings.service_action', [
                'service' => $request->service,
                'action' => $request->action,
            ]);
            
            $msg = 'Action completed.';
            if (isset($result['output'])) {
                $msg .= ' Output: ' . $result['output'];
            }
            
            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    
    public function applyUpdate(Request $request)
    {
        try {
             $result = $this->daemon->execute('settings.updates.apply', []);
             return back()->with('success', $result['message']);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
