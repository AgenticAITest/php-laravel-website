<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fund extends Model
{
    protected $fillable = [
        'name',
        'code',
        'currency',
        'nav_unit',
        'total_unit',
        'aum',
        'type',
        'order',
        'is_active'
    ];

    protected $casts = [
        'nav_unit' => 'decimal:4',
        'aum' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
