<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Menunggu Persetujuan - MyTiket</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="auth-page">
    @include('landing.partials.navbar')
    @include('landing.partials.search-overlay')

    <main class="ticket-flow-main">
        <div class="ticket-flow-wrap booking-pending-wrap">
            <section id="ticketBookingAlert" class="ticket-panel booking-pending-panel" role="status">
                <button type="button" class="booking-pending-close" onclick="this.parentElement.remove()"
                        aria-label="Tutup notifikasi">&times;</button>
                <span class="badge badge-pending">Menunggu persetujuan admin</span>
                <h1>Pesanan Sedang Menunggu Persetujuan</h1>
                <p class="booking-pending-message">
                    Permintaan kursi berhasil dikirim. Admin sedang memeriksa ketersediaan kursi untuk jadwal ini.
                </p>

                <dl class="booking-pending-details">
                    <div>
                        <dt>Film</dt>
                        <dd>{{ $booking->movie_title }}</dd>
                    </div>
                    <div>
                        <dt>Tanggal dan jadwal</dt>
                        <dd>{{ $booking->show_date->format('d M Y') }} · {{ $booking->starts_at }}–{{ $booking->ends_at }}</dd>
                    </div>
                    <div>
                        <dt>Kursi</dt>
                        <dd>{{ $booking->items->pluck('seat_number')->join(', ') ?: $booking->seat_number }}</dd>
                    </div>
                    @if ($booking->items->isNotEmpty())
                        <div>
                            <dt>Penumpang</dt>
                            <dd>{{ $booking->items->pluck('passenger_name')->join(', ') }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt>Total</dt>
                        <dd>Rp {{ number_format($booking->amount, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <a class="btn btn-primary" href="{{ route('home') }}">Kembali ke Beranda</a>
            </section>
        </div>
    </main>

    @include('landing.partials.footer')

    <script>window.MOVIES = [];</script>
    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
