<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestType extends Model
{
    protected $fillable = [
        'name',
        'description',
        'priority_level',
        'is_active',
    ];

    public function requests()
    {
        return $this->hasMany(ServiceRequest::class);
    }
}