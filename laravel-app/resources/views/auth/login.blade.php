
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MyTix</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-page">

    @include('landing.partials.navbar')
    @include('landing.partials.search-overlay')

    <main class="auth-main">
        <div class="auth-container">

            <!-- BOX LOGIN -->
            <section class="auth-card auth-form-card">

                <a class="auth-brand" href="{{ route('home') }}" aria-label="MyTix - kembali ke beranda">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo MyTix">
                </a>

                <div class="auth-heading">
                    <span class="auth-eyebrow">WELCOME BACK</span>
                    <h1>Login</h1>
                    <p>Masuk ke akunmu dan lanjutkan pengalaman menonton favorit.</p>
                </div>

                @if ($errors->any())
                    <div class="auth-alert alert-dismissible" role="alert">
                        <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
                        <strong>Login gagal.</strong>
                        <p>Periksa kembali email dan kata sandi kamu.</p>
                    </div>
                @endif

                <form class="auth-form" method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <div class="auth-field">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email kamu"
                            autocomplete="username"
                            required
                            autofocus
                            @if ($errors->has('email')) aria-invalid="true" @endif
                        >

                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password">Kata Sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                            @if ($errors->has('password')) aria-invalid="true" @endif
                        >

                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="auth-submit" type="submit">
                        Login ke MyTix
                    </button>
                </form>

                <div class="auth-divider">
                    <span>Belum memiliki akun?</span>
                </div>

                <p class="auth-switch">
                    Yuk, bergabung dengan MyTix!
                    <a href="{{ route('register') }}">Buat Akun</a>
                </p>

                <a class="auth-back" href="{{ route('home') }}">
                    <span>←</span> Kembali ke beranda
                </a>

            </section>

            <!-- BOX WELCOME -->
            <section class="auth-welcome">

                <div class="welcome-decoration welcome-circle-one"></div>
                <div class="welcome-decoration welcome-circle-two"></div>

                <div class="welcome-content">

                    <div class="welcome-logo">
                        <span class="welcome-logo-icon">M</span>
                        <span>MyTix</span>
                    </div>

                    <span class="welcome-label">YOUR MOVIE EXPERIENCE</span>

                    <h2>
                        Welcome to
                        <span>MyTix.</span>
                    </h2>

                    <p class="welcome-description">
                        Temukan film favoritmu, pilih jadwal yang sesuai,
                        dan pesan tiket bioskop dengan mudah melalui MyTix.
                    </p>

                    <div class="welcome-feature">
                        <div class="feature-icon">01</div>
                        <div>
                            <h3>Pilih Film Favorit</h3>
                            <p>Jelajahi berbagai film menarik yang sedang tayang dan akan datang.</p>
                        </div>
                    </div>

                    <div class="welcome-feature">
                        <div class="feature-icon">02</div>
                        <div>
                            <h3>Pesan dengan Mudah</h3>
                            <p>Pilih jadwal, kursi, dan pesan tiket tanpa proses yang rumit.</p>
                        </div>
                    </div>

                    <div class="welcome-feature">
                        <div class="feature-icon">03</div>
                        <div>
                            <h3>Enjoy Your Movie</h3>
                            <p>Nikmati pengalaman menonton yang menyenangkan bersama film favoritmu.</p>
                        </div>
                    </div>

                    <div class="welcome-message">
                        <h3>Lights off. Screen on. Enjoy! 🍿</h3>
                        <p>Selamat menikmati pengalaman menonton bersama MyTix.</p>
                    </div>

                </div>

            </section>

        </div>
    </main>

    @include('landing.partials.footer')

    <script>
        window.MOVIES = [];
    </script>
    <script src="{{ asset('js/landing.js') }}"></script>

</body>
</html>
