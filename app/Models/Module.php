<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
        'price',
        'montage_time',
        'type',
        'vehicle_type',
    ];

    public function chassisModule(): HasOne
    {
        return $this->hasOne(ChassisModule::class);
    }

    public function engineModule(): HasOne
    {
        return $this->hasOne(EngineModule::class);
    }

    public function wheelModule(): HasOne
    {
        return $this->hasOne(WheelModule::class);
    }

    public function steeringModule(): HasOne
    {
        return $this->hasOne(SteeringModule::class);
    }

    public function seatModule(): HasOne
    {
        return $this->hasOne(SeatModule::class);
    }
} 