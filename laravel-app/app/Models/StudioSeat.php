<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudioSeat extends Model
{
    protected $fillable = ['studio_id', 'seat_number', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    public function bookingItems(): HasMany
    {
        return $this->hasMany(TicketBookingItem::class);
    }

    public function holds(): HasMany
    {
        return $this->hasMany(TicketSeatHold::class);
    }
}
