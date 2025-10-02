<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Takwim extends Model
{
    protected $table = 'takwim';

    protected $fillable = [
        'bil',
        'tarikh',
        'promosi',
        'anjuran',
        'embedding',
    ];

    protected $casts = [
        'embedding' => 'array',
    ];
}
