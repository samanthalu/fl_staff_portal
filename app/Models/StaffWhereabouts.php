<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StaffWhereabouts extends Model
{
    use HasFactory;

    protected $fillable = [
        'sw_staff_id',
        'sw_whereto',
        'sw_duration',
        'sw_date_from',
        'sw_date_to',
        'sw_purpose',
    ];

    protected $casts = [
        'sw_date_from' => 'date',
        'sw_date_to' => 'date',
    ];

    /**
     * The staff member associated with this whereabouts record.
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class, 'sw_staff_id');
    }
}
