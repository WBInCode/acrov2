<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassType extends Model
{
    protected $fillable = [
        'name',
        'description',
        'icon',
        'color',
    ];

    /**
     * Grupy należące do tego typu zajęć
     */
    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }
}
