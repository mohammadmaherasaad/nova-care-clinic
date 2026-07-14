<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Referral;
use App\Models\User;
use App\Notifications\AppointmentCancelledByDoctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::where('doctor_id', auth()->id())
            ->with('patient.patientProfile', 'service');

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->date) {
            $query->where('appointment_date', $request->date);
        }

        $appointments = $query->orderByRaw("FIELD(status,'checked_in','confirmed','completed','cancelled')")
            ->orderByDesc('appointment_date')->orderByDesc('appointment_time')->paginate(20);

        $stats = [
            'today'     => Appointment::where('doctor_id', auth()->id())->whereDate('appointment_date', today())->whereIn('status', ['confirmed','checked_in'])->count(),
            'upcoming'  => Appointment::where('doctor_id', auth()->id())->whereDate('appointment_date', '>', today())->whereIn('status', ['confirmed'])->count(),
            'completed' => Appointment::where('doctor_id', auth()->id())->where('status', 'completed')->count(),
            'cancelled' => Appointment::where('doctor_id', auth()->id())->where('status', 'cancelled')->count(),
        ];

        return view('doctor.appointments.index', compact('appointments', 'stats'));
    }

    public function show(Appointment $appointment)
    {
        abort_if($appointment->doctor_id !== auth()->id(), 403);
        $appointment->load('patient.patientProfile', 'service', 'medicalRecord');

        $preliminaryRecords = \App\Models\MedicalRecord::where('patient_id', $appointment->patient_id)
            ->where('is_preliminary', true)
            ->with('doctor')
            ->orderByDesc('created_at')
            ->get();

        return view('doctor.appointments.show', compact('appointment', 'preliminaryRecords'));
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        abort_if($appointment->doctor_id !== auth()->id(), 403);
        $request->validate(['status' => 'required|in:confirmed,completed,checked_in']);

        $appointment->update(['status' => $request->status]);
        ActivityLog::record('appointment_status_updated', "Appointment #{$appointment->id} status changed to {$request->status}", $appointment);

        // Auto-create invoice when appointment is completed
        if ($request->status === 'completed' && !$appointment->financialDocument) {
            $fee = auth()->user()->doctorProfile?->consultation_fee ?? 0;
            \App\Models\FinancialDocument::create([
                'patient_id'      => $appointment->patient_id,
                'appointment_id'  => $appointment->id,
                'document_number' => 'INV-' . strtoupper(uniqid()),
                'type'            => 'invoice',
                'amount'          => $fee,
                'description'     => 'Consultation — ' . auth()->user()->name . ' — ' . $appointment->appointment_date->format('d M Y'),
                'status'          => 'pending',
                'created_by'      => auth()->id(),
            ]);
        }

        return back()->with('success', 'Appointment status updated.');
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        abort_if($appointment->doctor_id !== auth()->id(), 403);
        abort_if(!in_array($appointment->status, ['confirmed']), 422);

        $request->validate(['reason' => 'required|string|max:500']);

        $appointment->load('patient', 'doctor.doctorProfile');

        $appointment->update([
            'status' => 'cancelled',
            'cancelled_by' => auth()->id(),
            'cancellation_reason' => $request->reason,
            'cancelled_at' => now(),
        ]);

        ActivityLog::record('appointment_cancelled', "Appointment #{$appointment->id} cancelled by doctor", $appointment);

        // Notify receptionists
        User::where('role', 'receptionist')->where('is_active', true)->get()
            ->each(fn($r) => $r->notify(new AppointmentCancelledByDoctor($appointment)));

        // Notify management
        User::where('role', 'management')->where('is_active', true)->get()
            ->each(fn($m) => $m->notify(new AppointmentCancelledByDoctor($appointment)));

        return back()->with('success', 'Appointment cancelled.');
    }

    public function assign(Request $request, Appointment $appointment)
    {
        abort_if($appointment->doctor_id !== auth()->id(), 403);
        $request->validate([
            'to_doctor_id' => 'required|exists:users,id',
            'referral_notes' => 'required|string|max:1000',
        ]);

        Referral::create([
            'from_doctor_id' => auth()->id(),
            'to_doctor_id' => $request->to_doctor_id,
            'patient_id' => $appointment->patient_id,
            'appointment_id' => $appointment->id,
            'referral_notes' => $request->referral_notes,
        ]);

        ActivityLog::record('referral_created', "Referral created for appointment #{$appointment->id}", $appointment);
        return back()->with('success', 'Patient referred successfully.');
    }
}
