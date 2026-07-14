<?php

namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'patient');
        if ($request->search) $query->where('name', 'like', '%'.$request->search.'%');

        $patients = $query->with('patientProfile')->orderBy('name')->paginate(20);

        return view('receptionist.patients.index', compact('patients'));
    }

    public function create()
    {
        return view('receptionist.patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users',
            'phone'         => ['nullable', 'regex:/^07[789][0-9]{7}$/'],
            'gender'        => 'required|in:male,female',
            'date_of_birth' => 'required|date|before:today',
        ]);

        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make('password'),
            'role'          => 'patient',
            'phone'         => $request->phone,
            'gender'        => $request->gender,
            'date_of_birth' => $request->date_of_birth,
        ]);

        PatientProfile::create(['user_id' => $user->id]);

        ActivityLog::record('patient_registered', "New patient registered by receptionist: {$user->name}", $user);

        return redirect()->route('receptionist.patients')->with('success', "Patient {$user->name} registered. Default password: password");
    }
}

