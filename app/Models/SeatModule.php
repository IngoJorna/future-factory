<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeatModule extends Model
{
    protected $fillable = [
        'module_id',
        'amount',
        'material',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
} 