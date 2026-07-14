<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'nullable',
        ]);

        $key = 'login.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Too many login attempts. Please wait a moment.']);
        }

        $user = \App\Models\User::where('email', $request->email)->first();

        if ($user && $user->isLocked()) {
            $minutes = (int) now()->diffInMinutes($user->locked_until) + 1;
            return back()->withErrors(['email' => "Account is temporarily locked. Try again in {$minutes} minute(s)."])->withInput();
        }

        // Passwordless login when admin has reset the password
        if ($user && $user->force_password_change) {
            Auth::login($user);
            $user->update(['failed_login_attempts' => 0, 'locked_until' => null]);
            RateLimiter::clear($key);
            $request->session()->regenerate();
            ActivityLog::record('login', 'User logged in — password change required');
            return redirect()->route('password.must-change');
        }

        if (!$request->filled('password')) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
        }

        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);

            if ($user) {
                $attempts = $user->failed_login_attempts + 1;
                if ($attempts >= 5) {
                    $user->update([
                        'failed_login_attempts' => $attempts,
                        'locked_until' => now()->addMinutes(30),
                    ]);
                    return back()->withErrors(['email' => 'Too many failed attempts. Account locked for 30 minutes.'])->withInput();
                }
                $user->update(['failed_login_attempts' => $attempts]);
                $remaining = 5 - $attempts;
                return back()->withErrors(['email' => "Invalid credentials. {$remaining} attempt(s) remaining before lock."])->withInput();
            }

            return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
        }

        if ($user) {
            $user->update(['failed_login_attempts' => 0, 'locked_until' => null]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        ActivityLog::record('login', 'User logged in');

        return redirect()->route('dashboard');
    }
}
