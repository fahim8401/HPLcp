<?php

namespace App\Modules\Database\Controllers;

use App\Http\Controllers\Controller;
use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class DatabaseController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $databases = $this->daemon->execute('db.list');
        } catch (\Exception $e) {
            $databases = [];
        }
        return view('database::databases.index', compact('databases'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'server_id' => 'required',
            'name' => 'required|alpha_dash',
            'username' => 'required|alpha_dash',
            'password' => 'required|min:8',
        ]);

        try {
            $this->daemon->execute('db.create', $validated);
            return back()->with('success', 'Database created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $this->daemon->execute('db.delete', ['id' => $id]);
            return back()->with('success', 'Database deleted.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
