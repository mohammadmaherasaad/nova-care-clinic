<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'service_id', 'appointment_date', 'appointment_time',
        'status', 'patient_notes', 'doctor_notes', 'created_by', 'cancelled_by',
        'cancellation_reason', 'cancelled_at',
        'reassigned_from_doctor_id', 'reassignment_reason',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'cancelled_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function service()
    {
        return $this->belongsTo(MedicalService::class, 'service_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function reassignedFromDoctor()
    {
        return $this->belongsTo(User::class, 'reassigned_from_doctor_id');
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class)->where('is_preliminary', false);
    }

    public function nurseAssessment()
    {
        return $this->hasOne(MedicalRecord::class)->where('is_preliminary', true);
    }

    public function financialDocument()
    {
        return $this->hasOne(FinancialDocument::class);
    }


    public function scopePending($query) { return $query->where('status', 'pending'); }
    public function scopeConfirmed($query) { return $query->where('status', 'confirmed'); }
    public function scopeCompleted($query) { return $query->where('status', 'completed'); }
    public function scopeUpcoming($query)
    {
        return $query->whereIn('status', ['pending', 'confirmed'])
                     ->where('appointment_date', '>=', now()->toDateString());
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'yellow',
            'confirmed' => 'blue',
            'completed' => 'green',
            'cancelled' => 'red',

            'checked_in' => 'green',
            'pending_reassignment' => 'purple',
            default => 'gray',
        };
    }
}
