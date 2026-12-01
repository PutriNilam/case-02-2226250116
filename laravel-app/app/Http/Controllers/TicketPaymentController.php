<?php

namespace App\Http\Controllers;

use App\Models\TicketBooking;
use App\Services\TicketBookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class TicketPaymentController extends Controller
{
    public function show(Request $request, TicketBooking $booking, TicketBookingService $bookingService): View|RedirectResponse
    {
        $this->authorizeOwner($request, $booking);
        $bookingService->expireDueHolds($booking->movie_slug, $booking->show_date->toDateString());
        $booking->refresh();

        if ($booking->status === TicketBooking::STATUS_EXPIRED) {
            return redirect()->route('akun.status')->with('status', 'Waktu pembayaran telah habis. Silakan pesan kursi kembali.');
        }

        abort_unless($booking->status === TicketBooking::STATUS_AWAITING_PAYMENT, 409, 'Pemesanan ini belum dapat dibayar.');
        $booking->load('items');

        return view('tickets.payment', [
            'booking' => $booking,
            'cities' => config('locations.cities'),
            'virtualAccount' => config('movies.bca_virtual_account'),
        ]);
    }

    public function upload(Request $request, TicketBooking $booking, TicketBookingService $bookingService): RedirectResponse
    {
        $this->authorizeOwner($request, $booking);

        $validated = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg', 'max:5120'],
        ], [
            'payment_proof.required' => 'Unggah bukti transfer terlebih dahulu.',
            'payment_proof.image' => 'Bukti harus berupa gambar.',
            'payment_proof.mimes' => 'Format bukti pembayaran harus JPG atau JPEG.',
            'payment_proof.max' => 'Ukuran bukti pembayaran maksimal 5 MB.',
        ]);

        $bookingService->expireDueHolds($booking->movie_slug, $booking->show_date->toDateString());
        $booking->refresh();

        if ($booking->status === TicketBooking::STATUS_EXPIRED) {
            return redirect()->route('akun.status')->with('status', 'Waktu pembayaran telah habis. Silakan pesan kursi kembali.');
        }

        abort_unless($booking->status === TicketBooking::STATUS_AWAITING_PAYMENT, 409, 'Pemesanan ini tidak sedang menunggu pembayaran.');

        $proofPath = Storage::disk('local')->putFile('payment-proofs', $validated['payment_proof']);

        if (! is_string($proofPath)) {
            throw new RuntimeException('Bukti pembayaran gagal disimpan.');
        }

        if (! $bookingService->submitPaymentProof($booking, $proofPath)) {
            Storage::disk('local')->delete($proofPath);

            return redirect()->route('akun.status')->with('status', 'Waktu pembayaran telah habis. Silakan pesan kursi kembali.');
        }

        return redirect()->route('akun.status')
            ->with('status', 'Bukti pembayaran terkirim dan sedang menunggu verifikasi admin.');
    }

    private function authorizeOwner(Request $request, TicketBooking $booking): void
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
    }
}
