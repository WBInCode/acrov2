<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = [
        'user_id',
        'group_id',
        'child_id',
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
     * Grupa treningowa
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Dziecko (jeśli zapis dotyczy dziecka, nie rodzica)
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    /**
     * Scope: tylko aktywne zapisy
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
