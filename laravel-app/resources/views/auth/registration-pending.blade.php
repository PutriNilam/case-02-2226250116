<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Menunggu Verifikasi - MyTix</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-page">

    @include('landing.partials.navbar')
    @include('landing.partials.search-overlay')

    <main class="auth-main">
        <section class="auth-container auth-pending-container">
            <div class="auth-card auth-pending-card">
                <a class="auth-brand" href="{{ route('home') }}" aria-label="MyTix - kembali ke beranda">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo MyTix">
                </a>

                <div class="auth-pending-icon" aria-hidden="true">✓</div>
                <div class="auth-heading">
                    <span class="auth-eyebrow">PENDAFTARAN TERKIRIM</span>
                    <h1>Menunggu Verifikasi</h1>
                    <p>Pendaftaran berhasil dikirim dan sedang menunggu persetujuan admin.</p>
                </div>

                @if ($email)
                    <p class="auth-pending-email">Akun yang didaftarkan: <strong>{{ $email }}</strong></p>
                @endif

                <p class="auth-pending-note">
                    Kamu tetap bisa menjelajahi halaman utama. Setelah akun disetujui, login untuk melanjutkan.
                </p>

                <div class="auth-pending-actions">
                    <a class="btn btn-primary" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-outline" href="{{ route('home') }}">Kembali ke Beranda</a>
                </div>
            </div>
        </section>
    </main>

    @include('landing.partials.footer')

    <script>
        window.MOVIES = [];
    </script>
    <script src="{{ asset('js/landing.js') }}"></script>

</body>
</html>
