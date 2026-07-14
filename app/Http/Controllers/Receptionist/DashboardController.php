<?php

namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $todayAppointments = Appointment::with('patient', 'doctor.doctorProfile', 'service')
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_time')
            ->get();

        $stats = [
            'today_active'    => $todayAppointments->whereNotIn('status', ['cancelled'])->count(),
            'today_confirmed' => $todayAppointments->where('status', 'confirmed')->count(),
            'today_checkedin' => $todayAppointments->where('status', 'checked_in')->count(),
            'upcoming'        => Appointment::whereDate('appointment_date', '>', today())
                                    ->whereIn('status', ['pending', 'confirmed'])
                                    ->count(),
        ];

        $upcomingAppointments = Appointment::with('patient', 'doctor.doctorProfile')
            ->whereDate('appointment_date', '>', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        return view('receptionist.dashboard', compact('stats', 'todayAppointments', 'upcomingAppointments'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('receptionist.profile', compact('user'));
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

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()
                    ->withErrors(['current_password' => 'The current password is incorrect.'])
                    ->withInput();
            }
            $user->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'Profile updated successfully.');
    }
}

