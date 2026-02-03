<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\AuditLog;
use App\Services\PanelDaemon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        $query = Tenant::latest();
        
        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }
        
        $tenants = $query->paginate(20);
        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('tenants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'alpha_dash', 'min:3', 'max:16', 'unique:tenants'],
            'domain' => ['required', 'regex:/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z0-9][a-z0-9-]{0,61}[a-z0-9]$/', 'unique:tenants'],
            'package' => ['required', 'in:basic,pro,business'],
            'type' => ['required', 'in:php,python,node'],
        ]);

        try {
            DB::beginTransaction();

            // 1. Create DB Record
            $tenant = Tenant::create([
                'user_id' => Auth::id() ?? 1, // Default to admin for now
                'username' => $validated['username'],
                'domain' => $validated['domain'],
                'package' => $validated['package'],
                'config' => ['type' => $validated['type']],
                'status' => 'creating',
            ]);

            // 2. Log Action
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'tenant.create',
                'ip_address' => $request->ip(),
                'payload' => $validated,
            ]);

            // 3. Call Daemon
            // Logic split based on type
            if ($validated['type'] === 'php') {
                $this->daemon->execute('tenant.create', [
                    'username' => $tenant->username,
                    'domain' => $tenant->domain,
                    'package' => $tenant->package,
                ]);
            } else {
                // For Node/Python, we use the new 'app.create' action
                $this->daemon->execute('app.create', [
                    'user' => $tenant->username,
                    'domain' => $tenant->domain,
                    'type' => $validated['type'],
                    'command' => $validated['type'] == 'node' ? 'npm start' : 'gunicorn app:app',
                    'port' => rand(8000, 9000), // Simple port allocation strategy
                ]);
            }

            $tenant->update(['status' => 'active']);

            DB::commit();

            return redirect()->route('tenants.index')
                ->with('success', 'Tenant created successfully: ' . $tenant->domain);

        } catch (\Exception $e) {
            DB::rollBack();
            // In a robust system, we might want to fire a 'CleanupTenant' job to the daemon 
            // just in case the daemon partially succeeded but crashed before reporting back.
            // For now, we rely on the daemon's atomic operations.
            return back()->withErrors(['error' => 'Creation failed: ' . $e->getMessage()])->withInput();
        }
    }
}
