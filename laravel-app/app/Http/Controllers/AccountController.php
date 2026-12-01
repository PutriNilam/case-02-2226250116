<?php

namespace App\Http\Controllers;

use App\Models\TicketBooking;
use App\Services\TicketBookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    /** Halaman status pendaftaran akun untuk user. */
    public function status(Request $request, TicketBookingService $bookingService): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.registrations');
        }

        $bookingService->expireDueHolds();
        $request->attributes->get('ticketBookingNotice')?->refresh();
        $user->load(['ticketBookings' => fn ($query) => $query->latest()]);
        $hasBookedTicket = $user->ticketBookings->contains(
            fn (TicketBooking $booking) => in_array($booking->status, [
                TicketBooking::STATUS_PENDING_REVIEW,
                TicketBooking::STATUS_AWAITING_PAYMENT,
                TicketBooking::STATUS_PAYMENT_PENDING,
                TicketBooking::STATUS_PAID,
            ], true),
        );
        $payments = $user->ticketBookings
            ->filter(fn (TicketBooking $booking) => $booking->payment_submitted_at !== null)
            ->values();

        return view('account.status', [
            'user' => $user,
            'hasBookedTicket' => $hasBookedTicket,
            'payments' => $payments,
            'cities' => config('locations.cities'),
        ]);
    }

    public function dismissRegistrationNotice(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isAdmin() && in_array($user->registration_status, ['approved', 'rejected'], true)) {
            $user->forceFill(['status_notified_at' => now()])->save();
        }

        return back();
    }
}
