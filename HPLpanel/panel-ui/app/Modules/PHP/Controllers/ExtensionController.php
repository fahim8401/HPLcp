<?php

namespace App\Modules\PHP\Controllers;

use App\Http\Controllers\Controller;
use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class ExtensionController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index(Request $request)
    {
        $version = $request->get('version', '8.1');
        
        try {
            $data = $this->daemon->execute('php.extension.list', ['version' => $version]);
            $installed = $data['installed'] ?? [];
            $available = $data['available'] ?? [];
        } catch (\Exception $e) {
            $installed = [];
            $available = [];
        }

        return view('php::extensions.index', compact('installed', 'available', 'version'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'version' => 'required',
            'extension' => 'required',
            'action' => 'required|in:install,uninstall',
        ]);

        try {
            $this->daemon->execute('php.extension.manage', $validated);
            return back()->with('success', 'Extension operation queued.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
