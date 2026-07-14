<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;

class MedicalRecordController extends Controller
{
    public function index()
    {
        $records = MedicalRecord::where('patient_id', auth()->id())
            ->where('is_preliminary', false)
            ->with(['doctor.doctorProfile', 'appointment'])
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('doctor_id');

        return view('patient.medical-records', compact('records'));
    }
}
