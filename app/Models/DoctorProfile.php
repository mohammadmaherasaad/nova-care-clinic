<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{
    protected $fillable = [
        'user_id', 'specialty', 'license_number', 'experience_years',
        'consultation_fee', 'bio', 'department', 'profile_image',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
