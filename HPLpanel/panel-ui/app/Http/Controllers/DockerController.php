<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class DockerController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $status = $this->daemon->execute('docker.status', []);
            $containers = $this->daemon->execute('docker.container.list', []);
            $images = $this->daemon->execute('docker.image.list', []);
            $networks = $this->daemon->execute('docker.network.list', []);
            $volumes = $this->daemon->execute('docker.volume.list', []);
            
            if (!$containers) $containers = [];
            if (!$images) $images = [];
            if (!$networks) $networks = [];
            if (!$volumes) $volumes = [];

            return view('docker.index', compact('status', 'containers', 'images', 'networks', 'volumes'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function action(Request $request)
    {
        $request->validate([
            'id' => 'required|string',
            'action' => 'required|in:start,stop,restart,remove'
        ]);

        try {
            $this->daemon->execute('docker.container.action', [
                'id' => $request->input('id'),
                'action' => $request->input('action')
            ]);
            return back()->with('success', 'Container action executed successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    
    public function install()
    {
        try {
            $this->daemon->execute('docker.install', []);
            return back()->with('success', 'Docker installation started');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    
    public function pullImage(Request $request)
    {
        $request->validate(['image' => 'required|string']);
        try {
            $this->daemon->execute('docker.image.pull', ['image' => $request->input('image')]);
            return back()->with('success', 'Image pull started');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
