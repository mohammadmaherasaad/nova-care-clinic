<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Notifications\Notification;

class AppointmentCancelledByDoctor extends Notification
{
    public function __construct(public Appointment $appointment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'             => 'appointment_cancelled',
            'appointment_id'   => $this->appointment->id,
            'patient_name'     => $this->appointment->patient->name,
            'doctor_name'      => $this->appointment->doctor->name,
            'specialty'        => $this->appointment->doctor->doctorProfile?->specialty,
            'appointment_date' => $this->appointment->appointment_date->format('d M Y'),
            'appointment_time' => \Carbon\Carbon::parse($this->appointment->appointment_time)->format('h:i A'),
            'reason'           => $this->appointment->cancellation_reason,
            'message'          => "Appointment cancelled by Dr. {$this->appointment->doctor->name} for patient {$this->appointment->patient->name} on {$this->appointment->appointment_date->format('d M Y')}.",
        ];
    }
}
