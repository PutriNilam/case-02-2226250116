<?php

namespace App\Services;

use App\Models\TicketBooking;
use App\Models\TicketSeatHold;
use Illuminate\Support\Facades\DB;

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

    public function approveBooking(TicketBooking $booking): bool
    {
        $this->expireDueHolds($booking->movie_slug, $booking->show_date->toDateString());

        return DB::transaction(function () use ($booking): bool {
            $booking = TicketBooking::query()->lockForUpdate()->findOrFail($booking->id);
            abort_unless(
                $booking->status === TicketBooking::STATUS_PENDING_REVIEW,
                409,
                'Pemesanan ini sudah diproses.',
            );

            $now = now();
            $holdData = [
                'ticket_booking_id' => $booking->id,
                'movie_slug' => $booking->movie_slug,
                'show_date' => $booking->show_date->toDateString(),
                'seat_number' => $booking->seat_number,
                'expires_at' => $now->copy()->addMinutes(config('movies.payment_hold_minutes')),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (! DB::table('ticket_seat_holds')->insertOrIgnore($holdData)) {
                $booking->forceFill([
                    'status' => TicketBooking::STATUS_BOOKING_REJECTED,
                    'admin_note' => 'Kursi ini sudah dipesan untuk jadwal tersebut.',
                    'user_notified_at' => null,
                ])->save();

                return false;
            }

            $booking->forceFill([
                'status' => TicketBooking::STATUS_AWAITING_PAYMENT,
                'payment_expires_at' => $holdData['expires_at'],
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
                $booking->seatHold()->delete();

                return false;
            }

            $hold = TicketSeatHold::query()
                ->where('ticket_booking_id', $booking->id)
                ->lockForUpdate()
                ->first();

            if (! $hold) {
                abort(409, 'Kursi sudah tidak ditahan untuk pemesanan ini.');
            }

            $booking->forceFill([
                'status' => TicketBooking::STATUS_PAYMENT_PENDING,
                'payment_proof_path' => $proofPath,
                'payment_submitted_at' => now(),
                'payment_expires_at' => null,
                'user_notified_at' => null,
            ])->save();

            $hold->forceFill(['expires_at' => null])->save();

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

            $hold = TicketSeatHold::query()
                ->where('ticket_booking_id', $booking->id)
                ->lockForUpdate()
                ->first();
            abort_unless($hold, 409, 'Kursi untuk pemesanan ini sudah tidak tersedia.');

            $booking->forceFill([
                'status' => TicketBooking::STATUS_PAID,
                'admin_note' => null,
                'user_notified_at' => null,
            ])->save();
            $hold->forceFill(['expires_at' => null])->save();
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
            $booking->seatHold()->delete();
        });
    }
}
