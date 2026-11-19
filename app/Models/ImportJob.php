<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportJob extends Model
{
    protected $fillable = [
        'type',
        'source_url',
        'status',
        'total_items',
        'imported_items',
        'error_log',
    ];

    protected $casts = [
        'total_items' => 'integer',
        'imported_items' => 'integer',
        'error_log' => 'array',
    ];
}