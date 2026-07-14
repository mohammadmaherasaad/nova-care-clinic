<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\FinancialDocument;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_patients' => User::where('role', 'patient')->count(),
            'total_doctors' => User::where('role', 'doctor')->count(),
            'today_appointments' => Appointment::where('appointment_date', now()->toDateString())->count(),
            'pending_invoices' => FinancialDocument::where('status', 'pending')->count(),
        ];

        $recentAppointments = Appointment::with('patient', 'doctor', 'service')
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        $recentUsers = User::where('role', 'patient')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAppointments', 'recentUsers'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $user->id,
            'phone'         => ['nullable', 'regex:/^07[789][0-9]{7}$/'],
            'gender'        => 'nullable|in:male,female',
            'date_of_birth' => 'nullable|date|before:today',
            'address'       => 'nullable|string|max:255',
        ]);

        $user->update($request->only('name', 'email', 'phone', 'gender', 'date_of_birth', 'address'));

        return back()->with('success', 'Profile updated successfully.');
    }
}

