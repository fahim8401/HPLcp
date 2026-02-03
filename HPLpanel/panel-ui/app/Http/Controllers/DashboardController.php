<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return view('admin.dashboard');
        }
        return view('customer.dashboard');
    }

    public function stats()
    {
        try {
            $systemStats = $this->daemon->execute('system.stats');
            $services = $this->daemon->execute('monitor.services');
        } catch (\Exception $e) {
            $systemStats = [
                'cpu_load' => [0, 0, 0],
                'ram_total' => 0,
                'ram_used' => 0,
                'disk_usage' => 0,
                'uptime' => 0,
                'os' => 'Unknown',
            ];
            $services = [];
        }

        $stats = [
            'tenants' => \App\Models\Tenant::count(),
            'cpu' => round($systemStats['cpu_percent'] ?? 0, 1),
            'ram' => [
                'total' => $systemStats['ram_total'],
                'used' => $systemStats['ram_used'],
                'percent' => $systemStats['ram_total'] > 0 ? round(($systemStats['ram_used'] / $systemStats['ram_total']) * 100, 1) : 0
            ],
            'disk' => $systemStats['disk_usage'],
            'uptime' => gmdate("H:i:s", $systemStats['uptime'] ?? 0),
            'os' => $systemStats['os'] ?? 'Linux',
            'public_ip' => $systemStats['public_ip'] ?? 'Unknown',
            'services' => $services,
        ];

        return response()->json($stats);
    }
}
