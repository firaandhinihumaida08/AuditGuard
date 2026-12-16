<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'name',
        'code',
        'url',
        'description',
        'status',
    ];

    public function securityEvents()
    {
        return $this->hasMany(SecurityEvent::class);
    }
}
