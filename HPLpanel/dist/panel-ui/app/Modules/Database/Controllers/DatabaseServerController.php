<?php

namespace App\Modules\Database\Controllers;

use App\Http\Controllers\Controller;
use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class DatabaseServerController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $servers = $this->daemon->execute('db.server.list');
        } catch (\Exception $e) {
            $servers = []; // Mock or empty
        }
        return view('database::servers.index', compact('servers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:mysql,mariadb,postgresql',
            'host' => 'required',
            'port' => 'required|numeric',
            'username' => 'required',
            'password' => 'required',
            'name' => 'required', // Friendly name
        ]);

        try {
            $this->daemon->execute('db.server.add', $validated);
            return redirect()->route('database.servers.index')->with('success', 'Database server added successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $this->daemon->execute('db.server.delete', ['id' => $id]);
            return redirect()->route('database.servers.index')->with('success', 'Server deleted.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
