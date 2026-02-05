<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class TrainingSession extends Model
{
    protected $fillable = [
        'group_id',
        'coach_id',
        'start_time',
        'end_time',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    const STATUS_SCHEDULED = 'scheduled';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_COMPLETED = 'completed';

    /**
     * Grupa treningowa
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Typ zajęć (przez grupę)
     */
    public function classType()
    {
        return $this->hasOneThrough(
            ClassType::class,
            Group::class,
            'id',
            'id',
            'group_id',
            'class_type_id'
        );
    }

    /**
     * Trener prowadzący
     */
    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    /**
     * Wpisy obecności dla tej sesji
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'training_session_id');
    }

    /**
     * Uczestnicy sesji (przez enrollments w grupie)
     */
    public function participants(): HasManyThrough
    {
        return $this->hasManyThrough(
            User::class,
            Enrollment::class,
            'class_type_id', // FK w enrollments
            'id',            // FK w users
            'class_type_id', // LK w training_sessions
            'user_id'        // LK w enrollments
        );
    }

    /**
     * Scope: sesje na dany dzień
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('start_time', $date);
    }

    /**
     * Scope: tylko zaplanowane
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', self::STATUS_SCHEDULED);
    }
}
