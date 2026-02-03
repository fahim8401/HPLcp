<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,operator,support,readonly'
        ]);

        User::create($validated);

        return back()->with('success', 'User created');
    }

    public function update(Request $request, $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:admin,operator,support,readonly'
        ]);

        $target = User::findOrFail($user);
        $target->update(['role' => $validated['role']]);

        return back()->with('success', 'User updated');
    }

    public function destroy($user)
    {
        $target = User::findOrFail($user);
        if ($target->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot delete your own account']);
        }

        $target->delete();
        return back()->with('success', 'User deleted');
    }
}
