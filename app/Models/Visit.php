<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = [
        'ip_hash',
        'path',
        'device_type',
        'visited_date',
    ];

    protected $casts = [
        'visited_date' => 'date',
    ];
}
