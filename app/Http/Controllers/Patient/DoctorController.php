<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'doctor')
            ->where('is_active', true)
            ->with('doctorProfile');

        if ($request->specialty) {
            $query->whereHas('doctorProfile', fn($q) => $q->where('specialty', $request->specialty));
        }
        if ($request->gender) {
            $query->where('gender', $request->gender);
        }
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $doctors = $query->get();

        $specialties = User::where('role', 'doctor')->where('is_active', true)
            ->with('doctorProfile')->get()
            ->map(fn($d) => $d->doctorProfile?->specialty)
            ->filter()->unique()->sort()->values();

        return view('patient.doctors.index', compact('doctors', 'specialties'));
    }

    public function show(User $doctor)
    {
        abort_if($doctor->role !== 'doctor' || !$doctor->is_active, 404);
        $doctor->load('doctorProfile', 'workingHours');
        return view('patient.doctors.show', compact('doctor'));
    }
}
