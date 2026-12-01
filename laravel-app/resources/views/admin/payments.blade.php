<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - MyTiket</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-page">
    <main class="admin-main">
        <div class="admin-wrap">
            <header class="admin-hero">
                <div class="admin-hero-copy">
                    <a href="{{ route('home') }}" class="admin-brand" aria-label="MyTiket">
                        <img src="{{ asset('images/logo.png') }}" alt="">
                        <span>My<span>Tiket</span></span>
                    </a>
                    <span class="admin-eyebrow">DASHBOARD ADMIN</span>
                    <h1>Verifikasi pembayaran</h1>
                    <p>Periksa bukti transfer user, lalu setujui pembayaran atau tolak jika bukti tidak sesuai.</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-logout">Logout <span aria-hidden="true">&rarr;</span></button>
                </form>
            </header>

            @include('admin.partials.navigation', ['active' => 'payments'])

            @if (session('status'))
                <div class="admin-notice alert-dismissible" role="status">
                    {{ session('status') }}
                    <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
                </div>
            @endif

            <section class="admin-records">
                <div class="records-heading">
                    <span class="admin-eyebrow">ANTRIAN PEMBAYARAN</span>
                    <h2>Bukti pembayaran menunggu verifikasi</h2>
                    <p>Bukti hanya dapat diakses dari dashboard admin.</p>
                </div>

                <div class="panel table-panel">
                    @if ($bookings->isEmpty())
                        <div class="empty-state">
                            <span class="empty-mark" aria-hidden="true">✓</span>
                            <strong>Tidak ada pembayaran untuk diperiksa</strong>
                            <p>Bukti yang dikirim user akan muncul di sini.</p>
                        </div>
                    @else
                        <div class="table-scroll">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Detail tiket</th>
                                        <th>Total</th>
                                        <th>Bukti transfer</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bookings as $booking)
                                        <tr>
                                            <td data-label="User">
                                                <span class="user-name">{{ $booking->user->name }}</span>
                                                <small class="table-subtext">{{ $booking->user->email }}</small>
                                            </td>
                                            <td data-label="Detail tiket">
                                                <span class="user-name">{{ $booking->movie_title }} · {{ $booking->items->pluck('seat_number')->join(', ') ?: $booking->seat_number }}</span>
                                                <small class="table-subtext">{{ $booking->show_date->format('d/m/Y') }} · {{ $booking->starts_at }}–{{ $booking->ends_at }}</small>
                                                @foreach ($booking->items as $item)
                                                    <small class="table-subtext">{{ $item->seat_number }}: {{ $item->passenger_name }} · {{ $item->passenger_email }}</small>
                                                @endforeach
                                            </td>
                                            <td data-label="Total">Rp {{ number_format($booking->amount, 0, ',', '.') }}</td>
                                            <td data-label="Bukti transfer">
                                                <a class="proof-link" href="{{ route('admin.payments.proof', $booking) }}" target="_blank" rel="noopener">Lihat JPG</a>
                                                <small class="table-subtext">{{ $booking->payment_submitted_at?->format('d/m/Y H:i') }}</small>
                                            </td>
                                            <td data-label="Aksi" class="actions">
                                                <form method="POST" action="{{ route('admin.payments.approve', $booking) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-sm btn-approve">Setujui</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.payments.reject', $booking) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-sm btn-reject">Tolak</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($bookings->hasPages())
                            <div class="pager">
                                @if ($bookings->previousPageUrl())
                                    <a href="{{ $bookings->previousPageUrl() }}">&larr; Sebelumnya</a>
                                @endif
                                <span>Halaman {{ $bookings->currentPage() }} dari {{ $bookings->lastPage() }}</span>
                                @if ($bookings->nextPageUrl())
                                    <a href="{{ $bookings->nextPageUrl() }}">Berikutnya &rarr;</a>
                                @endif
                            </div>
                        @endif
                    @endif
                </div>
            </section>
        </div>
    </main>
</body>
</html>
