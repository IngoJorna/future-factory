<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timeslot extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'starttime',
        'endtime',
        'vehicle_id',
        'module_id'
    ];

    protected $casts = [
        'date' => 'date',
        'starttime' => 'datetime',
        'endtime' => 'datetime'
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
} 