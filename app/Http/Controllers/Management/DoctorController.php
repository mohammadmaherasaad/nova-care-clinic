<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->get('role', 'doctor');

        $query = User::whereIn('role', ['doctor', 'nurse', 'receptionist', 'admin'])
            ->with('doctorProfile', 'nurseProfile', 'workingHours')
            ->orderBy('name');

        if ($role && $role !== 'all') {
            $query->where('role', $role);
        }

        $staff = $query->get();

        $counts = [
            'all'          => User::whereIn('role', ['doctor','nurse','receptionist','admin'])->count(),
            'doctor'       => User::where('role', 'doctor')->count(),
            'nurse'        => User::where('role', 'nurse')->count(),
            'receptionist' => User::where('role', 'receptionist')->count(),
            'admin'        => User::where('role', 'admin')->count(),
        ];

        return view('management.doctors.index', compact('staff', 'counts', 'role'));
    }

    public function edit(User $doctor)
    {
        abort_if($doctor->role !== 'doctor', 404);
        $doctor->load('doctorProfile', 'workingHours');
        return view('management.doctors.edit', compact('doctor'));
    }

    public function update(Request $request, User $doctor)
    {
        abort_if($doctor->role !== 'doctor', 404);

        $request->validate([
            'consultation_fee'   => 'nullable|numeric|min:0',
            'working_hours'      => 'nullable|array',
            'working_hours.*.start' => 'nullable|date_format:H:i',
            'working_hours.*.end'   => 'nullable|date_format:H:i|after:working_hours.*.start',
        ]);

        $doctor->doctorProfile()->updateOrCreate(
            ['user_id' => $doctor->id],
            ['consultation_fee' => $request->consultation_fee]
        );

        $doctor->workingHours()->delete();
        foreach ($request->working_hours ?? [] as $day => $hours) {
            if (!empty($hours['start']) && !empty($hours['end'])) {
                $doctor->workingHours()->create([
                    'day_of_week'  => $day,
                    'start_time'   => $hours['start'],
                    'end_time'     => $hours['end'],
                    'is_available' => true,
                ]);
            }
        }

        return back()->with('success', 'Doctor schedule updated successfully.');
    }
}
