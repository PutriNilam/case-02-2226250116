<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - MyTiket</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="auth-page">
    @include('landing.partials.navbar')
    @include('landing.partials.search-overlay')

    <main class="ticket-flow-main">
        <div class="ticket-flow-wrap payment-wrap">
            <a href="{{ route('akun.status') }}" class="booking-back">&larr; Kembali ke status pesanan</a>

            <section class="ticket-panel">
                <header class="ticket-movie-heading">
                    <div>
                        <span class="auth-eyebrow">PEMBAYARAN TIKET</span>
                        <h1>{{ $booking->movie_title }}</h1>
                        <p>{{ $booking->show_date->format('d/m/Y') }} · {{ $booking->starts_at }}–{{ $booking->ends_at }} · Kursi {{ $booking->items->pluck('seat_number')->join(', ') ?: $booking->seat_number }}</p>
                    </div>
                    <div class="ticket-price">
                        <span>Total pembayaran</span>
                        <strong>Rp {{ number_format($booking->amount, 0, ',', '.') }}</strong>
                    </div>
                </header>

                @if ($errors->any())
                    <div class="auth-alert alert-dismissible" role="alert">
                        <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
                        <strong>Bukti pembayaran belum terkirim.</strong>
                        <p>{{ $errors->first() }}</p>
                    </div>
                @endif

                <section class="virtual-account-card">
                    <span class="auth-eyebrow">TRANSFER BANK BCA</span>
                    <p>Nomor Virtual Account</p>
                    <strong>{{ $virtualAccount }}</strong>
                    <p class="payment-instruction">Transfer tepat sesuai total pembayaran. Kursi ditahan sampai <b>{{ $booking->payment_expires_at?->format('H:i') }} WIB</b>.</p>
                    <div class="payment-countdown" id="paymentCountdown" data-expires="{{ $booking->payment_expires_at?->timestamp }}">
                        Batas pembayaran sedang dihitung...
                    </div>
                </section>

                <form method="POST" action="{{ route('tiket.pembayaran.upload', $booking) }}" enctype="multipart/form-data" class="payment-proof-form">
                    @csrf
                    <label for="payment-proof">Unggah bukti transfer (JPG/JPEG, maksimal 5 MB)</label>
                    <input id="payment-proof" type="file" name="payment_proof" accept=".jpg,.jpeg,image/jpeg" required>
                    <p class="muted">Setelah dikirim, pembayaran akan berstatus menunggu verifikasi admin.</p>
                    <button class="btn btn-primary" type="submit" id="proofSubmitButton">Kirim Bukti Pembayaran</button>
                </form>
            </section>
        </div>
    </main>

    @include('landing.partials.footer')
    @include('landing.partials.ticket-booking-alert')
    <script>
        (function () {
            var timer = document.getElementById('paymentCountdown');
            var submit = document.getElementById('proofSubmitButton');
            var expiry = Number(timer.dataset.expires) * 1000;
            function update() {
                var seconds = Math.max(0, Math.floor((expiry - Date.now()) / 1000));
                if (seconds === 0) {
                    timer.textContent = 'Waktu pembayaran telah habis.';
                    submit.disabled = true;
                    return;
                }
                var minutes = Math.floor(seconds / 60);
                var remainder = seconds % 60;
                timer.textContent = 'Sisa waktu: ' + minutes + ':' + String(remainder).padStart(2, '0');
                window.setTimeout(update, 1000);
            }
            update();
            document.querySelector('.payment-proof-form').addEventListener('submit', function () {
                submit.disabled = true;
                submit.textContent = 'Mengirim bukti...';
            });
        })();
    </script>
    <script>window.MOVIES = [];</script>
    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
