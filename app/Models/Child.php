<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Child extends Model
{
    protected  = 'children';

    protected  = [
        'parent_id',
        'first_name',
        'last_name',
        'birth_date',
        'notes',
        'is_active',
    ];

    protected  = [
        'birth_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function parent(): BelongsTo
    {
        return ->belongsTo(User::class, 'parent_id');
    }

    public function enrollments(): HasMany
    {
        return ->hasMany(ChildEnrollment::class);
    }

    public function groups()
    {
        return ->belongsToMany(Group::class, 'child_enrollments')
                    ->withPivot('enrolled_at', 'valid_until', 'is_active')
                    ->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return ->hasMany(ChildAttendance::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim(->first_name . ' ' . ->last_name);
    }

    public function getAgeAttribute(): ?int
    {
        return ->birth_date ? ->birth_date->age : null;
    }
}
