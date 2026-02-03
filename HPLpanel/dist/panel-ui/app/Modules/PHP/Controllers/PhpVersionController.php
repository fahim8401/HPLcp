<?php

namespace App\Modules\PHP\Controllers;

use App\Http\Controllers\Controller;
use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class PhpVersionController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $versions = $this->daemon->execute('php.version.list');
        } catch (\Exception $e) {
            $versions = [];
        }
        return view('php::versions.index', compact('versions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'version' => 'required|in:7.4,8.0,8.1,8.2,8.3',
        ]);

        try {
            $this->daemon->execute('php.version.install', $validated);
            return back()->with('success', 'PHP Version installation started in background.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
