<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class WafController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        return view('waf.index');
    }

    public function status()
    {
        try {
            $status = $this->daemon->execute('waf.status', []);
            return response()->json($status);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateGlobal(Request $request)
    {
        try {
            $validated = $request->validate([
                'enabled' => 'required|boolean',
                'mode' => 'required|string',
                'rule_set' => 'nullable|string',
                'anomaly_threshold' => 'nullable|string',
            ]);

            $result = $this->daemon->execute('waf.global_settings', $validated);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function siteConfig(Request $request)
    {
        try {
            $validated = $request->validate([
                'domain' => 'required|string',
            ]);

            $result = $this->daemon->execute('waf.site_config', $validated);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateSite(Request $request)
    {
        try {
            $validated = $request->validate([
                'domain' => 'required|string',
                'enabled' => 'required|boolean',
                'mode' => 'required|string',
                'profile' => 'required|string',
                'exclusions' => 'nullable|array',
            ]);

            $result = $this->daemon->execute('waf.site_update', $validated);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function logs(Request $request)
    {
        try {
            $result = $this->daemon->execute('waf.logs', []);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function whitelist(Request $request)
    {
        try {
            $validated = $request->validate([
                'rule_id' => 'required|string',
                'duration' => 'required|string',
                'scope' => 'required|string',
                'site' => 'nullable|string',
            ]);

            $result = $this->daemon->execute('waf.whitelist', $validated);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
