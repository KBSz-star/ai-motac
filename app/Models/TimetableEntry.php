<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimetableEntry extends Model
{
    protected $fillable = [
        'source_file',
        'sheet_name',
        'row_index',
        'columns',
        'normalized',
    ];

    protected $casts = [
        'columns' => 'array',
        'normalized' => 'array',
    ];
}
