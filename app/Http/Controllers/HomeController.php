<?php

namespace App\Http\Controllers;

use App\Models\MedicalService;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $services = MedicalService::active()->take(6)->get();
        $doctors = User::where('role', 'doctor')
            ->where('is_active', true)
            ->whereHas('doctorProfile', fn($q) => $q->whereNotNull('specialty')->where('specialty', '!=', '')->where('consultation_fee', '>', 0))
            ->with('doctorProfile')
            ->take(6)
            ->get();
        return view('home', compact('services', 'doctors'));
    }

    public function services()
    {
        $services = MedicalService::active()->get();
        return view('services', compact('services'));
    }

    public function doctors()
    {
        $allDoctors = User::where('role', 'doctor')
            ->where('is_active', true)
            ->whereHas('doctorProfile', fn($q) => $q->whereNotNull('specialty')->where('specialty', '!=', '')->where('consultation_fee', '>', 0))
            ->with('doctorProfile')
            ->get();
        $specialties = $allDoctors->map(fn($d) => $d->doctorProfile?->specialty)->filter()->unique()->values();

        $doctors = request('specialty')
            ? $allDoctors->filter(fn($d) => $d->doctorProfile?->specialty === request('specialty'))->values()
            : $allDoctors;

        return view('doctors', compact('doctors', 'specialties'));
    }
}
