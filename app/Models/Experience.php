<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'company',
        'role',
        'period',
        'description',
        'technologies',
        'active',
        'order',
    ];

    protected $casts = [
        'technologies' => 'array',
        'active' => 'boolean',
    ];
}