<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TicketBookingItem extends Model
{
    protected $fillable = [
        'ticket_booking_id',
        'studio_seat_id',
        'seat_number',
        'passenger_name',
        'passenger_email',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(TicketBooking::class, 'ticket_booking_id');
    }

    public function studioSeat(): BelongsTo
    {
        return $this->belongsTo(StudioSeat::class);
    }

    public function seatHold(): HasOne
    {
        return $this->hasOne(TicketSeatHold::class, 'ticket_booking_item_id');
    }
}
