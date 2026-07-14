<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function patients()
    {
        $doctorId = auth()->id();

        $patientIds = Appointment::where('doctor_id', $doctorId)
            ->distinct('patient_id')
            ->pluck('patient_id');

        $patients = User::whereIn('id', $patientIds)
            ->where('role', 'patient')
            ->with('patientProfile')
            ->withCount('medicalRecords as records_count')
            ->get()
            ->map(function ($patient) use ($doctorId) {
                $patient->last_visit = Appointment::where('doctor_id', $doctorId)
                    ->where('patient_id', $patient->id)
                    ->where('status', 'completed')
                    ->max('appointment_date');
                return $patient;
            })
            ->sortByDesc('last_visit')
            ->values();

        return view('doctor.patients.index', compact('patients'));
    }

    public function index(User $patient)
    {
        abort_if($patient->role !== 'patient', 404);

        $records = MedicalRecord::where('patient_id', $patient->id)
            ->with('doctor', 'appointment')
            ->orderByDesc('created_at')
            ->get();

        return view('doctor.patients.records', compact('patient', 'records'));
    }

    public function store(Request $request, User $patient)
    {
        abort_if($patient->role !== 'patient', 404);

        $hasActiveVisit = Appointment::where('doctor_id', auth()->id())
            ->where('patient_id', $patient->id)
            ->where('status', 'checked_in')
            ->exists();

        abort_if(!$hasActiveVisit, 403, 'No active checked-in appointment for this patient.');

        $request->validate([
            'diagnosis'                   => 'required|string|min:3|max:2000',
            'prescription'                => 'nullable|string|max:2000',
            'treatment_plan'              => 'nullable|string|max:2000',
            'notes'                       => 'nullable|string|max:2000',
            'vital_signs.blood_pressure'  => ['nullable', 'regex:/^\d{2,3}\/\d{2,3}$/'],
            'vital_signs.heart_rate'      => 'nullable|integer|min:30|max:250',
            'vital_signs.temperature'     => 'nullable|numeric|min:30|max:45',
            'vital_signs.weight'          => 'nullable|numeric|min:1|max:300',
        ], [
            'diagnosis.required'                  => 'Diagnosis is required.',
            'diagnosis.min'                       => 'Diagnosis must be at least 3 characters.',
            'vital_signs.blood_pressure.regex'    => 'Format must be systolic/diastolic — e.g. 120/80',
            'vital_signs.heart_rate.integer'      => 'Heart rate must be a whole number.',
            'vital_signs.heart_rate.min'          => 'Heart rate must be at least 30 bpm.',
            'vital_signs.heart_rate.max'          => 'Heart rate cannot exceed 250 bpm.',
            'vital_signs.temperature.numeric'     => 'Temperature must be a number — e.g. 36.6',
            'vital_signs.temperature.min'         => 'Temperature must be at least 30°C.',
            'vital_signs.temperature.max'         => 'Temperature cannot exceed 45°C.',
            'vital_signs.weight.numeric'          => 'Weight must be a number.',
            'vital_signs.weight.min'              => 'Weight must be at least 1 kg.',
            'vital_signs.weight.max'              => 'Weight cannot exceed 300 kg.',
        ]);

        $record = MedicalRecord::create([
            'patient_id' => $patient->id,
            'doctor_id' => auth()->id(),
            'appointment_id' => $request->appointment_id,
            'diagnosis' => $request->diagnosis,
            'prescription' => $request->prescription,
            'treatment_plan' => $request->treatment_plan,
            'notes' => $request->notes,
            'vital_signs' => $request->vital_signs,
            'updated_by' => auth()->id(),
        ]);

        ActivityLog::record('medical_record_created', "Medical record created for patient #{$patient->id}", $record);

        return back()->with('success', 'Medical record added successfully.');
    }
}
