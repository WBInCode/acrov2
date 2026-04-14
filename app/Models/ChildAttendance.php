<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChildAttendance extends Model
{
    protected $fillable = [
        'training_session_id', 'child_id', 'status',
    ];

    public function session()
    {
        return $this->belongsTo(TrainingSession::class, 'training_session_id');
    }

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}
