<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class LogController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $overview = $this->daemon->execute('log.overview', []);
            $sources = $this->daemon->execute('log.sources', []);
            return view('logs.index', compact('overview', 'sources'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function viewer(Request $request)
    {
        $source = $request->get('source');
        if (!$source) {
            return redirect()->route('logs.index');
        }

        try {
            $logs = $this->daemon->execute('log.tail', [
                'source' => $source,
                'lines' => 100,
                'tenant' => 'admin' // or Auth::user()->tenant_id
            ]);
            return view('logs.viewer', compact('source', 'logs'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function search(Request $request)
    {
        $request->validate([
            'source' => 'required|string',
            'query' => 'nullable|string'
        ]);

        try {
            $logs = $this->daemon->execute('log.search', [
                'source' => $request->source,
                'query' => $request->get('query', ''),
                'lines' => 50,
                'tenant' => 'admin'
            ]);
            return response()->json(['success' => true, 'data' => $logs]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function export(Request $request)
    {
        $request->validate(['source' => 'required|string']);
        try {
            $result = $this->daemon->execute('log.export', [
                'source' => $request->source,
                'tenant' => 'admin'
            ]);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
