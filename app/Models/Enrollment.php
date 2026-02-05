<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = [
        'user_id',
        'class_type_id',
        'enrolled_at',
        'valid_until',
        'is_active',
    ];

    protected $casts = [
        'enrolled_at' => 'date',
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Użytkownik zapisany do grupy
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Typ zajęć (grupa)
     */
    public function classType(): BelongsTo
    {
        return $this->belongsTo(ClassType::class);
    }

    /**
     * Scope: tylko aktywne zapisy
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
