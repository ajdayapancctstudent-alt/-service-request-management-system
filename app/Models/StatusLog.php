<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusLog extends Model
{
    protected $table = 'status_logs';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'old_status',
        'new_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
