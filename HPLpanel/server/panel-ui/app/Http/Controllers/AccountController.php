<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $profile = $this->daemon->execute('account.profile.get', []);
            $sessions = $this->daemon->execute('account.sessions.list', []);
            $tokens = $this->daemon->execute('account.tokens.list', []);
            $auditLogs = $this->daemon->execute('audit.log', []);
            
            return view('account.index', compact('profile', 'sessions', 'tokens', 'auditLogs'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'email' => 'required|email',
        ]);

        try {
            $this->daemon->execute('account.profile.update', [
                'username' => $request->username,
                'email' => $request->email,
            ]);
            return back()->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        try {
            $this->daemon->execute('account.password.change', [
                'current_password' => $request->current_password,
                'new_password' => $request->new_password,
            ]);
            return back()->with('success', 'Password changed successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function toggleTwoFA(Request $request)
    {
        try {
            $enable = $request->has('enable');
            $result = $this->daemon->execute('account.2fa.toggle', ['enable' => $enable]);
            
            if ($enable) {
                return back()->with('success', '2FA Enabled. Backup Codes: ' . $result['backup_codes']);
            }
            return back()->with('success', '2FA Disabled.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function revokeSession(Request $request)
    {
        $request->validate(['id' => 'required']);
        try {
            $this->daemon->execute('account.sessions.revoke', ['id' => $request->id]);
            return back()->with('success', 'Session revoked.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function createToken(Request $request)
    {
        $request->validate(['name' => 'required', 'scopes' => 'required|array']);
        try {
            $token = $this->daemon->execute('account.tokens.create', [
                'name' => $request->name,
                'scopes' => $request->scopes,
            ]);
            return back()->with('success', 'Token created: ' . $token['token_raw']); // Should be shown in a modal ideally
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function revokeToken(Request $request)
    {
        $request->validate(['id' => 'required']);
        try {
            $this->daemon->execute('account.tokens.revoke', ['id' => $request->id]);
            return back()->with('success', 'Token revoked.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
