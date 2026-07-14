<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NurseProfile extends Model
{
    protected $fillable = [
        'user_id', 'department', 'can_view_records', 'can_update_records', 'profile_image',
    ];

    protected $casts = [
        'can_view_records' => 'boolean',
        'can_update_records' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
