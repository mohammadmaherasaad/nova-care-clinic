<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Notifications\Notification;

class PatientArrivedNotification extends Notification
{
    public function __construct(public Appointment $appointment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'           => 'patient_arrived',
            'appointment_id' => $this->appointment->id,
            'patient_name'   => $this->appointment->patient->name,
            'service'        => $this->appointment->service?->name ?? 'General',
            'time'           => \Carbon\Carbon::parse($this->appointment->appointment_time)->format('h:i A'),
            'message'        => "{$this->appointment->patient->name} has arrived and is waiting for you.",
        ];
    }
}
