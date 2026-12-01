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
                        <h1>{{ $movie->title }}</h1>
                        <p>{{ $movie->genre }} · {{ $movie->duration_minutes }} menit</p>
                    </div>
                    <div class="ticket-price">
                        <span>Harga per kursi</span>
                        <strong>Rp {{ number_format($movie->price, 0, ',', '.') }}</strong>
                    </div>
                </header>

                @if (session('status'))
                    <div class="admin-notice alert-dismissible" role="status">
                        {{ session('status') }}
                        <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="auth-alert alert-dismissible" role="alert">
                        <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
                        <strong>Pemesanan belum terkirim.</strong>
                        <p>{{ $errors->first() }}</p>
                    </div>
                @endif

                @if ($schedules->isEmpty())
                    <div class="empty-state">
                        <strong>Belum ada jadwal pemutaran</strong>
                        <p>Silakan kembali lagi setelah admin menambahkan jadwal untuk film ini.</p>
                    </div>
                @else
                    <form method="GET" action="{{ route('tiket.pesan', $movie->slug) }}" class="schedule-selector">
                        <label for="schedule-id">Pilih jadwal</label>
                        <select id="schedule-id" name="schedule_id" onchange="this.form.submit()">
                            @foreach ($schedules as $option)
                                <option value="{{ $option->id }}" @selected($schedule?->id === $option->id)>
                                    {{ $option->show_date->format('d/m/Y') }} · {{ $option->starts_at }}–{{ $option->ends_at }} · {{ $option->studio->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    @if ($schedule)
                        <div class="screen-label">LAYAR BIOSKOP</div>
                        @php($selectedSeats = collect(old('seat_numbers', [])))
                        <form method="POST" action="{{ route('tiket.pesan.store', $movie->slug) }}" id="seatBookingForm">
                            @csrf
                            <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                            <p class="seat-availability"><strong>{{ $schedule->studio->seats->count() - count($unavailableSeatIds) }} dari {{ $schedule->studio->seats->count() }} kursi</strong> tersedia untuk jadwal ini. Maksimal 10 kursi per pesanan.</p>
                            <div class="seat-map" role="group" aria-label="Pilih satu sampai sepuluh kursi">
                                @foreach ($schedule->studio->seats as $seat)
                                    @php($isUnavailable = isset($unavailableSeatIds[$seat->id]))
                                    <label class="seat-option {{ $isUnavailable ? 'seat-sold' : '' }}">
                                        <input type="checkbox" name="seat_numbers[]" value="{{ $seat->seat_number }}"
                                               @checked($selectedSeats->contains($seat->seat_number))
                                               @disabled($isUnavailable)>
                                        <span>{{ $seat->seat_number }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="seat-legend">
                                <span><i class="legend-seat legend-available"></i> Putih: tersedia</span>
                                <span><i class="legend-seat legend-sold"></i> Abu-abu: sudah dipesan</span>
                            </div>

                            <section class="passenger-fields" aria-labelledby="passenger-heading">
                                <h2 id="passenger-heading">Data setiap pembeli</h2>
                                <p>Isi nama dan email pembeli untuk setiap kursi yang dipilih.</p>
                                @foreach ($schedule->studio->seats as $seat)
                                    <fieldset class="passenger-fieldset" data-passenger-seat="{{ $seat->seat_number }}" @if (!$selectedSeats->contains($seat->seat_number)) hidden @endif>
                                        <legend>Kursi {{ $seat->seat_number }}</legend>
                                        <label>
                                            <span>Nama pembeli</span>
                                            <input type="text" name="passengers[{{ $seat->seat_number }}][name]"
                                                   value="{{ old('passengers.'.$seat->seat_number.'.name') }}" maxlength="255">
                                        </label>
                                        <label>
                                            <span>Email pembeli</span>
                                            <input type="email" name="passengers[{{ $seat->seat_number }}][email]"
                                                   value="{{ old('passengers.'.$seat->seat_number.'.email') }}" maxlength="255">
                                        </label>
                                    </fieldset>
                                @endforeach
                            </section>

                            <p class="seat-review-note">Permintaan akan dikirim ke admin setelah data pembeli lengkap. Admin memeriksa ketersediaan sebelum menyetujui.</p>

                            <footer class="seat-submit-row">
                                <div>
                                    <span>Kursi dipilih</span>
                                    <strong id="selectedSeat">Belum dipilih</strong>
                                    <span id="bookingTotal">Total: Rp 0</span>
                                </div>
                                <button class="btn btn-primary" type="submit" id="seatSubmitButton" @disabled($selectedSeats->isEmpty())>
                                    Kirim Permintaan
                                </button>
                            </footer>
                        </form>
                    @endif
                @endif
            </section>
        </div>
    </main>

    @include('landing.partials.footer')
    @include('landing.partials.ticket-booking-alert')
    <script>
        (function () {
            var form = document.getElementById('seatBookingForm');
            if (!form) return;

            var selected = document.getElementById('selectedSeat');
            var total = document.getElementById('bookingTotal');
            var button = document.getElementById('seatSubmitButton');
            var price = {{ $movie->price }};
            var checkboxes = Array.prototype.slice.call(form.querySelectorAll('input[name="seat_numbers[]"]'));
            var passengerFields = Array.prototype.slice.call(form.querySelectorAll('[data-passenger-seat]'));

            function updateSelection() {
                var checked = checkboxes.filter(function (checkbox) { return checkbox.checked; });
                if (checked.length > 10) {
                    checked[checked.length - 1].checked = false;
                    checked.pop();
                    window.alert('Maksimal 10 kursi dalam satu pesanan.');
                }
                var selectedNumbers = checked.map(function (checkbox) { return checkbox.value; });
                selected.textContent = selectedNumbers.length ? selectedNumbers.join(', ') : 'Belum dipilih';
                total.textContent = 'Total: Rp ' + new Intl.NumberFormat('id-ID').format(price * selectedNumbers.length);
                button.disabled = selectedNumbers.length === 0;
                passengerFields.forEach(function (fieldset) {
                    var isSelected = selectedNumbers.indexOf(fieldset.dataset.passengerSeat) !== -1;
                    fieldset.hidden = !isSelected;
                    fieldset.querySelectorAll('input').forEach(function (input) {
                        input.required = isSelected;
                        input.disabled = !isSelected;
                    });
                });
            }

            checkboxes.forEach(function (checkbox) { checkbox.addEventListener('change', updateSelection); });
            form.addEventListener('submit', function () {
                button.disabled = true;
                button.textContent = 'Mengirim ke admin...';
            });
            updateSelection();
        })();
    </script>
    <script>window.MOVIES = [];</script>
    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
