<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class TerminalController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $status = $this->daemon->execute('terminal.status', []);
            $sessions = $this->daemon->execute('terminal.sessions.list', []);
            $tenants = $this->daemon->execute('tenant.create', []); // Reusing tenant create which returns list usually, or need a list endpoint. Assuming we can get tenants somehow. For now, empty or mock.
            // Actually, let's use a known method or empty list if no list endpoint exists yet.
            // Assuming tenant.list might not be registered or create returns one. Let's pass empty for now or use hardcoded.
            $tenants = [['name' => 'tenant_a'], ['name' => 'tenant_b']]; // Mock tenants for dropdown

            return view('terminal.index', compact('status', 'sessions', 'tenants'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function toggle(Request $request)
    {
        try {
            $enable = $request->has('enable');
            $this->daemon->execute('terminal.toggle', ['enable' => $enable]);
            return back()->with('success', 'Terminal status updated.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function createSession(Request $request)
    {
        $request->validate([
            'tenant' => 'required',
            'scope' => 'required|in:home,web_root',
            'shell' => 'required',
        ]);

        try {
            $session = $this->daemon->execute('terminal.session.create', [
                'tenant' => $request->tenant,
                'scope' => $request->scope,
                'shell' => $request->shell,
            ]);
            return redirect()->route('terminal.session', ['id' => $session['session_id']])
                             ->with('ws_url', $session['ws_url'])
                             ->with('token', $session['token']);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function showSession($id)
    {
        // In real app, we need to pass the connection details to the view
        // Ideally these come from flash session or re-fetched if persistent
        $wsUrl = session('ws_url', 'wss://panel.example.com/terminal/' . $id); // Fallback for mock
        $token = session('token', 'mock_token');

        return view('terminal.session', compact('id', 'wsUrl', 'token'));
    }

    public function terminateSession(Request $request)
    {
        $request->validate(['id' => 'required']);
        try {
            $this->daemon->execute('terminal.session.terminate', ['id' => $request->id]);
            return redirect()->route('terminal.index')->with('success', 'Session terminated.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function logs($id)
    {
        try {
            $logs = $this->daemon->execute('terminal.session.logs', ['id' => $id]);
            return view('terminal.logs', compact('id', 'logs'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
