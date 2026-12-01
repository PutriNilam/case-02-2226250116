<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kursi - MyTiket</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="auth-page">
    @include('landing.partials.navbar')
    @include('landing.partials.search-overlay')

    <main class="ticket-flow-main">
        <div class="ticket-flow-wrap">
            <a href="{{ route('home') }}#now-showing" class="booking-back">&larr; Kembali ke film</a>

            <section class="ticket-panel">
                <header class="ticket-movie-heading">
                    <div>
                        <span class="auth-eyebrow">PEMESANAN TIKET</span>
                        <h1>{{ $movie['title'] }}</h1>
                        <p>{{ $movie['genre'] }} <span aria-hidden="true">·</span> {{ $movie['duration_minutes'] }} menit</p>
                    </div>
                    <div class="ticket-price">
                        <span>Harga per kursi</span>
                        <strong>Rp {{ number_format($movie['price'], 0, ',', '.') }}</strong>
                    </div>
                </header>

                @if (session('status'))
                    <div class="admin-notice" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="auth-alert" role="alert">
                        <strong>Pemesanan belum terkirim.</strong>
                        <p>{{ $errors->first() }}</p>
                    </div>
                @endif

                <form method="GET" action="{{ route('tiket.pesan', $movie['slug']) }}" class="schedule-selector">
                    <label for="show-date">Pilih tanggal</label>
                    <select id="show-date" name="date" onchange="this.form.submit()">
                        @foreach ($dates as $date)
                            <option value="{{ $date->toDateString() }}" @selected($showDate === $date->toDateString())>
                                {{ $date->format('d/m/Y') }}
                            </option>
                        @endforeach
                    </select>
                    <span class="schedule-time">Jadwal film: {{ $startTime }}–{{ $endTime }}</span>
                </form>

                <div class="screen-label">LAYAR BIOSKOP</div>

                <form method="POST" action="{{ route('tiket.pesan.store', $movie['slug']) }}" id="seatBookingForm">
                    @csrf
                    <input type="hidden" name="show_date" value="{{ $showDate }}">
                    <p class="seat-availability"><strong>{{ $availableSeatCount }} dari {{ $seatCount }} kursi</strong> belum terjual untuk jadwal ini.</p>
                    <div class="seat-map" role="radiogroup" aria-label="Pilih satu kursi">
                        @foreach (range(1, $seatCount) as $number)
                            @php
                                $seatNumber = 'A'.$number;
                                $isPaid = in_array($seatNumber, $paidSeats, true);
                            @endphp
                            <label class="seat-option {{ $isPaid ? 'seat-sold' : '' }}">
                                <input type="radio" name="seat_number" value="{{ $seatNumber }}"
                                       @checked(old('seat_number') === $seatNumber)
                                       @disabled($isPaid)>
                                <span>{{ $seatNumber }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="seat-legend">
                        <span><i class="legend-seat legend-available"></i> Putih: belum terjual</span>
                        <span><i class="legend-seat legend-sold"></i> Abu-abu: sudah dibayar</span>
                    </div>

                    <p class="seat-review-note">Kursi putih dikirim sebagai permintaan. Admin akan mengecek ulang ketersediaan sebelum menyetujui.</p>

                    <footer class="seat-submit-row">
                        <div>
                            <span>Kursi dipilih</span>
                            <strong id="selectedSeat">Belum dipilih</strong>
                        </div>
                        <button class="btn btn-primary" type="submit" id="seatSubmitButton">
                            Kirim Permintaan
                        </button>
                    </footer>
                </form>
            </section>
        </div>
    </main>

    @include('landing.partials.footer')
    @include('landing.partials.ticket-booking-alert')
    <script>
        (function () {
            var form = document.getElementById('seatBookingForm');
            var selected = document.getElementById('selectedSeat');
            var button = document.getElementById('seatSubmitButton');
            form.addEventListener('change', function (event) {
                if (event.target.name === 'seat_number') {
                    selected.textContent = event.target.value;
                    button.disabled = true;
                    button.textContent = 'Mengirim ke admin...';
                    window.setTimeout(function () { form.requestSubmit(); }, 250);
                }
            });
            form.addEventListener('submit', function () {
                button.disabled = true;
                button.textContent = 'Mengirim ke admin...';
            });
        })();
    </script>
    <script>window.MOVIES = [];</script>
    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
