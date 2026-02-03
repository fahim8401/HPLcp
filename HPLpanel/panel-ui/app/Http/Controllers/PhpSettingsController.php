<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class PhpSettingsController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $versions = $this->daemon->execute('php.version.list', []);
            $extensions = $this->daemon->execute('php.extension.list', []);
            if (!$versions) $versions = [];
            if (!$extensions) $extensions = [];
            return view('php.index', compact('versions', 'extensions'));
        } catch (\Exception $e) {
            return view('php.index', ['versions' => [], 'extensions' => []])->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:version,extension',
            'version' => 'required|string',
            'extension' => 'nullable|string',
            'action' => 'nullable|in:install,uninstall'
        ]);

        try {
            if ($validated['type'] === 'version') {
                $this->daemon->execute('php.version.install', ['version' => $validated['version']]);
                return back()->with('success', 'PHP version install started');
            }

            $this->daemon->execute('php.extension.manage', [
                'version' => $validated['version'],
                'extension' => $validated['extension'] ?? '',
                'action' => $validated['action'] ?? 'install'
            ]);

            return back()->with('success', 'PHP extension updated');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
