<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'body',
        'available_from',
        'available_until',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'available_from'  => 'datetime',
        'available_until' => 'datetime',
        'is_active'       => 'boolean',
    ];
    

    public function creator()
    {
        return $this->belongsTo(User::class,'created_by');
    }

   
    public function scopeActive($query)
    {

        return $query->where('is_active', true)
                    ->where(function($q){
                        $q->whereNull('available_from')->orWhere('available_from', '<=', now());
                    })
                    ->where(function($q){
                        $q->whereNull('available_until')->orWhere('available_until', '>=', now());
                    });
    }
}