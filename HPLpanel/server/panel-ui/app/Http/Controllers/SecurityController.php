<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        return view('security.index');
    }

    public function status()
    {
        try {
            $status = $this->daemon->execute('security.status', []);
            return response()->json($status);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function manageFirewall(Request $request)
    {
        try {
            $validated = $request->validate([
                'action' => 'required|string',
                'port' => 'nullable|numeric',
                'proto' => 'nullable|string'
            ]);
            
            // If port is provided as numeric, cast to string for Go backend expectations if needed,
            // but Go struct has string for port in ManageFirewall params? 
            // Checking Go: ManageFirewall uses `p.Port` as string in my implementation above? 
            // Wait, looking at `security_actions.go`:
            // type struct { Port string ... }
            // So we need to ensure port is sent as string or JSON handles it.
            // Let's cast to string to be safe.
            if (isset($validated['port'])) {
                $validated['port'] = (string)$validated['port'];
            }

            $result = $this->daemon->execute('firewall.manage', $validated);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function manageSSH(Request $request)
    {
        try {
            $validated = $request->validate([
                'setting' => 'required|string',
                'value' => 'required|string',
            ]);

            $result = $this->daemon->execute('ssh.manage', $validated);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
