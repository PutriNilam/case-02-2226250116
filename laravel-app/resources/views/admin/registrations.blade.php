<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MyTiket</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-page">
    @php
        $tabs = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'all' => 'Semua'];
        $labels = [
            'pending' => ['Menunggu Verifikasi', 'badge-pending'],
            'approved' => ['Disetujui', 'badge-approved'],
            'rejected' => ['Tidak Disetujui', 'badge-rejected'],
        ];
    @endphp

    <main class="admin-main">
        <div class="admin-wrap">
            <header class="admin-hero">
                <div class="admin-hero-copy">
                    <a href="{{ route('home') }}" class="admin-brand" aria-label="MyTiket">
                        @if (file_exists(public_path('images/logo.png')))
                            <img src="{{ asset('images/logo.png') }}" alt="">
                        @else
                            <span class="admin-brand-mark">M</span>
                        @endif
                        <span>My<span>Tiket</span></span>
                    </a>
                    <span class="admin-eyebrow">DASHBOARD ADMIN</span>
                    <h1>Verifikasi pendaftaran akun</h1>
                    <p>Periksa pendaftaran pelanggan dan kelola keputusan akun dari satu tempat.</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-logout">Logout <span aria-hidden="true">&rarr;</span></button>
                </form>
            </header>

            @include('admin.partials.navigation', ['active' => 'registrations'])

            @if (session('status'))
                <div class="admin-notice alert-dismissible" role="status">
                    {{ session('status') }}
                    <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
                </div>
            @endif

            <section class="admin-stats" aria-label="Ringkasan pendaftaran">
                <article class="stat-card stat-pending">
                    <span class="stat-label">Menunggu verifikasi</span>
                    <strong>{{ $counts['pending'] }}</strong>
                    <span class="stat-detail">Perlu ditinjau</span>
                </article>
                <article class="stat-card stat-approved">
                    <span class="stat-label">Disetujui</span>
                    <strong>{{ $counts['approved'] }}</strong>
                    <span class="stat-detail">Akun aktif</span>
                </article>
                <article class="stat-card stat-rejected">
                    <span class="stat-label">Tidak disetujui</span>
                    <strong>{{ $counts['rejected'] }}</strong>
                    <span class="stat-detail">Pendaftaran ditolak</span>
                </article>
                <article class="stat-card stat-all">
                    <span class="stat-label">Total pendaftar</span>
                    <strong>{{ $counts['all'] }}</strong>
                    <span class="stat-detail">Seluruh akun pelanggan</span>
                </article>
            </section>

            <section class="admin-records">
                <div class="records-heading">
                    <div>
                        <span class="admin-eyebrow">DATA AKUN</span>
                        <h2>Riwayat pendaftaran</h2>
                        <p>Pendaftaran yang sudah diputuskan tersimpan di tab Disetujui atau Ditolak.</p>
                    </div>
                </div>

                <nav class="tabs" aria-label="Filter status pendaftaran">
                    @foreach ($tabs as $key => $label)
                        <a href="{{ route('admin.registrations', ['status' => $key]) }}"
                           class="tab {{ $filter === $key ? 'active' : '' }}"
                           @if ($filter === $key) aria-current="page" @endif>
                            {{ $label }} <span class="count">{{ $counts[$key] }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="panel table-panel">
                    @if ($users->isEmpty())
                        <div class="empty-state">
                            <span class="empty-mark" aria-hidden="true">✓</span>
                            <strong>Tidak ada pendaftaran di sini</strong>
                            <p>Pendaftaran dengan status ini akan muncul di halaman ini.</p>
                        </div>
                    @else
                        <div class="table-scroll">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Nama pelanggan</th>
                                        <th>Email</th>
                                        <th>Tanggal daftar</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $u)
                                        @php [$text, $class] = $labels[$u->registration_status] ?? $labels['pending']; @endphp
                                        <tr>
                                            <td data-label="Nama pelanggan">
                                                <span class="user-name">{{ $u->name }}</span>
                                            </td>
                                            <td data-label="Email">{{ $u->email }}</td>
                                            <td data-label="Tanggal daftar">{{ $u->created_at?->format('d M Y, H:i') }}</td>
                                            <td data-label="Status"><span class="badge {{ $class }}">{{ $text }}</span></td>
                                            <td data-label="Aksi" class="actions">
                                                @if ($u->registration_status === 'pending')
                                                    <form method="POST" action="{{ route('admin.registrations.approve', $u) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn-sm btn-approve">Setujui</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.registrations.reject', $u) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn-sm btn-reject">Tolak</button>
                                                    </form>
                                                @else
                                                    <span class="processed-label">Sudah diproses</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($users->hasPages())
                            <div class="pager">
                                @if ($users->previousPageUrl())
                                    <a href="{{ $users->previousPageUrl() }}">&larr; Sebelumnya</a>
                                @endif
                                <span>Halaman {{ $users->currentPage() }} dari {{ $users->lastPage() }}</span>
                                @if ($users->nextPageUrl())
                                    <a href="{{ $users->nextPageUrl() }}">Berikutnya &rarr;</a>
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
