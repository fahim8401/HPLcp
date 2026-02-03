<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class CronController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            // Hardcoded tenant for now, in real app would be from auth/context
            $tenant = 'tenant_a'; 

            $status = $this->daemon->execute('cron.status', []);
            $jobs = $this->daemon->execute('cron.list', ['tenant' => $tenant]);
            
            return view('cron.index', compact('status', 'jobs'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:url,php,command',
            'schedule' => 'required|string',
            'command' => 'required|string',
        ]);

        try {
            $this->daemon->execute('cron.create', [
                'name' => $request->name,
                'tenant' => 'tenant_a', // Context
                'type' => $request->type,
                'schedule' => $request->schedule,
                'command' => $request->command,
            ]);

            return back()->with('success', 'Cron job created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'enable' => 'required|boolean',
        ]);

        try {
            $this->daemon->execute('cron.toggle', [
                'id' => $request->id,
                'enable' => $request->enable,
            ]);

            return back()->with('success', 'Cron job status updated.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function run(Request $request)
    {
        $request->validate(['id' => 'required']);

        try {
            $result = $this->daemon->execute('cron.run', ['id' => $request->id]);
            return back()->with('success', 'Job started. Output: ' . ($result['output'] ?? 'No output'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Request $request)
    {
        $request->validate(['id' => 'required']);

        try {
            $this->daemon->execute('cron.delete', ['id' => $request->id]);
            return back()->with('success', 'Cron job deleted.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function history(Request $request)
    {
        $request->validate(['id' => 'required']);

        try {
            $history = $this->daemon->execute('cron.history', ['id' => $request->id]);
            return response()->json($history);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
