<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\User;
use App\Notifications\AppointmentCancelledByDoctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::where('patient_id', auth()->id())
            ->with(['doctor.doctorProfile', 'service'])
            ->orderByDesc('appointment_date')
            ->paginate(10);

        $blockedUntil = auth()->user()->isBookingBlocked()
            ? auth()->user()->booking_blocked_until
            : null;

        return view('patient.appointments.index', compact('appointments', 'blockedUntil'));
    }


    public function book(User $doctor)
    {
        abort_if($doctor->role !== 'doctor' || !$doctor->is_active, 404);

        $patient = auth()->user();
        if ($patient->isBookingBlocked()) {
            return redirect()->route('patient.appointments')
                ->with('error', 'You have been temporarily blocked from booking due to multiple cancellations. You can book again after ' . $patient->booking_blocked_until->format('h:i A') . '.');
        }

        // Patient already has an unresolved appointment with this same doctor
        $hasActiveWithDoctor = Appointment::where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->whereIn('status', ['confirmed', 'checked_in', 'pending_reassignment'])
            ->exists();

        $workingHours = $doctor->workingHours()->where('is_available', true)->get()->keyBy('day_of_week');

        $existingAppointments = Appointment::where('doctor_id', $doctor->id)
            ->whereIn('status', ['confirmed'])
            ->where('appointment_date', '>=', now()->toDateString())
            ->get()
            ->groupBy(fn($a) => substr((string) $a->appointment_date, 0, 10))
            ->map(fn($day) => $day->pluck('appointment_time')->map(fn($t) => substr($t, 0, 5))->toArray());

        // Patient's own booked times (any doctor) — to disable in the UI
        $patientBookedSlots = Appointment::where('patient_id', auth()->id())
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->where('appointment_date', '>=', now()->toDateString())
            ->get()
            ->groupBy(fn($a) => substr((string) $a->appointment_date, 0, 10))
            ->map(fn($day) => $day->pluck('appointment_time')->map(fn($t) => substr($t, 0, 5))->toArray());

        return view('patient.appointments.book', compact('doctor', 'workingHours', 'existingAppointments', 'patientBookedSlots', 'hasActiveWithDoctor'));
    }

    public function store(Request $request, User $doctor)
    {
        abort_if($doctor->role !== 'doctor' || !$doctor->is_active, 404);

        $patient = auth()->user();
        if ($patient->isBookingBlocked()) {
            return back()->with('error', 'You are temporarily blocked from booking until ' . $patient->booking_blocked_until->format('h:i A') . '.');
        }

        $hasActiveWithDoctor = Appointment::where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->whereIn('status', ['confirmed', 'checked_in', 'pending_reassignment'])
            ->exists();

        if ($hasActiveWithDoctor) {
            return back()->with('error', 'You already have an upcoming appointment with Dr. ' . $doctor->name . '. Please wait until it is completed or cancelled before booking another.');
        }

        $request->validate([
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'patient_notes' => 'nullable|string|max:500',
        ]);

        if ($request->appointment_date === now()->toDateString() && $request->appointment_time < now()->addMinutes(30)->format('H:i')) {
            return back()->withErrors(['appointment_time' => 'Appointments must be booked at least 30 minutes in advance. Please choose a later time.']);
        }

        // Time slot already taken by another patient with this doctor
        $conflict = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->whereIn('status', ['confirmed'])
            ->exists();

        if ($conflict) {
            return back()->withErrors(['appointment_time' => 'This time slot is no longer available.']);
        }

        // Patient already has an appointment at this exact date & time (with any doctor)
        $patientConflict = Appointment::where('patient_id', auth()->id())
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->whereIn('status', ['confirmed'])
            ->exists();

        if ($patientConflict) {
            return back()->withErrors(['appointment_time' => 'You already have an appointment at this time. Please choose a different time slot.']);
        }

        $appointment = Appointment::create([
            'patient_id' => auth()->id(),
            'doctor_id' => $doctor->id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'patient_notes' => $request->patient_notes,
            'status' => 'confirmed',
            'created_by' => auth()->id(),
        ]);

        ActivityLog::record('appointment_booked', "Appointment booked with Dr. {$doctor->name}", $appointment);

        return redirect()->route('patient.appointments')->with('success', 'Appointment booked successfully!');
    }

    public function cancel(Appointment $appointment)
    {
        abort_if($appointment->patient_id !== auth()->id(), 403);
        abort_if(!in_array($appointment->status, ['confirmed']), 422);

        $appointment->update([
            'status' => 'cancelled',
            'cancelled_by' => auth()->id(),
            'cancellation_reason' => 'Cancelled by patient',
            'cancelled_at' => now(),
        ]);

        ActivityLog::record('appointment_cancelled', "Appointment #{$appointment->id} cancelled", $appointment);

        // Block patient from booking if they cancelled 3+ times in the last 24 hours
        $patient = auth()->user();
        $recentCancellations = Appointment::where('patient_id', $patient->id)
            ->where('status', 'cancelled')
            ->where('cancelled_by', $patient->id)
            ->where('cancelled_at', '>=', now()->subHours(24))
            ->count();

        if ($recentCancellations >= 3) {
            $blockedUntil = now()->addHour();
            $patient->update(['booking_blocked_until' => $blockedUntil]);

            return redirect()->route('patient.appointments')
                ->with('warning', 'Appointment cancelled. You have been temporarily blocked from booking for 1 hour due to multiple cancellations. You can book again after ' . $blockedUntil->format('h:i A') . '.');
        }

        return redirect()->route('patient.appointments')->with('success', 'Appointment cancelled successfully.');
    }

    public function acceptReassignment(Appointment $appointment)
    {
        abort_if($appointment->patient_id !== auth()->id(), 403);
        abort_if($appointment->status !== 'pending_reassignment', 422);

        $appointment->update(['status' => 'confirmed']);
        ActivityLog::record('reassignment_accepted', "Patient accepted reassignment to Dr. {$appointment->doctor->name}", $appointment);

        return redirect()->route('patient.appointments')->with('success', 'Appointment confirmed with Dr. ' . $appointment->doctor->name . '.');
    }

    public function rejectReassignment(Appointment $appointment)
    {
        abort_if($appointment->patient_id !== auth()->id(), 403);
        abort_if($appointment->status !== 'pending_reassignment', 422);

        $appointment->update([
            'status'       => 'cancelled',
            'cancelled_by' => auth()->id(),
            'cancellation_reason' => 'Patient rejected reassignment',
            'cancelled_at' => now(),
        ]);

        // Notify receptionist that patient rejected
        User::where('role', 'receptionist')->where('is_active', true)->get()
            ->each(fn($r) => $r->notify(new AppointmentCancelledByDoctor($appointment)));

        ActivityLog::record('reassignment_rejected', "Patient rejected reassignment for appointment #{$appointment->id}", $appointment);

        return redirect()->route('patient.appointments')->with('success', 'Reassignment rejected. Please book a new appointment if needed.');
    }
}
