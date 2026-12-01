<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Pengumuman - MyTiket</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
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
                    <h1>Ubah Pengumuman</h1>
                    <p>Perbarui tanggal atau isi pengumuman yang tampil di halaman utama.</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-logout">Logout <span aria-hidden="true">&rarr;</span></button>
                </form>
            </header>

            @include('admin.partials.navigation', ['active' => 'announcements'])

            <section class="admin-records announcement-editor">
                <div class="records-heading">
                    <span class="admin-eyebrow">PENGUMUMAN</span>
                    <h2>Informasi pengumuman</h2>
                    <p>Perubahan akan langsung terlihat di halaman utama.</p>
                </div>
                @include('admin.announcements._form', ['announcement' => $announcement])
            </section>
        </div>
    </main>
</body>
</html>
