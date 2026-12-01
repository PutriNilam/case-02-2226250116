<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Akun - MyTiket</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="auth-page">

    @include('landing.partials.navbar')
    @include('landing.partials.search-overlay')
    @include('landing.partials.ticket-booking-alert')

    <main class="auth-main">
        <div class="account-status-wrap">
            @if ($bookingSuccessNotice)
                <section class="panel status-panel booking-success-panel" role="status" aria-live="polite"
                         data-booking-success-auto-dismiss
                         data-booking-success-approved-at="{{ $bookingSuccessNotice->booking_approved_at->getTimestamp() * 1000 }}">
                    <button type="button" class="booking-success-close" data-booking-success-close
                            aria-label="Tutup pemberitahuan">&times;</button>
                    <span class="auth-eyebrow">PESANAN TIKET</span>
                    <h1>Tiket Anda Berhasil Dipesan</h1>
                    <p>Rincian dan status pesanan tiket Anda dapat dilihat pada riwayat di bawah.</p>
                </section>
            @endif

            <a class="btn btn-primary" href="{{ route('home') }}">Kembali</a>

            <section class="panel account-bookings" id="riwayat-pemesanan">
                <div class="account-bookings-heading">
                    <span class="auth-eyebrow">PESANAN SAYA</span>
                    <h2>Riwayat pemesanan tiket</h2>
                </div>

                @forelse ($user->ticketBookings as $booking)
                    @php
                        [$bookingLabel, $bookingClass, $bookingMessage] = match ($booking->status) {
                            'pending_review' => ['Menunggu persetujuan', 'badge-pending', 'Admin sedang memeriksa ketersediaan kursi.'],
                            'awaiting_payment' => ['Menunggu pembayaran', 'badge-pending', 'Selesaikan pembayaran sebelum '.($booking->payment_expires_at?->format('H:i') ?? 'batas waktu').' WIB.'],
                            'payment_pending' => ['Pembayaran diverifikasi', 'badge-pending', 'Bukti pembayaran sedang diperiksa oleh admin.'],
                            'paid' => ['Tiket terkonfirmasi', 'badge-approved', 'Pembayaran berhasil. Tunjukkan nomor pesanan ini saat masuk.'],
                            'booking_rejected' => ['Pemesanan tidak disetujui', 'badge-rejected', $booking->admin_note ?: 'Kursi sudah dipesan untuk jadwal tersebut.'],
                            'payment_rejected' => ['Pembayaran tidak disetujui', 'badge-rejected', $booking->admin_note ?: 'Bukti pembayaran tidak sesuai.'],
                            default => ['Waktu pembayaran habis', 'badge-rejected', 'Silakan ajukan pemesanan kursi kembali.'],
                        };
                    @endphp
                    <article class="account-booking-card" id="booking-{{ $booking->id }}">
                        <div class="account-booking-main">
                            <div>
                                <span class="account-booking-movie">{{ $booking->movie_title }}</span>
                                <p>{{ $booking->show_date->format('d M Y') }} · {{ $booking->starts_at }}–{{ $booking->ends_at }} · Kursi {{ $booking->items->pluck('seat_number')->join(', ') ?: $booking->seat_number }}</p>
                                <p class="booking-order-time">
                                    Waktu pemesanan:
                                    <time datetime="{{ $booking->created_at->toIso8601String() }}">{{ $booking->created_at->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</time>
                                </p>
                                <p class="booking-status-message">{{ $bookingMessage }}</p>
                            </div>
                            <div class="account-booking-meta">
                                <strong>Rp {{ number_format($booking->amount, 0, ',', '.') }}</strong>
                                <span class="badge {{ $bookingClass }}">{{ $bookingLabel }}</span>
                            </div>
                        </div>
                        @if ($booking->status === 'awaiting_payment')
                            <div class="account-booking-actions">
                                <a class="btn btn-primary" href="{{ route('tiket.pembayaran', $booking) }}">Lanjutkan Pembayaran</a>
                            </div>
                        @elseif (in_array($booking->status, ['booking_rejected', 'payment_rejected', 'expired'], true))
                            <div class="account-booking-actions">
                                <a class="booking-alert-link" href="{{ route('tiket.pesan', $booking->movie_slug) }}">Pesan kursi lagi</a>
                            </div>
                        @endif
                    </article>
                @empty
                    <p class="muted">Belum ada riwayat pemesanan tiket.</p>
                @endforelse
            </section>

            <section class="panel account-bookings" id="riwayat-pembayaran">
                <div class="account-bookings-heading">
                    <span class="auth-eyebrow">PEMBAYARAN SAYA</span>
                    <h2>Riwayat pembayaran</h2>
                </div>

                @forelse ($payments as $payment)
                    @php
                        [$paymentLabel, $paymentClass, $paymentMessage] = match ($payment->status) {
                            'payment_pending' => ['Menunggu verifikasi', 'badge-pending', 'Bukti pembayaran sedang diperiksa oleh admin.'],
                            'paid' => ['Pembayaran berhasil', 'badge-approved', 'Pembayaran telah disetujui dan tiket terkonfirmasi.'],
                            'payment_rejected' => ['Tidak disetujui', 'badge-rejected', $payment->admin_note ?: 'Bukti pembayaran tidak sesuai.'],
                            default => ['Dikirim', 'badge-pending', 'Bukti pembayaran telah dikirim.'],
                        };
                    @endphp
                    <article class="account-booking-card" id="payment-{{ $payment->id }}">
                        <div class="account-booking-main">
                            <div>
                                <span class="account-booking-movie">{{ $payment->movie_title }}</span>
                                <p>{{ $payment->show_date->format('d M Y') }} · {{ $payment->starts_at }}–{{ $payment->ends_at }} · Kursi {{ $payment->items->pluck('seat_number')->join(', ') ?: $payment->seat_number }}</p>
                                <p class="booking-status-message">
                                    Dikirim {{ $payment->payment_submitted_at?->format('d M Y, H:i') }} · {{ $paymentMessage }}
                                </p>
                            </div>
                            <div class="account-booking-meta">
                                <strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
                                <span class="badge {{ $paymentClass }}">{{ $paymentLabel }}</span>
                            </div>
                        </div>
                        @if ($payment->status === 'paid')
                            @if ($payment->items->isNotEmpty())
                                @foreach ($payment->items as $item)
                                    <details class="e-ticket-disclosure">
                                        <summary>Lihat e-ticket · Kursi {{ $item->seat_number }}</summary>
                                        @include('tickets.partials.e-ticket', ['booking' => $payment, 'item' => $item])
                                    </details>
                                @endforeach
                            @else
                                <details class="e-ticket-disclosure">
                                    <summary>Lihat e-ticket</summary>
                                    @include('tickets.partials.e-ticket', ['booking' => $payment])
                                </details>
                            @endif
                        @endif
                    </article>
                @empty
                    <p class="muted">Belum ada riwayat pembayaran.</p>
                @endforelse
            </section>
        </div>
    </main>

    @include('landing.partials.footer')
    @include('landing.partials.registration-alert')

    <script>window.MOVIES = [];</script>
    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
