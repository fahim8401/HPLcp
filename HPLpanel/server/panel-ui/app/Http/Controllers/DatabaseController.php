<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Services\PanelDaemon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DatabaseController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function store(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => 'required|alpha_dash|min:3',
            'password' => 'required|min:8',
        ]);

        $dbName = $tenant->username . '_' . $validated['name'];
        $dbUser = $tenant->username; // Simple model: 1 user per tenant, or prefix

        try {
            $this->daemon->execute('database.create', [
                'database' => $dbName,
                'user' => $dbUser,
                'password' => $validated['password']
            ]);

            // Save to DB (mock)
            // $tenant->databases()->create(...)

            return back()->with('success', 'Database created: ' . $dbName);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
