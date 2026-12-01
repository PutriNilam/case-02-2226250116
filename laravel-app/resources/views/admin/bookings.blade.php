<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pemesanan - MyTiket</title>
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
                    <h1>Verifikasi pemesanan tiket</h1>
                    <p>Periksa film, jadwal, dan kursi sebelum menerima atau menolak permintaan.</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-logout">Logout <span aria-hidden="true">&rarr;</span></button>
                </form>
            </header>

            @include('admin.partials.navigation', ['active' => 'bookings'])

            @if (session('status'))
                <div class="admin-notice alert-dismissible" role="status">
                    {{ session('status') }}
                    <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
                </div>
            @endif

            <section class="admin-stats admin-stats-compact" aria-label="Ringkasan pemesanan">
                <article class="stat-card stat-pending">
                    <span class="stat-label">Permintaan kursi menunggu</span>
                    <strong>{{ $bookings->total() }}</strong>
                    <span class="stat-detail">Perlu dicek ketersediaannya</span>
                </article>
                <article class="stat-card stat-all">
                    <span class="stat-label">Pembayaran menunggu verifikasi</span>
                    <strong>{{ $pendingPayments }}</strong>
                    <span class="stat-detail">Bukti transfer diterima</span>
                </article>
            </section>

            <section class="admin-records">
                <div class="records-heading">
                    <span class="admin-eyebrow">ANTRIAN PEMESANAN</span>
                    <h2>Permintaan persetujuan kursi</h2>
                    <p>Persetujuan akan menahan kursi selama 15 menit untuk pembayaran.</p>
                </div>

                <div class="panel table-panel">
                    @if ($bookings->isEmpty())
                        <div class="empty-state">
                            <span class="empty-mark" aria-hidden="true">✓</span>
                            <strong>Tidak ada permintaan pemesanan</strong>
                            <p>Permintaan baru akan muncul di sini setelah user memilih kursi.</p>
                        </div>
                    @else
                        <div class="table-scroll">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Film dan jadwal</th>
                                        <th>Kursi</th>
                                        <th>Total</th>
                                        <th>Diajukan</th>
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
                                            <td data-label="Film dan jadwal">
                                                <span class="user-name">{{ $booking->movie_title }}</span>
                                                <small class="table-subtext">{{ $booking->show_date->format('d/m/Y') }} · {{ $booking->starts_at }}–{{ $booking->ends_at }}</small>
                                            </td>
                                            <td data-label="Kursi">
                                                @forelse ($booking->items as $item)
                                                    <span class="seat-code">{{ $item->seat_number }}</span>
                                                    <small class="table-subtext">{{ $item->passenger_name }} · {{ $item->passenger_email }}</small>
                                                @empty
                                                    <span class="seat-code">{{ $booking->seat_number }}</span>
                                                @endforelse
                                            </td>
                                            <td data-label="Total">Rp {{ number_format($booking->amount, 0, ',', '.') }}</td>
                                            <td data-label="Diajukan">{{ $booking->created_at?->format('d/m/Y H:i') }}</td>
                                            <td data-label="Aksi" class="actions">
                                                <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-sm btn-approve">Setujui</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}">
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
