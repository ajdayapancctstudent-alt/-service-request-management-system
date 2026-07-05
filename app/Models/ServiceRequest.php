<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $table = 'requests';

    protected $fillable = [
        'ticket_number',
        'requestor_id',
        'department_id',
        'request_type_id',
        'description',
        'urgency',
        'status',
        'assigned_to',
        'daily_queue_number',
        'queue_date',
        'requested_date',
        'requested_time',
        'accepted_at',
        'estimated_completion',
        'completed_at',
        'is_carried_over',
        'carried_over_date',
        'remarks',
        'cancelled_reason',
        'internal_notes',
        'is_manual',
        'manual_noted_by',
        'walk_in_name',
        'requestor_name',
    ];

    protected $casts = [
        'accepted_at'  => 'datetime',
        'estimated_completion' => 'datetime',
        'completed_at' => 'datetime',
        'is_carried_over' => 'boolean',
        'is_manual' => 'boolean',
    ];

    // Relationships
    public function requestor()
    {
        return $this->belongsTo(User::class, 'requestor_id');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function requestType()
    {
        return $this->belongsTo(RequestType::class);
    }

    public function manualNotedBy()
    {
        return $this->belongsTo(User::class, 'manual_noted_by');
    }
}