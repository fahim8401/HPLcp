<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class TaskLogController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $logs = $this->daemon->execute('tasklog.list', []);
            if (!$logs) $logs = [];
            return view('tasklogs.index', compact('logs'));
        } catch (\Exception $e) {
            return view('tasklogs.index', ['logs' => []])->withErrors(['error' => $e->getMessage()]);
        }
    }
}
