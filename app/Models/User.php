<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'gender',
        'date_of_birth', 'address', 'profile_photo', 'booking_blocked_until', 'force_password_change',
        'is_active', 'failed_login_attempts', 'locked_until', 'insurance_provider', 'insurance_number',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'force_password_change' => 'boolean',
            'date_of_birth' => 'date',
            'locked_until' => 'datetime',
            'booking_blocked_until' => 'datetime',
        ];
    }

    public function isPatient(): bool { return $this->role === 'patient'; }
    public function isDoctor(): bool { return $this->role === 'doctor'; }
    public function isNurse(): bool { return $this->role === 'nurse'; }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isManagement(): bool { return $this->role === 'management'; }
    public function isReceptionist(): bool { return $this->role === 'receptionist'; }

    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    public function isBookingBlocked(): bool
    {
        return $this->booking_blocked_until && $this->booking_blocked_until->isFuture();
    }

    public function doctorProfile()
    {
        return $this->hasOne(DoctorProfile::class);
    }

    public function nurseProfile()
    {
        return $this->hasOne(NurseProfile::class);
    }

    public function patientProfile()
    {
        return $this->hasOne(PatientProfile::class);
    }

    public function appointmentsAsPatient()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    public function appointmentsAsDoctor()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'patient_id');
    }

    public function workingHours()
    {
        return $this->hasMany(WorkingHour::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function referralsGiven()
    {
        return $this->hasMany(Referral::class, 'from_doctor_id');
    }

    public function referralsReceived()
    {
        return $this->hasMany(Referral::class, 'to_doctor_id');
    }


    public function getRoleColorAttribute(): string
    {
        return match($this->role) {
            'doctor' => 'blue',
            'nurse' => 'pink',
            'admin' => 'orange',
            'management' => 'purple',
            'receptionist' => 'teal',
            default => 'green',
        };
    }

    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'doctor' => 'Doctor',
            'nurse' => 'Nurse',
            'admin' => 'Admin',
            'management' => 'Management',
            'receptionist' => 'Receptionist',
            default => 'Patient',
        };
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->profile_photo
            ? asset('storage/' . $this->profile_photo)
            : null;
    }
}
