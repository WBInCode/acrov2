<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class ClassType extends Model
{
    protected $fillable = [
        'name',
        'code',
        'color',
        'capacity',
        'description',
    ];

    /**
     * Sesje treningowe tego typu
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(TrainingSession::class);
    }

    /**
     * Zapisy do tej grupy
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Członkowie grupy (przez enrollments)
     */
    public function members(): HasManyThrough
    {
        return $this->hasManyThrough(
            User::class,
            Enrollment::class,
            'class_type_id',
            'id',
            'id',
            'user_id'
        );
    }

    /**
     * Aktywni członkowie
     */
    public function activeMembers()
    {
        return $this->members()->whereHas('enrollments', function ($q) {
            $q->where('class_type_id', $this->id)->where('is_active', true);
        });
    }
}
