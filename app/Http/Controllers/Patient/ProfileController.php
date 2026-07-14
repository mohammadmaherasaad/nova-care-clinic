<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user()->load('patientProfile');
        return view('patient.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'                    => 'required|string|max:255',
            'phone'                   => ['nullable', 'regex:/^07[789][0-9]{7}$/'],
            'address'                 => 'nullable|string|max:500',
            'blood_type'              => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'allergies'               => 'nullable|string|max:500',
            'chronic_diseases'        => 'nullable|string|max:500',
            'emergency_contact_name'  => 'nullable|string|max:255',
            'emergency_contact_phone' => ['nullable', 'regex:/^07[789][0-9]{7}$/'],
        ]);

        $user->update($request->only('name', 'phone', 'address'));

        $user->patientProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $request->only('blood_type', 'allergies', 'chronic_diseases', 'emergency_contact_name', 'emergency_contact_phone')
        );

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()
                    ->withErrors(['current_password' => 'The current password is incorrect.'])
                    ->withInput();
            }
            $user->update(['password' => Hash::make($request->password)]);
        }

        ActivityLog::record('profile_updated', 'Patient updated their profile', $user);

        return back()->with('success', 'Profile updated successfully.');
    }
}
