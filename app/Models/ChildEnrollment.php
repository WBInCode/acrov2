<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChildEnrollment extends Model
{
    protected $fillable = [
        'child_id', 'group_id', 'enrolled_at', 'valid_until', 'is_active',
    ];

    protected $casts = [
        'enrolled_at' => 'date',
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
