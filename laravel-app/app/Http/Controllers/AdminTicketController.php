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
                ->with(['user', 'items'])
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
        $booking->load('items');
        $seats = $booking->items->pluck('seat_number')->join(', ') ?: $booking->seat_number;

        return back()->with(
            'status',
            $approved
                ? "Pemesanan kursi {$seats} disetujui. User memiliki 15 menit untuk membayar."
                : "Pemesanan kursi {$seats} ditolak karena kursi sudah dipesan.",
        );
    }

    public function rejectBooking(TicketBooking $booking, TicketBookingService $bookingService): RedirectResponse
    {
        $bookingService->rejectBooking($booking);
        $booking->load('items');
        $seats = $booking->items->pluck('seat_number')->join(', ') ?: $booking->seat_number;

        return back()->with('status', "Pemesanan {$seats} ditolak.");
    }

    public function payments(TicketBookingService $bookingService): View
    {
        $bookingService->expireDueHolds();

        return view('admin.payments', [
            'bookings' => TicketBooking::query()
                ->with(['user', 'items'])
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
        $booking->load('items');
        $seats = $booking->items->pluck('seat_number')->join(', ') ?: $booking->seat_number;

        return back()->with('status', "Pembayaran {$booking->movie_title} untuk kursi {$seats} disetujui.");
    }

    public function rejectPayment(TicketBooking $booking, TicketBookingService $bookingService): RedirectResponse
    {
        $bookingService->rejectPayment($booking);
        $booking->load('items');
        $seats = $booking->items->pluck('seat_number')->join(', ') ?: $booking->seat_number;

        return back()->with('status', "Pembayaran {$booking->movie_title} untuk kursi {$seats} ditolak dan kursi dilepas.");
    }
}
