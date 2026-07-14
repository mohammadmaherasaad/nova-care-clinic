<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email:rfc,dns', 'unique:users', 'regex:/^[a-zA-Z0-9._%+\-]{3,}@/'],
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
            'phone' => ['nullable', 'regex:/^07[789][0-9]{7}$/'],
            'gender' => 'required|in:male,female',
            'date_of_birth' => [
                'required', 'date',
                'before_or_equal:' . now()->subYears(18)->format('Y-m-d'),
            ],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'patient',
            'phone' => $request->phone,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
        ]);

        PatientProfile::create(['user_id' => $user->id]);

        return redirect()->route('login')->with('success', 'Account created successfully! Please sign in.');
    }
}
