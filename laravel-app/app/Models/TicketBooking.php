<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TicketBooking extends Model
{
    use HasFactory;

    public const STATUS_PENDING_REVIEW = 'pending_review';
    public const STATUS_AWAITING_PAYMENT = 'awaiting_payment';
    public const STATUS_PAYMENT_PENDING = 'payment_pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_BOOKING_REJECTED = 'booking_rejected';
    public const STATUS_PAYMENT_REJECTED = 'payment_rejected';
    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'user_id',
        'movie_slug',
        'movie_title',
        'show_date',
        'starts_at',
        'ends_at',
        'seat_number',
        'amount',
        'status',
        'payment_proof_path',
        'payment_submitted_at',
        'payment_expires_at',
        'user_notified_at',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'show_date' => 'date',
            'payment_submitted_at' => 'datetime',
            'payment_expires_at' => 'datetime',
            'user_notified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function seatHold(): HasOne
    {
        return $this->hasOne(TicketSeatHold::class, 'ticket_booking_id');
    }
}
