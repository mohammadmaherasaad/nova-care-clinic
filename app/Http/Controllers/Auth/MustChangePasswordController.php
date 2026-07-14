<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MustChangePasswordController extends Controller
{
    public function show()
    {
        if (!auth()->user()->force_password_change) {
            return redirect()->route('dashboard');
        }
        return view('auth.must-change-password');
    }

    public function update(Request $request)
    {
        $request->validate([
            'password' => ['required', 'min:8', 'confirmed', function ($attr, $value, $fail) {
                $met = 0;
                if (preg_match('/[A-Z]/', $value)) $met++;
                if (preg_match('/[a-z]/', $value)) $met++;
                if (preg_match('/[0-9]/', $value)) $met++;
                if (preg_match('/[~!@#$%^&*()\-_=+\[\]{};:\'",.<>?\/\\\\|]/', $value)) $met++;
                if ($met < 2) {
                    $fail('Password must meet at least 2 of: uppercase, lowercase, number, special character.');
                }
            }],
        ], [
            'password.min'       => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        auth()->user()->update([
            'password'              => Hash::make($request->password),
            'force_password_change' => false,
        ]);

        return redirect()->route('dashboard')->with('success', 'Password set successfully. Welcome!');
    }
}
