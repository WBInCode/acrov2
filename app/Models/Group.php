<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Group extends Model
{
    protected $fillable = [
        'name',
        'code',
        'color',
        'capacity',
        'description',
        'class_type_id',
    ];

    /**
     * Typ zajęć (np. "Akrobatyka", "Balet")
     */
    public function classType(): BelongsTo
    {
        return $this->belongsTo(ClassType::class);
    }

    /**
     * Sesje treningowe tej grupy
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(TrainingSession::class, 'group_id');
    }

    /**
     * Zapisy do tej grupy
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'group_id');
    }

    /**
     * Członkowie grupy (przez enrollments)
     */
    public function members(): HasManyThrough
    {
        return $this->hasManyThrough(
            User::class,
            Enrollment::class,
            'group_id',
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
            $q->where('group_id', $this->id)->where('is_active', true);
        });
    }

    /**
     * Trenerzy grupy (przez group_coaches)
     */
    public function coaches()
    {
        return $this->belongsToMany(User::class, 'group_coaches', 'group_id', 'user_id');
    }
}
