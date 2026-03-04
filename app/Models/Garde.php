<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Garde extends Model
{
    protected $fillable = ['date', 'pharmacy_name', 'type'];

    protected $casts = [
        'date' => 'date',
    ];
}
