<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItStaffStatus extends Model
{
    protected $table = 'it_staff_status';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'status',
        'current_task_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function currentTask()
    {
        return $this->belongsTo(ServiceRequest::class, 'current_task_id');
    }
}