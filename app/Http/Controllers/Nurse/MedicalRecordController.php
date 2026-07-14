<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function patients(Request $request)
    {
        abort_if(!auth()->user()->nurseProfile?->can_view_records, 403);

        $query = User::where('role', 'patient')
            ->with('patientProfile')
            ->withCount('medicalRecords as records_count');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $patients = $query->orderBy('name')->paginate(20);
        return view('nurse.patients.index', compact('patients'));
    }

    public function index(User $patient)
    {
        abort_if(!auth()->user()->nurseProfile?->can_view_records, 403);
        abort_if($patient->role !== 'patient', 404);

        $records = MedicalRecord::where('patient_id', $patient->id)
            ->with('doctor', 'appointment')
            ->orderByDesc('created_at')
            ->get();

        $patient->load('patientProfile');

        return view('nurse.patients.records', compact('patient', 'records'));
    }

    public function store(Request $request, User $patient)
    {
        abort_if(!auth()->user()->nurseProfile?->can_update_records, 403);
        abort_if($patient->role !== 'patient', 404);

        $request->validate([
            'diagnosis' => 'required|string|max:2000',
            'notes' => 'nullable|string|max:2000',
            'vital_signs.blood_pressure' => 'nullable|string',
            'vital_signs.heart_rate' => 'nullable|string',
            'vital_signs.temperature' => 'nullable|string',
        ]);

        $record = MedicalRecord::create([
            'patient_id'     => $patient->id,
            'doctor_id'      => auth()->id(),
            'diagnosis'      => $request->diagnosis,
            'notes'          => $request->notes,
            'vital_signs'    => $request->vital_signs,
            'updated_by'     => auth()->id(),
            'is_preliminary' => true,
        ]);

        ActivityLog::record('medical_record_created', "Nurse added record for patient #{$patient->id}", $record);

        return back()->with('success', 'Record added successfully.');
    }

    public function assess(Appointment $appointment)
    {
        abort_if(!auth()->user()->nurseProfile?->can_view_records, 403);
        abort_if($appointment->status !== 'checked_in', 403);

        $appointment->load('patient.patientProfile', 'doctor', 'service', 'nurseAssessment');
        return view('nurse.appointments.assess', compact('appointment'));
    }

    public function assessStore(Request $request, Appointment $appointment)
    {
        abort_if(!auth()->user()->nurseProfile?->can_update_records, 403);
        abort_if($appointment->status !== 'checked_in', 403);

        $request->validate([
            'diagnosis'                  => 'required|string|max:2000',
            'notes'                      => 'nullable|string|max:2000',
            'vital_signs.blood_pressure' => 'nullable|string',
            'vital_signs.heart_rate'     => 'nullable|string',
            'vital_signs.temperature'    => 'nullable|string',
            'vital_signs.weight'         => 'nullable|string',
        ]);

        MedicalRecord::updateOrCreate(
            ['appointment_id' => $appointment->id, 'is_preliminary' => true, 'patient_id' => $appointment->patient_id],
            [
                'doctor_id'      => auth()->id(),
                'diagnosis'      => $request->diagnosis,
                'notes'          => $request->notes,
                'vital_signs'    => $request->vital_signs,
                'updated_by'     => auth()->id(),
                'is_preliminary' => true,
            ]
        );

        ActivityLog::record('nurse_assessment_saved', "Nurse assessment saved for appointment #{$appointment->id}", $appointment);

        return back()->with('success', 'Assessment saved successfully.');
    }
}
