<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;

class CheckFirstRun
{
    public function handle(Request $request, Closure $next)
    {
        // If no users exist and we are not on the setup page, redirect to setup
        if (User::count() === 0 && !$request->is('setup*')) {
            return redirect()->route('setup.index');
        }
        
        // If users exist and we ARE on the setup page, redirect to login
        if (User::count() > 0 && $request->is('setup*')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
