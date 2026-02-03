<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class MigrationController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $migrations = $this->daemon->execute('migration.list', []);
            if (!$migrations) $migrations = [];
            return view('migration.index', compact('migrations'));
        } catch (\Exception $e) {
            return view('migration.index', ['migrations' => []])->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'source' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500'
        ]);

        try {
            $this->daemon->execute('migration.start', [
                'source' => $validated['source'],
                'destination' => $validated['destination'],
                'notes' => $validated['notes'] ?? ''
            ]);
            return back()->with('success', 'Migration task queued');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($migration)
    {
        try {
            $this->daemon->execute('migration.cancel', ['id' => $migration]);
            return back()->with('success', 'Migration cancelled');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
