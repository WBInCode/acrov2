<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentConfirmation extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'file_path',
        'description',
        'status',
        'reviewed_by',
        'reviewed_at',
        'admin_note',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Użytkownik który wysłał potwierdzenie
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Admin który rozpatrzył
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Oczekujące potwierdzenia
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Zatwierdzone potwierdzenia
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Odrzucone potwierdzenia
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
