<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketSeatHold extends Model
{
    protected $fillable = [
        'ticket_booking_id',
        'movie_slug',
        'show_date',
        'seat_number',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'show_date' => 'date',
            'expires_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(TicketBooking::class, 'ticket_booking_id');
    }
}
