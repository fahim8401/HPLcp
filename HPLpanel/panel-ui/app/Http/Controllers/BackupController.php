<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class BackupController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $backups = $this->daemon->execute('backup.list', []);
            if (!$backups) $backups = [];
            return view('backups.index', compact('backups'));
        } catch (\Exception $e) {
            return view('backups.index', ['backups' => []])->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:100',
            'path' => 'nullable|string'
        ]);

        $path = $validated['path'] ?? '/HPLpanel/storage/mock_fs/admin';
        $name = $validated['name'] ?? '';

        try {
            $this->daemon->execute('backup.create', [
                'path' => $path,
                'name' => $name
            ]);
            return back()->with('success', 'Backup created successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($backup)
    {
        try {
            $this->daemon->execute('backup.delete', ['name' => $backup]);
            return back()->with('success', 'Backup deleted successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
