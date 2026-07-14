<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientProfile extends Model
{
    protected $fillable = [
        'user_id', 'blood_type', 'allergies', 'chronic_diseases',
        'emergency_contact_name', 'emergency_contact_phone',
        'insurance_provider', 'insurance_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
