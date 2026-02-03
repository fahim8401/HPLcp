<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class ExtensionController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        // In a real app, fetch installed extensions via daemon
        $installed = ['curl', 'xml', 'mbstring']; 
        $available = ['gd', 'imagick', 'intl', 'bcmath', 'zip', 'mysql'];
        
        return view('extensions.index', compact('installed', 'available'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'extension' => 'required|alpha_dash',
        ]);

        try {
            $this->daemon->execute('php.install_ext', [
                'extension' => $validated['extension']
            ]);
            
            return back()->with('success', 'Extension installed successfully: ' . $validated['extension']);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
