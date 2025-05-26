<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EngineModule extends Model
{
    protected $fillable = [
        'module_id',
        'type',
        'power',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
} 