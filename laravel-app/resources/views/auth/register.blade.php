
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MyTix</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-page">

    @include('landing.partials.navbar')
    @include('landing.partials.search-overlay')

    <main class="auth-main">
        <div class="auth-container">

            <!-- BOX REGISTER -->
            <section class="auth-card auth-form-card">

                <a class="auth-brand" href="{{ route('home') }}" aria-label="MyTix - kembali ke beranda">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo MyTix">
                </a>

                <div class="auth-heading">
                    <span class="auth-eyebrow">JOIN MYTIX</span>
                    <h1>Create Account</h1>
                    <p>Buat akun dan nikmati kemudahan memesan tiket bioskop.</p>
                </div>

                @if ($errors->any())
                    <div class="auth-alert alert-dismissible" role="alert">
                        <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
                        <strong>Registrasi belum berhasil.</strong>
                        <p>Periksa kembali data yang kamu masukkan.</p>
                    </div>
                @endif

                <form class="auth-form" method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <div class="auth-field">
                        <label for="name">Nama Lengkap</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
                            maxlength="255"
                            required
                            autofocus
                            @if ($errors->has('name')) aria-invalid="true" @endif
                        >

                        @error('name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email aktif"
                            autocomplete="email"
                            maxlength="255"
                            required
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
                            placeholder="Buat kata sandi"
                            autocomplete="new-password"
                            minlength="8"
                            required
                            @if ($errors->has('password')) aria-invalid="true" @endif
                        >

                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            placeholder="Ulangi kata sandi"
                            autocomplete="new-password"
                            minlength="8"
                            required
                            @if ($errors->has('password_confirmation')) aria-invalid="true" @endif
                        >

                        @error('password_confirmation')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                        <p class="field-error" id="passwordMatchMessage" aria-live="polite" hidden>Password do not match</p>
                    </div>

                    <button class="auth-submit" type="submit">
                        Buat Akun MyTix
                    </button>
                </form>

                <div class="auth-divider">
                    <span>Sudah memiliki akun?</span>
                </div>

                <p class="auth-switch">
                    Selamat datang kembali!
                    <a href="{{ route('login') }}">Login</a>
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
                        Your movie.
                        <span>Your moment.</span>
                    </h2>

                    <p class="welcome-description">
                        MyTix adalah platform pemesanan tiket bioskop online
                        yang memudahkanmu menemukan film, memilih jadwal,
                        dan menikmati pengalaman menonton dengan lebih praktis.
                    </p>

                    <div class="welcome-feature">
                        <div class="feature-icon">01</div>
                        <div>
                            <h3>Discover Movies</h3>
                            <p>Temukan film-film seru, mulai dari yang sedang tayang hingga yang akan datang.</p>
                        </div>
                    </div>

                    <div class="welcome-feature">
                        <div class="feature-icon">02</div>
                        <div>
                            <h3>Easy Booking</h3>
                            <p>Pesan tiket dengan mudah, pilih jadwal, dan tentukan kursi pilihanmu.</p>
                        </div>
                    </div>

                    <div class="welcome-feature">
                        <div class="feature-icon">03</div>
                        <div>
                            <h3>Make It Memorable</h3>
                            <p>Jadikan setiap film dan setiap momen menonton lebih berkesan.</p>
                        </div>
                    </div>

                    <div class="welcome-message">
                        <h3>Welcome aboard & enjoy the show! 🍿</h3>
                        <p>Mulai pengalaman menonton favoritmu bersama MyTix.</p>
                    </div>

                </div>

            </section>

        </div>
    </main>

    @include('landing.partials.footer')

    <script>
        window.MOVIES = [];
    </script>
    <script src="{{ asset('js/register-password-match.js') }}" defer></script>
    <script src="{{ asset('js/landing.js') }}"></script>

</body>
</html>
