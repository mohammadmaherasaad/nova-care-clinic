<?php

namespace App\Notifications;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Notifications\Notification;

class AppointmentReassigned extends Notification
{
    public function __construct(
        public Appointment $appointment,
        public User $newDoctor,
        public User $oldDoctor
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'             => 'appointment_reassigned',
            'appointment_id'   => $this->appointment->id,
            'old_doctor_name'  => $this->oldDoctor->name,
            'new_doctor_name'  => $this->newDoctor->name,
            'specialty'        => $this->newDoctor->doctorProfile?->specialty,
            'appointment_date' => $this->appointment->appointment_date->format('d M Y'),
            'appointment_time' => \Carbon\Carbon::parse($this->appointment->appointment_time)->format('h:i A'),
            'message'          => "Your appointment has been reassigned from Dr. {$this->oldDoctor->name} to Dr. {$this->newDoctor->name} on {$this->appointment->appointment_date->format('d M Y')} at " . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('h:i A') . ".",
        ];
    }
}
