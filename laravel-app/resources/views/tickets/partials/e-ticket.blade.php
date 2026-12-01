@php
    $ticketCode = 'MT'.str_pad((string) $booking->id, 8, '0', STR_PAD_LEFT)
        .(isset($item) ? str_pad((string) $item->id, 4, '0', STR_PAD_LEFT) : '');
    $code39Patterns = [
        '*' => 0x094,
        '0' => 0x034,
        '1' => 0x121,
        '2' => 0x061,
        '3' => 0x160,
        '4' => 0x031,
        '5' => 0x130,
        '6' => 0x070,
        '7' => 0x025,
        '8' => 0x124,
        '9' => 0x064,
        'M' => 0x142,
        'T' => 0x016,
    ];
    $barcodeBars = [];
    $barcodePosition = 8;

    foreach (str_split('*'.$ticketCode.'*') as $character) {
        for ($index = 0; $index < 9; $index++) {
            $barWidth = ($code39Patterns[$character] & (1 << (8 - $index))) !== 0 ? 3 : 1;

            if ($index % 2 === 0) {
                $barcodeBars[] = ['x' => $barcodePosition, 'width' => $barWidth];
            }

            $barcodePosition += $barWidth;
        }

        $barcodePosition++;
    }

    $barcodeWidth = $barcodePosition + 8;
@endphp

<section class="e-ticket" aria-label="E-ticket {{ $ticketCode }}">
    @if ($booking->schedule_changed_at)
        <p class="e-ticket-schedule-warning" role="alert">
            Perhatian: jadwal film berubah pada {{ $booking->schedule_changed_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB. Periksa tanggal dan waktu terbaru di tiket ini.
        </p>
    @endif
    <header class="e-ticket-heading">
        <span>E-TICKET</span>
        <strong>{{ $ticketCode }}</strong>
    </header>

    <div class="e-ticket-details">
        <div>
            <span>Film</span>
            <strong>{{ $booking->movie_title }}</strong>
        </div>
        <div>
            <span>Tanggal</span>
            <strong>{{ $booking->show_date->format('d M Y') }}</strong>
        </div>
        <div>
            <span>Waktu</span>
            <strong>{{ $booking->starts_at }}–{{ $booking->ends_at }}</strong>
        </div>
        <div>
            <span>Kursi</span>
            <strong>{{ $item->seat_number ?? $booking->seat_number }}</strong>
        </div>
        @if (isset($item))
            <div>
                <span>Penumpang</span>
                <strong>{{ $item->passenger_name }}</strong>
            </div>
        @endif
    </div>

    <svg class="e-ticket-barcode" xmlns="http://www.w3.org/2000/svg"
         viewBox="0 0 {{ $barcodeWidth }} 56" role="img"
         aria-label="Barcode e-ticket {{ $ticketCode }}">
        <rect width="{{ $barcodeWidth }}" height="56" fill="#fff" />
        @foreach ($barcodeBars as $bar)
            <rect x="{{ $bar['x'] }}" y="2" width="{{ $bar['width'] }}" height="48" fill="#111827" />
        @endforeach
        <text x="{{ $barcodeWidth / 2 }}" y="55" text-anchor="middle" font-family="monospace" font-size="4">
            {{ $ticketCode }}
        </text>
    </svg>

    <p class="e-ticket-message">Pembayaran berhasil. Selamat menikmati film!</p>
</section>
