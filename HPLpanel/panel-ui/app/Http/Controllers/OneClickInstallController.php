<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class OneClickInstallController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $apps = $this->daemon->execute('oneclick.catalog', []);
            $installs = $this->daemon->execute('oneclick.list', []);
            if (!$apps) $apps = [];
            if (!$installs) $installs = [];
            return view('oneclick.index', compact('apps', 'installs'));
        } catch (\Exception $e) {
            return view('oneclick.index', ['apps' => [], 'installs' => []])->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'app' => 'required|string',
            'path' => 'nullable|string'
        ]);

        try {
            $this->daemon->execute('oneclick.install', [
                'app' => $validated['app'],
                'path' => $validated['path'] ?? '/HPLpanel/storage/mock_fs/admin/public_html'
            ]);
            return back()->with('success', 'Installation started');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
