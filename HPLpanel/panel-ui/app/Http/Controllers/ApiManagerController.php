<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiManagerController extends Controller
{
    public function index()
    {
        $tokens = auth()->user()->tokens()->orderBy('created_at', 'desc')->get();
        return view('api.index', compact('tokens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'abilities' => 'nullable|string'
        ]);

        $abilities = [];
        if (!empty($validated['abilities'])) {
            $abilities = array_values(array_filter(array_map('trim', explode(',', $validated['abilities']))));
        }

        $token = $request->user()->createToken($validated['name'], $abilities)->plainTextToken;

        return back()->with('success', 'API token created')->with('token', $token);
    }

    public function destroy($token)
    {
        $requestUser = auth()->user();
        $requestUser->tokens()->where('id', $token)->delete();
        return back()->with('success', 'API token revoked');
    }
}
