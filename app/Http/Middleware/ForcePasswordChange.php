<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForcePasswordChange
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->force_password_change) {
            if (!$request->routeIs('password.must-change', 'password.must-change.update', 'logout')) {
                return redirect()->route('password.must-change');
            }
        }

        return $next($request);
    }
}
