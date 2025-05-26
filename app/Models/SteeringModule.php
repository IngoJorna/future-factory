<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SteeringModule extends Model
{
    protected $fillable = [
        'module_id',
        'special_modifications',
        'shape',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
} 