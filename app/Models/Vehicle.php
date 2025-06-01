<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicle extends Model
{
    protected $fillable = [
        'name',
        'user_id',
        'status',
        'vehicle_type',
        'chassis_module_id',
        'engine_module_id',
        'wheel_module_id',
        'steering_module_id',
        'seat_module_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function chassisModule(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'chassis_module_id');
    }

    public function engineModule(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'engine_module_id');
    }

    public function wheelModule(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'wheel_module_id');
    }

    public function steeringModule(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'steering_module_id');
    }

    public function seatModule(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'seat_module_id');
    }
} 