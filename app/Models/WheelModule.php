<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WheelModule extends Model
{
    protected $fillable = [
        'module_id',
        'wheel_type',
        'diameter',
        'amount',
        'compatible_chassis',
    ];

    protected $casts = [
        'compatible_chassis' => 'array',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
} 