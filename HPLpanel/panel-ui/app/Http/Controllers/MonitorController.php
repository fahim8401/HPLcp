<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class MonitorController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        return view('monitor.index');
    }

    public function stats()
    {
        try {
            $stats = $this->daemon->execute('monitor.stats', []);
            $services = $this->daemon->execute('monitor.services', []);
            
            return response()->json([
                'stats' => $stats,
                'services' => $services
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
