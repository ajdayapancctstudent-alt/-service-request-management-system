<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'full_name',
        'email',
        'password',
        'role',
        'department_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    // Relationships
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function staffStatus()
    {
        return $this->hasOne(ItStaffStatus::class);
    }

    public function requests()
    {
        return $this->hasMany(ServiceRequest::class, 'requestor_id');
    }

    public function assignedTasks()
    {
        return $this->hasMany(ServiceRequest::class, 'assigned_to');
    }

    public function statusLogs()
    {
        return $this->hasMany(StatusLog::class);
    }
}