<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $doctor = auth()->user()->load('doctorProfile');
        $today = now()->toDateString();

        $stats = [
            'today' => Appointment::where('doctor_id', $doctor->id)->where('appointment_date', $today)->whereIn('status', ['confirmed'])->count(),
            'upcoming' => Appointment::where('doctor_id', $doctor->id)->upcoming()->count(),
            'completed' => Appointment::where('doctor_id', $doctor->id)->completed()->count(),
            'total_patients' => Appointment::where('doctor_id', $doctor->id)->distinct('patient_id')->count('patient_id'),
        ];

        $todayAppointments = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_date', $today)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->with('patient.patientProfile', 'service', 'nurseAssessment')
            ->orderByRaw("FIELD(status,'checked_in','confirmed')")
            ->orderBy('appointment_time')
            ->get();

        $upcomingAppointments = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_date', '>', $today)
            ->whereIn('status', ['confirmed'])
            ->with('patient', 'service')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->take(5)
            ->get();

        return view('doctor.dashboard', compact('doctor', 'stats', 'todayAppointments', 'upcomingAppointments'));
    }

    public function profile()
    {
        $user = auth()->user()->load('doctorProfile', 'workingHours');
        return view('doctor.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => ['nullable', 'regex:/^07[789][0-9]{7}$/'],
            'bio'   => 'nullable|string|max:1000',
        ]);

        $user->update($request->only('name', 'phone'));
        $user->doctorProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $request->only('bio')
        );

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

