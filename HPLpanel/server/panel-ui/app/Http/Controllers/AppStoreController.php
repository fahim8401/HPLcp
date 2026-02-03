<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class AppStoreController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index(Request $request)
    {
        try {
            $apps = $this->daemon->execute('appstore.catalog', []);
            $installed = $this->daemon->execute('appstore.installed.list', ['tenant' => 'tenant_a']); // Hardcoded tenant context
            
            return view('apps.index', compact('apps', 'installed'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        try {
            $app = $this->daemon->execute('appstore.get', ['id' => $id]);
            // Fetch websites for the "Install" wizard
            $websites = $this->daemon->execute('website.list', ['tenant' => 'tenant_a']);
            
            return view('apps.show', compact('app', 'websites'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function install(Request $request)
    {
        $request->validate([
            'app_id' => 'required',
            'website' => 'required',
            'install_path' => 'required',
        ]);

        try {
            // Collect dynamic options (admin_user, etc)
            $options = $request->except(['_token', 'app_id', 'website', 'install_path', 'tenant']);
            
            $result = $this->daemon->execute('appstore.install', [
                'app_id' => $request->app_id,
                'tenant' => 'tenant_a',
                'website' => $request->website,
                'install_path' => $request->install_path,
                'options' => $options
            ]);
            
            // Pass the result (with credentials) to the session for display
            return redirect()->route('appstore.index')
                ->with('success', 'App installed successfully.')
                ->with('install_result', $result);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function uninstall(Request $request)
    {
        $request->validate(['id' => 'required']);

        try {
            $this->daemon->execute('appstore.uninstall', ['id' => $request->id]);
            return back()->with('success', 'App uninstalled successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        $request->validate(['id' => 'required']);

        try {
            $result = $this->daemon->execute('appstore.update', ['id' => $request->id]);
            if ($result['status'] === 'already_latest') {
                 return back()->with('info', 'App is already at the latest version.');
            }
            return back()->with('success', 'App updated to version ' . $result['new_version']);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
