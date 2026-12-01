<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MovieSchedule extends Model
{
    protected $fillable = ['movie_id', 'studio_id', 'show_date', 'starts_at', 'ends_at'];

    protected function casts(): array
    {
        return ['show_date' => 'date'];
    }

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(TicketBooking::class, 'schedule_id');
    }
}
