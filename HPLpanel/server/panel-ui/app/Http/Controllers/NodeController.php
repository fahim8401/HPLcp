<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class NodeController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $status = $this->daemon->execute('node.status', []);
            $apps = $this->daemon->execute('node.apps', []);
            $versions = $this->daemon->execute('node.versions', []);
            return view('node.index', compact('status', 'apps', 'versions'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create()
    {
        try {
            $versions = $this->daemon->execute('node.versions', []);
            return view('node.create', compact('versions'));
        } catch (\Exception $e) {
             return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'version' => 'required|string',
            'script' => 'required|string',
            'port' => 'required|integer|min:1024',
        ]);

        try {
            $this->daemon->execute('node.app.create', [
                'name' => $request->name,
                'version' => $request->version,
                'script' => $request->script,
                'port' => (int)$request->port,
            ]);
            return redirect()->route('node.index')->with('success', 'Node.js app created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function action(Request $request, $id)
    {
        $request->validate(['action' => 'required|string|in:start,stop,restart,delete']);
        
        try {
            $this->daemon->execute('node.app.action', [
                'id' => $id,
                'action' => $request->action,
            ]);
            return back()->with('success', "Action '{$request->action}' executed successfully.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function installVersion(Request $request)
    {
        $request->validate(['version' => 'required|string']);

        try {
            $this->daemon->execute('node.version.install', [
                'version' => $request->version,
            ]);
            return back()->with('success', "Node.js version installation started.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
