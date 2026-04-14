<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        'is_active',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }
    
    // Relationships
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function paymentConfirmations()
    {
        return $this->hasMany(PaymentConfirmation::class);
    }
    
    public function messagesSent()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function messagesReceived()
    {
        return $this->hasMany(Message::class, 'recipient_id');
    }

    /**
     * Zapisy do grup zajęć
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Grupy do których user jest zapisany
     */
    public function groups()
    {
        return $this->belongsToMany(Group::class, 'enrollments')
                    ->withPivot('enrolled_at', 'valid_until', 'is_active')
                    ->withTimestamps();
    }

    /**
     * Dzieci powiązane z kontem rodzica
     */
    public function children()
    {
        return $this->hasMany(Child::class, 'parent_id');
    }

    /**
     * Pełne imię i nazwisko
     */
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name) ?: $this->email;
    }
    
    // Helpers
    public function isAdmin() { return $this->role === 'msc_admin'; }
    public function isModerator() { return $this->role === 'msc_moderator' || $this->role === 'msc_admin'; }
}
