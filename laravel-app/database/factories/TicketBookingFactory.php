<?php

namespace Database\Factories;

use App\Models\TicketBooking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TicketBooking>
 */
class TicketBookingFactory extends Factory
{
    protected $model = TicketBooking::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'movie_slug' => 'bayang-di-kota-tua',
            'movie_title' => 'Bayang di Kota Tua',
            'show_date' => today()->toDateString(),
            'starts_at' => '13:00',
            'ends_at' => '14:52',
            'seat_number' => 'A1',
            'amount' => 45000,
            'status' => TicketBooking::STATUS_PENDING_REVIEW,
        ];
    }
}
