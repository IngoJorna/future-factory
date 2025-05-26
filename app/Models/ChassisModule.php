<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChassisModule extends Model
{
    protected $fillable = [
        'module_id',
        'wheel_amount',
        'vehicle_type',
        'width',
        'height',
        'length',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
} 