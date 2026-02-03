<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class WpToolkitController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $sites = $this->daemon->execute('wptoolkit.list', []);
            if (!$sites) $sites = [];

            return view('wptoolkit.index', compact('sites'));
        } catch (\Exception $e) {
            return view('wptoolkit.index', ['sites' => []])->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'path' => 'required|string',
            'php_ver' => 'nullable|string'
        ]);

        try {
            $this->daemon->execute('wptoolkit.create', [
                'name' => $validated['name'],
                'path' => $validated['path'],
                'php_ver' => $validated['php_ver'] ?? '8.2',
                'status' => 'Running',
                'ssl' => 'Disabled',
                'requests' => 0,
                'backup' => 'None'
            ]);
            return back()->with('success', 'WP Site added successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($name)
    {
        try {
            $this->daemon->execute('wptoolkit.delete', ['name' => $name]);
            return back()->with('success', 'WP Site deleted successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
