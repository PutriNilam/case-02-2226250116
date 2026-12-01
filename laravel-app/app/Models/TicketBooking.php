<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
        'schedule_id',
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
        'booking_approved_at',
        'schedule_changed_at',
        'user_notified_at',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'show_date' => 'date',
            'payment_submitted_at' => 'datetime',
            'payment_expires_at' => 'datetime',
            'booking_approved_at' => 'datetime',
            'schedule_changed_at' => 'datetime',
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

    public function seatHolds(): HasMany
    {
        return $this->hasMany(TicketSeatHold::class, 'ticket_booking_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(TicketBookingItem::class, 'ticket_booking_id');
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(MovieSchedule::class, 'schedule_id');
    }
}
