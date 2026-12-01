<?php

namespace App\Http\Controllers;

use App\Models\TicketBooking;
use App\Services\TicketBookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AdminTicketController extends Controller
{
    public function bookings(TicketBookingService $bookingService): View
    {
        $bookingService->expireDueHolds();

        return view('admin.bookings', [
            'bookings' => TicketBooking::query()
                ->with('user')
                ->where('status', TicketBooking::STATUS_PENDING_REVIEW)
                ->latest()
                ->paginate(20),
            'pendingPayments' => TicketBooking::query()
                ->where('status', TicketBooking::STATUS_PAYMENT_PENDING)
                ->count(),
        ]);
    }

    public function approveBooking(TicketBooking $booking, TicketBookingService $bookingService): RedirectResponse
    {
        $approved = $bookingService->approveBooking($booking);

        return back()->with(
            'status',
            $approved
                ? "Pemesanan kursi {$booking->seat_number} disetujui. User memiliki 15 menit untuk membayar."
                : "Pemesanan {$booking->seat_number} ditolak karena kursi sudah dipesan.",
        );
    }

    public function rejectBooking(TicketBooking $booking, TicketBookingService $bookingService): RedirectResponse
    {
        $bookingService->rejectBooking($booking);

        return back()->with('status', "Pemesanan {$booking->seat_number} ditolak.");
    }

    public function payments(TicketBookingService $bookingService): View
    {
        $bookingService->expireDueHolds();

        return view('admin.payments', [
            'bookings' => TicketBooking::query()
                ->with('user')
                ->where('status', TicketBooking::STATUS_PAYMENT_PENDING)
                ->latest('payment_submitted_at')
                ->paginate(20),
        ]);
    }

    public function paymentProof(TicketBooking $booking): Response
    {
        abort_unless(
            $booking->status === TicketBooking::STATUS_PAYMENT_PENDING
            && $booking->payment_proof_path
            && Storage::disk('local')->exists($booking->payment_proof_path),
            404,
        );

        return Storage::disk('local')->response($booking->payment_proof_path);
    }

    public function approvePayment(TicketBooking $booking, TicketBookingService $bookingService): RedirectResponse
    {
        $bookingService->approvePayment($booking);

        return back()->with('status', "Pembayaran {$booking->movie_title} untuk kursi {$booking->seat_number} disetujui.");
    }

    public function rejectPayment(TicketBooking $booking, TicketBookingService $bookingService): RedirectResponse
    {
        $bookingService->rejectPayment($booking);

        return back()->with('status', "Pembayaran {$booking->movie_title} ditolak dan kursi dilepas.");
    }
}
