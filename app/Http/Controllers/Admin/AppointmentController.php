<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with('patient', 'doctor', 'service');

        if ($request->status) $query->where('status', $request->status);
        if ($request->date) $query->where('appointment_date', $request->date);
        if ($request->doctor_id) $query->where('doctor_id', $request->doctor_id);

        $appointments = $query->orderByDesc('appointment_date')->orderBy('appointment_time')->paginate(15);
        $doctors = User::where('role', 'doctor')->where('is_active', true)->get();

        return view('admin.appointments.index', compact('appointments', 'doctors'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load('patient.patientProfile', 'doctor.doctorProfile', 'service', 'medicalRecord');
        $doctors = User::where('role', 'doctor')->where('is_active', true)->get();
        return view('admin.appointments.show', compact('appointment', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'doctor_id' => 'required|exists:users,id',
        ]);

        $conflict = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->whereIn('status', ['confirmed'])
            ->where('id', '!=', $appointment->id)
            ->exists();

        if ($conflict) {
            return back()->withErrors(['appointment_time' => 'This slot is already booked for that doctor.']);
        }

        $old = $appointment->only('appointment_date', 'appointment_time', 'doctor_id');
        $appointment->update($request->only('appointment_date', 'appointment_time', 'doctor_id'));
        ActivityLog::record('appointment_updated', "Appointment #{$appointment->id} rescheduled", $appointment, $old, $appointment->fresh()->only('appointment_date', 'appointment_time', 'doctor_id'));

        return back()->with('success', 'Appointment updated successfully.');
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        abort_if(!in_array($appointment->status, ['confirmed']), 422);
        $request->validate(['reason' => 'required|string|max:500']);

        $appointment->update([
            'status' => 'cancelled',
            'cancelled_by' => auth()->id(),
            'cancellation_reason' => $request->reason,
            'cancelled_at' => now(),
        ]);

        ActivityLog::record('appointment_cancelled', "Appointment #{$appointment->id} cancelled by admin", $appointment);
        return back()->with('success', 'Appointment cancelled.');
    }

    public function assign(Request $request, Appointment $appointment)
    {
        $request->validate([
            'to_doctor_id' => 'required|exists:users,id',
            'referral_notes' => 'required|string|max:1000',
        ]);

        Referral::create([
            'from_doctor_id' => $appointment->doctor_id,
            'to_doctor_id' => $request->to_doctor_id,
            'patient_id' => $appointment->patient_id,
            'appointment_id' => $appointment->id,
            'referral_notes' => $request->referral_notes,
        ]);

        return back()->with('success', 'Patient assigned to new doctor.');
    }
}
