<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffProfile extends Model
{
    //
    protected $table = 'staff_profile';

    //
    protected $fillable = [
        'staff_id',
        'profile_summary',
        'research_interests',
        'publications',
        'awards',
        'professional_memberships',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
