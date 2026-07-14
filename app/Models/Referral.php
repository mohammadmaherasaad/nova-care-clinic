<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    protected $fillable = [
        'from_doctor_id', 'to_doctor_id', 'patient_id', 'appointment_id',
        'referral_notes', 'status',
    ];

    public function fromDoctor()
    {
        return $this->belongsTo(User::class, 'from_doctor_id');
    }

    public function toDoctor()
    {
        return $this->belongsTo(User::class, 'to_doctor_id');
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
