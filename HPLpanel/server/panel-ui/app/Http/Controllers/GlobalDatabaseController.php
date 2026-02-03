<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class GlobalDatabaseController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $stats = $this->daemon->execute('db.stats', []);
            $databases = $this->daemon->execute('db.list', ['tenant' => 'all']);
            $slowLog = $this->daemon->execute('db.slowlog', []);
            
            if (!$databases) $databases = [];
            if (!$slowLog) $slowLog = [];

            return view('databases.index', compact('stats', 'databases', 'slowLog'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|alpha_dash',
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        try {
            $result = $this->daemon->execute('db.create', [
                'name' => $validated['name'],
                'username' => $validated['username'],
                'password' => $validated['password'],
                'server_id' => '1'
            ]);
            
            // If connection string returned, flash it
            $msg = 'Database created successfully.';
            if (isset($result['connection'])) {
                $msg .= " Connection: " . $result['connection'];
            }
            
            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Request $request)
    {
        $name = $request->input('name');
        try {
            $this->daemon->execute('db.delete', ['name' => $name]);
            return back()->with('success', 'Database deleted successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    
    public function createBackup(Request $request)
    {
        $validated = $request->validate(['database' => 'required']);
        try {
            $this->daemon->execute('db.backup', [
                'database' => $validated['database'],
                'tenant' => 'admin', // or from context
                'type' => 'demand'
            ]);
            return back()->with('success', 'Backup started');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restoreBackup(Request $request)
    {
        $validated = $request->validate(['database' => 'required', 'file' => 'required']);
        try {
            $this->daemon->execute('db.restore', [
                'database' => $validated['database'],
                'file' => $validated['file']
            ]);
            return back()->with('success', 'Restore initiated');
        } catch (\Exception $e) {
             return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
