<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengumuman - MyTiket</title>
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
                    <h1>Kelola Pengumuman</h1>
                    <p>Tambah, ubah, atau hapus pengumuman yang tampil di halaman utama.</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-logout">Logout <span aria-hidden="true">&rarr;</span></button>
                </form>
            </header>

            @include('admin.partials.navigation', ['active' => 'announcements'])

            @if (session('status'))
                <div class="admin-notice alert-dismissible" role="status">
                    {{ session('status') }}
                    <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
                </div>
            @endif

            <section class="admin-records">
                <div class="records-heading announcement-list-heading">
                    <div>
                        <span class="admin-eyebrow">HALAMAN UTAMA</span>
                        <h2>Daftar pengumuman</h2>
                        <p>Pengumuman terbaru akan ditampilkan lebih dahulu.</p>
                    </div>
                    <a class="btn btn-primary" href="{{ route('admin.pengumuman.create') }}">Tambah Pengumuman</a>
                </div>

                @if ($announcements->isEmpty())
                    <div class="empty-state">
                        <strong>Belum ada pengumuman</strong>
                        <p>Tambahkan pengumuman agar muncul di halaman utama.</p>
                    </div>
                @else
                    <div class="table-scroll">
                        <table class="admin-table announcement-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Isi pengumuman</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($announcements as $announcement)
                                    <tr>
                                        <td data-label="Tanggal">
                                            <time datetime="{{ $announcement->announcement_date->toDateString() }}">
                                                {{ $announcement->announcement_date->format('d M Y') }}
                                            </time>
                                        </td>
                                        <td data-label="Isi pengumuman">{{ $announcement->message }}</td>
                                        <td data-label="Aksi" class="actions">
                                            <a class="btn-sm btn-approve" href="{{ route('admin.pengumuman.edit', $announcement) }}">Ubah</a>
                                            <form method="POST" action="{{ route('admin.pengumuman.destroy', $announcement) }}"
                                                  onsubmit="return confirm('Hapus pengumuman ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-sm btn-reject">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($announcements->hasPages())
                        <div class="pager">
                            @if ($announcements->previousPageUrl())
                                <a href="{{ $announcements->previousPageUrl() }}">&larr; Sebelumnya</a>
                            @endif
                            <span>Halaman {{ $announcements->currentPage() }} dari {{ $announcements->lastPage() }}</span>
                            @if ($announcements->nextPageUrl())
                                <a href="{{ $announcements->nextPageUrl() }}">Berikutnya &rarr;</a>
                            @endif
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </main>
</body>
</html>
