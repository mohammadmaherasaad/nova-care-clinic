<?php

namespace App\Http\Controllers\Receptionist;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\User;
use App\Notifications\AppointmentReassigned;
use App\Notifications\PatientArrivedNotification;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with('patient', 'doctor.doctorProfile', 'service', 'cancelledBy');

        if ($request->status) $query->where('status', $request->status);
        if ($request->date)   $query->whereDate('appointment_date', $request->date);
        if (!$request->date && !$request->status) $query->whereDate('appointment_date', today());

        $appointments = $query->orderBy('appointment_date')->orderBy('appointment_time')->paginate(20);

        return view('receptionist.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $doctors  = User::where('role', 'doctor')->where('is_active', true)->with('doctorProfile')->get();
        $patients = User::where('role', 'patient')->where('is_active', true)->orderBy('name')->get();

        return view('receptionist.appointments.create', compact('doctors', 'patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'       => 'required|exists:users,id',
            'doctor_id'        => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'notes'            => 'nullable|string|max:500',
        ]);

        $conflict = Appointment::where('doctor_id', $request->doctor_id)
            ->whereDate('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->exists();

        if ($conflict) {
            return back()->withErrors(['appointment_time' => 'This time slot is already booked.'])->withInput();
        }

        $appointment = Appointment::create([
            'patient_id'       => $request->patient_id,
            'doctor_id'        => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'patient_notes'    => $request->notes,
            'status'           => 'confirmed',
            'created_by'       => auth()->id(),
        ]);

        ActivityLog::record('appointment_booked', "Appointment booked by receptionist for patient #{$request->patient_id}", $appointment);

        return redirect()->route('receptionist.appointments')->with('success', 'Appointment booked successfully.');
    }

    public function checkIn(Appointment $appointment)
    {
        abort_if(!in_array($appointment->status, ['confirmed', 'pending_reassignment']), 422);

        $appointment->load('patient', 'service');
        $appointment->update(['status' => 'checked_in']);
        ActivityLog::record('appointment_checkin', "Patient checked in for appointment #{$appointment->id}", $appointment);

        $appointment->doctor->notify(new PatientArrivedNotification($appointment));

        return back()->with('success', 'Patient checked in successfully.');
    }

    public function showReassign(Appointment $appointment)
    {
        abort_if($appointment->status !== 'cancelled', 422);
        $appointment->load('patient', 'doctor.doctorProfile');

        $specialty = $appointment->doctor->doctorProfile?->specialty;
        $availableDoctors = User::where('role', 'doctor')
            ->where('is_active', true)
            ->where('id', '!=', $appointment->doctor_id)
            ->whereHas('doctorProfile', fn($q) => $q->where('specialty', $specialty))
            ->with('doctorProfile')
            ->get();

        return view('receptionist.appointments.reassign', compact('appointment', 'availableDoctors'));
    }

    public function reassign(Request $request, Appointment $appointment)
    {
        abort_if($appointment->status !== 'cancelled', 422);

        $request->validate([
            'new_doctor_id'    => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
        ]);

        $oldDoctor = $appointment->doctor;

        $appointment->load('patient');

        $newAppointment = Appointment::create([
            'patient_id'                  => $appointment->patient_id,
            'doctor_id'                   => $request->new_doctor_id,
            'service_id'                  => $appointment->service_id,
            'appointment_date'            => $request->appointment_date,
            'appointment_time'            => $request->appointment_time,
            'patient_notes'               => $appointment->patient_notes,
            'status'                      => 'pending_reassignment',
            'reassigned_from_doctor_id'   => $oldDoctor->id,
            'reassignment_reason'         => $appointment->cancellation_reason,
            'created_by'                  => auth()->id(),
        ]);

        $newDoctor = User::find($request->new_doctor_id);

        // Notify patient
        $appointment->patient->notify(new AppointmentReassigned($newAppointment, $newDoctor, $oldDoctor));

        // Notify management
        User::where('role', 'management')->where('is_active', true)->get()
            ->each(fn($m) => $m->notify(new AppointmentReassigned($newAppointment, $newDoctor, $oldDoctor)));

        ActivityLog::record('appointment_reassigned', "Appointment reassigned from Dr. {$oldDoctor->name} to Dr. {$newDoctor->name}", $newAppointment);

        // Mark receptionist notification as read
        auth()->user()->unreadNotifications()
            ->where('data->appointment_id', $appointment->id)
            ->update(['read_at' => now()]);

        return redirect()->route('receptionist.appointments')
            ->with('success', "Patient reassigned to Dr. {$newDoctor->name} successfully.");
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        abort_if(!in_array($appointment->status, ['confirmed', 'checked_in']), 422);
        $request->validate(['reason' => 'required|string|max:500']);

        $appointment->update([
            'status'               => 'cancelled',
            'cancelled_by'         => auth()->id(),
            'cancellation_reason'  => $request->reason,
            'cancelled_at'         => now(),
        ]);

        ActivityLog::record('appointment_cancelled', "Appointment #{$appointment->id} cancelled by receptionist", $appointment);

        return back()->with('success', 'Appointment cancelled.');
    }
}
