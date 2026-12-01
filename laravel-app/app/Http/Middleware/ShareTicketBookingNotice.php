<?php

namespace App\Http\Middleware;

use App\Models\TicketBooking;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ShareTicketBookingNotice
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $booking = null;

        if ($user && ! $user->isAdmin()) {
            $booking = $user->ticketBookings()
                ->whereNull('user_notified_at')
                ->whereIn('status', [
                    TicketBooking::STATUS_PENDING_REVIEW,
                    TicketBooking::STATUS_AWAITING_PAYMENT,
                    TicketBooking::STATUS_PAYMENT_PENDING,
                    TicketBooking::STATUS_PAID,
                    TicketBooking::STATUS_BOOKING_REJECTED,
                    TicketBooking::STATUS_PAYMENT_REJECTED,
                    TicketBooking::STATUS_EXPIRED,
                ])
                ->latest()
                ->first();

            if ($booking) {
                $request->attributes->set('ticketBookingNotice', $booking);
            }
        }

        $response = $next($request);

        if ($booking && $request->isMethod('GET') && $response->isSuccessful()
            && str_contains((string) $response->getContent(), 'id="ticketBookingAlert"')) {
            $booking->forceFill(['user_notified_at' => now()])->saveQuietly();
        }

        return $response;
    }
}
