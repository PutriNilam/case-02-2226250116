<?php

namespace App\Services;

use App\Models\TicketBooking;
use App\Models\Movie;
use App\Models\MovieSchedule;
use App\Models\StudioSeat;
use App\Models\TicketSeatHold;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TicketBookingService
{
    public function expireDueHolds(?string $movieSlug = null, ?string $showDate = null): void
    {
        $query = TicketSeatHold::query()
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now());

        if ($movieSlug !== null) {
            $query->where('movie_slug', $movieSlug);
        }

        if ($showDate !== null) {
            $query->whereDate('show_date', $showDate);
        }

        $holdIds = $query->pluck('id');

        foreach ($holdIds as $holdId) {
            DB::transaction(function () use ($holdId): void {
                $hold = TicketSeatHold::query()->lockForUpdate()->find($holdId);

                if (! $hold || $hold->expires_at === null || $hold->expires_at->isFuture()) {
                    return;
                }

                $booking = TicketBooking::query()->lockForUpdate()->find($hold->ticket_booking_id);

                if ($booking && $booking->status === TicketBooking::STATUS_AWAITING_PAYMENT) {
                    $booking->forceFill([
                        'status' => TicketBooking::STATUS_EXPIRED,
                        'admin_note' => 'Waktu pembayaran telah habis.',
                        'user_notified_at' => null,
                    ])->save();
                }

                $hold->delete();
            });
        }
    }

    public function createBooking(User $user, Movie $movie, MovieSchedule $schedule, array $passengers): TicketBooking
    {
        if (count($passengers) < 1 || count($passengers) > 10) {
            throw ValidationException::withMessages([
                'seat_numbers' => 'Pilih minimal satu dan maksimal 10 kursi per pesanan.',
            ]);
        }

        return DB::transaction(function () use ($user, $movie, $schedule, $passengers): TicketBooking {
            $schedule = MovieSchedule::query()->lockForUpdate()->findOrFail($schedule->id);
            abort_unless($schedule->movie_id === $movie->id, 404);
            abort_unless($schedule->studio()->where('is_active', true)->exists(), 409, 'Studio ini sedang tidak tersedia untuk pemesanan.');

            $seatNumbers = array_keys($passengers);
            $seats = StudioSeat::query()
                ->where('studio_id', $schedule->studio_id)
                ->whereIn('seat_number', $seatNumbers)
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('seat_number');

            if ($seats->count() !== count($seatNumbers)) {
                throw ValidationException::withMessages([
                    'seat_numbers' => 'Satu atau beberapa kursi tidak tersedia di studio ini.',
                ]);
            }

            $alreadyHeld = TicketSeatHold::query()
                ->where('schedule_id', $schedule->id)
                ->whereIn('studio_seat_id', $seats->pluck('id'))
                ->whereHas('booking', fn ($query) => $query->whereIn('status', [
                    TicketBooking::STATUS_AWAITING_PAYMENT,
                    TicketBooking::STATUS_PAYMENT_PENDING,
                    TicketBooking::STATUS_PAID,
                ]))
                ->exists();

            if ($alreadyHeld) {
                throw ValidationException::withMessages([
                    'seat_numbers' => 'Satu atau beberapa kursi baru saja dipesan. Muat ulang jadwal dan pilih kursi lain.',
                ]);
            }

            $firstSeatNumber = $seatNumbers[0];
            $booking = $user->ticketBookings()->create([
                'schedule_id' => $schedule->id,
                'movie_slug' => $movie->slug,
                'movie_title' => $movie->title,
                'show_date' => $schedule->show_date->toDateString(),
                'starts_at' => $schedule->starts_at,
                'ends_at' => $schedule->ends_at,
                'seat_number' => $firstSeatNumber,
                'amount' => $movie->price * count($seatNumbers),
                'status' => TicketBooking::STATUS_PENDING_REVIEW,
            ]);

            foreach ($passengers as $seatNumber => $passenger) {
                $booking->items()->create([
                    'studio_seat_id' => $seats->get($seatNumber)->id,
                    'seat_number' => $seatNumber,
                    'passenger_name' => $passenger['name'],
                    'passenger_email' => $passenger['email'],
                ]);
            }

            return $booking;
        });
    }

    public function approveBooking(TicketBooking $booking): bool
    {
        $this->expireDueHolds($booking->movie_slug, $booking->show_date->toDateString());

        return DB::transaction(function () use ($booking): bool {
            $booking = TicketBooking::query()->with('items')->lockForUpdate()->findOrFail($booking->id);
            abort_unless(
                $booking->status === TicketBooking::STATUS_PENDING_REVIEW,
                409,
                'Pemesanan ini sudah diproses.',
            );

            $now = now();
            $items = $booking->items;
            if ($items->isEmpty()) {
                $items = collect([(object) [
                    'id' => null,
                    'studio_seat_id' => null,
                    'seat_number' => $booking->seat_number,
                ]]);
            }

            foreach ($items as $item) {
                $legacyConflict = TicketSeatHold::query()
                    ->where('movie_slug', $booking->movie_slug)
                    ->whereDate('show_date', $booking->show_date)
                    ->where('seat_number', $item->seat_number)
                    ->where('ticket_booking_id', '!=', $booking->id)
                    ->where(fn ($query) => $query->whereNull('schedule_id')->orWhere('schedule_id', $booking->schedule_id))
                    ->whereHas('booking', fn ($query) => $query->whereIn('status', [
                        TicketBooking::STATUS_AWAITING_PAYMENT,
                        TicketBooking::STATUS_PAYMENT_PENDING,
                        TicketBooking::STATUS_PAID,
                    ]))
                    ->exists();
                if ($legacyConflict) {
                    DB::table('ticket_seat_holds')->where('ticket_booking_id', $booking->id)->delete();
                    $booking->forceFill([
                        'status' => TicketBooking::STATUS_BOOKING_REJECTED,
                        'admin_note' => "Kursi {$item->seat_number} sudah dipesan untuk jadwal tersebut.",
                        'user_notified_at' => null,
                    ])->save();

                    return false;
                }

                $holdData = [
                    'ticket_booking_id' => $booking->id,
                    'schedule_id' => $booking->schedule_id,
                    'studio_seat_id' => $item->studio_seat_id,
                    'ticket_booking_item_id' => $item->id,
                    'movie_slug' => $booking->movie_slug,
                    'show_date' => $booking->show_date->toDateString(),
                    'seat_number' => $item->seat_number,
                    'expires_at' => $now->copy()->addMinutes(config('movies.payment_hold_minutes')),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (! DB::table('ticket_seat_holds')->insertOrIgnore($holdData)) {
                    DB::table('ticket_seat_holds')->where('ticket_booking_id', $booking->id)->delete();
                    $booking->forceFill([
                        'status' => TicketBooking::STATUS_BOOKING_REJECTED,
                        'admin_note' => "Kursi {$item->seat_number} sudah dipesan untuk jadwal tersebut.",
                        'user_notified_at' => null,
                    ])->save();

                    return false;
                }
            }

            $booking->forceFill([
                'status' => TicketBooking::STATUS_AWAITING_PAYMENT,
                'payment_expires_at' => $now->copy()->addMinutes(config('movies.payment_hold_minutes')),
                'booking_approved_at' => $now,
                'admin_note' => null,
                'user_notified_at' => null,
            ])->save();

            return true;
        });
    }

    public function rejectBooking(TicketBooking $booking): void
    {
        DB::transaction(function () use ($booking): void {
            $booking = TicketBooking::query()->lockForUpdate()->findOrFail($booking->id);
            abort_unless(
                $booking->status === TicketBooking::STATUS_PENDING_REVIEW,
                409,
                'Pemesanan ini sudah diproses.',
            );

            $booking->forceFill([
                'status' => TicketBooking::STATUS_BOOKING_REJECTED,
                'admin_note' => 'Pemesanan ditolak oleh admin.',
                'user_notified_at' => null,
            ])->save();
        });
    }

    public function submitPaymentProof(TicketBooking $booking, string $proofPath): bool
    {
        return DB::transaction(function () use ($booking, $proofPath): bool {
            $booking = TicketBooking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($booking->status !== TicketBooking::STATUS_AWAITING_PAYMENT) {
                abort(409, 'Pemesanan tidak sedang menunggu pembayaran.');
            }

            if ($booking->payment_expires_at === null || $booking->payment_expires_at->isPast()) {
                $booking->forceFill([
                    'status' => TicketBooking::STATUS_EXPIRED,
                    'admin_note' => 'Waktu pembayaran telah habis.',
                    'user_notified_at' => null,
                ])->save();
                $booking->seatHolds()->delete();

                return false;
            }

            $holds = TicketSeatHold::query()
                ->where('ticket_booking_id', $booking->id)
                ->lockForUpdate()
                ->get();

            $expectedHoldCount = max(1, $booking->items()->count());
            if ($holds->count() !== $expectedHoldCount) {
                abort(409, 'Kursi sudah tidak ditahan untuk pemesanan ini.');
            }

            $booking->forceFill([
                'status' => TicketBooking::STATUS_PAYMENT_PENDING,
                'payment_proof_path' => $proofPath,
                'payment_submitted_at' => now(),
                'payment_expires_at' => null,
                'user_notified_at' => null,
            ])->save();

            TicketSeatHold::query()->where('ticket_booking_id', $booking->id)->update(['expires_at' => null]);

            return true;
        });
    }

    public function approvePayment(TicketBooking $booking): void
    {
        DB::transaction(function () use ($booking): void {
            $booking = TicketBooking::query()->lockForUpdate()->findOrFail($booking->id);
            abort_unless(
                $booking->status === TicketBooking::STATUS_PAYMENT_PENDING,
                409,
                'Pembayaran ini sudah diproses.',
            );

            $holds = TicketSeatHold::query()
                ->where('ticket_booking_id', $booking->id)
                ->lockForUpdate()
                ->get();
            abort_unless($holds->count() === max(1, $booking->items()->count()), 409, 'Kursi untuk pemesanan ini sudah tidak tersedia.');

            $booking->forceFill([
                'status' => TicketBooking::STATUS_PAID,
                'admin_note' => null,
                'user_notified_at' => null,
            ])->save();
            TicketSeatHold::query()->where('ticket_booking_id', $booking->id)->update(['expires_at' => null]);
        });
    }

    public function rejectPayment(TicketBooking $booking): void
    {
        DB::transaction(function () use ($booking): void {
            $booking = TicketBooking::query()->lockForUpdate()->findOrFail($booking->id);
            abort_unless(
                $booking->status === TicketBooking::STATUS_PAYMENT_PENDING,
                409,
                'Pembayaran ini sudah diproses.',
            );

            $booking->forceFill([
                'status' => TicketBooking::STATUS_PAYMENT_REJECTED,
                'admin_note' => 'Bukti pembayaran tidak sesuai. Silakan buat pemesanan baru.',
                'user_notified_at' => null,
            ])->save();
            $booking->seatHolds()->delete();
        });
    }
}
