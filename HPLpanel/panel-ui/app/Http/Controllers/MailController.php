<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class MailController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        return view('mail.index');
    }

    public function status()
    {
        try {
            $status = $this->daemon->execute('mail.status', []);
            return response()->json($status);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function install(Request $request)
    {
        try {
            $validated = $request->validate([
                'hostname' => 'required|string',
                'features' => 'required|array',
                'enable_auth' => 'required|boolean',
            ]);

            $result = $this->daemon->execute('mail.install', $validated);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function domains()
    {
        try {
            $result = $this->daemon->execute('mail.domains', []);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function mailboxes(Request $request)
    {
        try {
            $result = $this->daemon->execute('mail.mailboxes', ['domain' => $request->query('domain')]);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function createMailbox(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string|min:8',
                'quota' => 'required|integer',
            ]);

            $result = $this->daemon->execute('mail.mailbox_create', $validated);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function queue()
    {
        try {
            $result = $this->daemon->execute('mail.queue', []);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function logs()
    {
        try {
            $result = $this->daemon->execute('mail.logs', []);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
