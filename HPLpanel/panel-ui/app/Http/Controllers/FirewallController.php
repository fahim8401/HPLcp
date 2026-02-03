<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class FirewallController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $rules = $this->daemon->execute('firewall.list');
            return view('firewall.index', compact('rules'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'port' => 'required|integer|between:1,65535',
            'action' => 'required|in:allow,deny',
            'proto' => 'required|in:tcp,udp',
        ]);

        try {
            $this->daemon->execute('firewall.manage', $validated);
            return back()->with('success', 'Firewall rule updated');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
