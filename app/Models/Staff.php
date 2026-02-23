<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Testing\Fluent\Concerns\Has;

class Staff extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    use HasFactory;
    protected $appends = ['full_name'];

    protected $fillable = [
        'staff_title',
        'staff_first_name',
        'staff_initials',
        'staff_last_name',
        'staff_position',
        'staff_emp_id',
        'staff_rank',
        'staff_status',
        'staff_phone',
        'staff_email',
        'staff_photo',
        'staff_cv',
        'staff_has_attachments',
        'staff_qualifications',
        'staff_reg_complete',
        'user_id',
        'created_by',
        'updated_by',
    ];

    /**
     * The user associated with this staff record.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The user who created this staff record.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * The user who last updated this staff record.
     */
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the full name of the staff member.
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->staff_title} {$this->staff_first_name} {$this->staff_last_name}";
    }

    /**
     * The whereabouts records associated with this staff member.
     */
    public function whereabouts()
    {
        return $this->hasMany(StaffWhereabouts::class, 'sw_staff_id');
    }

    /**
     * The profile associated with this staff member.
     */
    public function profile()
    {
        return $this->hasOne(StaffProfile::class, 'staff_id');
    }
}
