<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class FtpController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $accounts = $this->daemon->execute('ftp.list', []);
            if (!$accounts) $accounts = [];

            // Fetch Config (Port)
            $config = $this->daemon->execute('ftp.config', []);
            $port = $config['port'] ?? 21;

            return view('ftp.index', compact('accounts', 'port'));
        } catch (\Exception $e) {
            return view('ftp.index', ['accounts' => [], 'port' => 21])->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|alpha_dash|min:3',
            'password' => 'required|min:5',
            'root_path' => 'required|string',
            'note' => 'nullable|string'
        ]);

        try {
            $this->daemon->execute('ftp.create', [
                'username' => $validated['username'],
                'password' => $validated['password'],
                'root_path' => $validated['root_path'],
                'note' => $validated['note'] ?? '',
                'status' => 'Running',
                'quota' => 'Unlimited'
            ]);
            return back()->with('success', 'FTP Account created successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $username)
    {
        try {
            $params = ['username' => $username];
            
            if ($request->filled('password')) {
                $params['password'] = $request->input('password');
            }
            if ($request->filled('root_path')) {
                $params['root_path'] = $request->input('root_path');
            }
            if ($request->filled('status')) {
                $params['status'] = $request->input('status');
            }
             if ($request->filled('note')) {
                $params['note'] = $request->input('note');
            }

            $this->daemon->execute('ftp.update', $params);
            return back()->with('success', 'FTP Account updated successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($username)
    {
        try {
            $this->daemon->execute('ftp.delete', ['username' => $username]);
            return back()->with('success', 'FTP Account deleted successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function updatePort(Request $request)
    {
        $request->validate([
            'port' => 'required|integer|min:1|max:65535'
        ]);

        try {
            $this->daemon->execute('ftp.set_port', ['port' => (int)$request->input('port')]);
            return back()->with('success', 'FTP Port updated successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
