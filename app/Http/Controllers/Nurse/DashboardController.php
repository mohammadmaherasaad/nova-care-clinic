<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $waitingAppointments = Appointment::where('appointment_date', $today)
            ->where('status', 'checked_in')
            ->with('patient', 'doctor', 'service', 'nurseAssessment')
            ->orderBy('appointment_time')
            ->get();

        $todayAppointments = Appointment::where('appointment_date', $today)
            ->whereIn('status', ['confirmed', 'checked_in', 'completed'])
            ->with('patient', 'doctor', 'service')
            ->orderByRaw("FIELD(status,'checked_in','confirmed','completed')")
            ->orderBy('appointment_time')
            ->get();

        $stats = [
            'waiting'        => $waitingAppointments->count(),
            'today'          => $todayAppointments->count(),
            'total_patients' => \App\Models\User::where('role', 'patient')->count(),
        ];

        return view('nurse.dashboard', compact('stats', 'todayAppointments', 'waitingAppointments'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('nurse.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => ['nullable', 'regex:/^07[789][0-9]{7}$/'],
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $user = auth()->user();
        $data = $request->only('name', 'phone');

        if ($request->hasFile('photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $data['profile_photo'] = $request->file('photo')->store('avatars', 'public');
        }

        $user->update($data);
        return back()->with('success', 'Profile updated successfully.');
    }
}

