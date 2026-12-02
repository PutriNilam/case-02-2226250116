
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MyTiket - Pesan Tiket Bioskop Online</title>

    <meta name="description" content="Pesan tiket bioskop online tanpa membership. Film terbaru, presale, dan promo menarik di MyTiket.">

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

@include('landing.partials.navbar')

{{-- ===================== SEARCH OVERLAY ===================== --}}
@include('landing.partials.search-overlay')
@include('landing.partials.ticket-booking-alert')

<main>

{{-- ===================== HERO SLIDER ===================== --}}
<section class="hero" id="beranda">

    <div class="hero-slides" id="heroSlides">

        @foreach ($hero as $i => $h)
            @php
                $soon = $h['status'] === 'soon';
                $bahasa = trim((string) ($h['bahasa'] ?? ''));
                $bahasaBadge = match (strtolower($bahasa)) {
                    'inggris', 'english', 'bahasa inggris' => 'ENG',
                    'indonesia', 'bahasa indonesia' => 'IND',
                    default => $bahasa,
                };

                // Video latar (opsional). Prioritas: link YouTube -> file public/videos/hero/{slug}.mp4
                $yt = trim((string) ($h['youtube'] ?? ''));
                $ytId = null;
                if ($yt !== '' && preg_match('~(?:youtu\.be/|[?&]v=|/embed/|/shorts/)([A-Za-z0-9_-]{11})|^([A-Za-z0-9_-]{11})$~', $yt, $m)) {
                    $ytId = ($m[1] ?? '') !== '' ? $m[1] : ($m[2] ?? null);
                }

                $videoPath = 'videos/hero/'.$h['slug'].'.mp4';
                $hasFile = ! $ytId && file_exists(public_path($videoPath));
                $hasVideo = $ytId || $hasFile;
            @endphp

            <article
                class="hero-slide {{ $i === 0 ? 'active' : '' }} {{ $hasVideo ? 'has-video' : '' }}"
                style="--c1: {{ $h['c1'] }}; --c2: {{ $h['c2'] }}"
                data-slide="{{ $i }}"
            >

                @if ($ytId)
                    {{-- Video YouTube: hanya dimuat saat slide ini jadi film utama (diatur di landing.js) --}}
                    <div class="hero-yt" aria-hidden="true">
                        <iframe
                            data-src="https://www.youtube-nocookie.com/embed/{{ $ytId }}?autoplay=1&mute=1&controls=0&loop=1&playlist={{ $ytId }}&playsinline=1&rel=0&modestbranding=1&iv_load_policy=3&disablekb=1&fs=0&enablejsapi=1"
                            title="Video latar {{ $h['title'] }}"
                            allow="autoplay; encrypted-media"
                            referrerpolicy="strict-origin-when-cross-origin"
                            tabindex="-1"
                        ></iframe>
                    </div>
                @elseif ($hasFile)
                    <video
                        class="hero-video"
                        src="{{ asset($videoPath) }}#t=0.1"
                        muted
                        loop
                        playsinline
                        preload="metadata"
                        aria-hidden="true"
                        tabindex="-1"
                    ></video>
                @endif

                @if ($hasVideo)
                    <button class="hero-video-toggle" type="button" aria-pressed="true">
                        Jeda video
                    </button>
                @endif

                <div class="hero-text">
                    <div class="pill-row">
                        @if ($soon)
                            <span class="pill pill-soon">Coming Soon</span>
                            <span class="pill pill-presale">Presale</span>
                        @else
                            <span class="pill">Sedang Tayang</span>
                        @endif
                        @if ($bahasaBadge !== '')
                            <span class="pill pill-language" title="Bahasa {{ $bahasa }}">{{ $bahasaBadge }}</span>
                        @endif
                    </div>

                    <h1>{{ $h['title'] }}</h1>
                    <p>{{ $h['meta'] }}</p>

                    <a
                        href="{{ route('tiket.pesan', $h['slug']) }}"
                        class="btn btn-primary btn-lg"
                        draggable="false"
                    >
                        {{ $soon ? 'Beli Tiket Presale' : 'Pesan Tiket' }}
                    </a>
                </div>

                <a class="hero-poster" href="{{ route('film.detail', $h['slug']) }}" aria-label="Lihat detail {{ $h['title'] }}">
                    @include('landing.poster', ['m' => $h, 'showLanguage' => false])
                </a>

            </article>
        @endforeach

        <button class="hero-nav prev" id="heroPrev" aria-label="Sebelumnya">&#8249;</button>
        <button class="hero-nav next" id="heroNext" aria-label="Berikutnya">&#8250;</button>

        <div class="hero-dots" id="heroDots"></div>

    </div>

    <div class="no-member">
        <span class="no-member-copy">
            <strong>Tanpa membership.</strong>
            Pilih film, pilih kursi, bayar. Langsung dapat tiket.
        </span>
        @guest
            <div class="landing-auth-actions" aria-label="Akses akun">
                <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a>
            </div>
        @endguest
    </div>

</section>

{{-- ===================== COMING SOON / PRESALE ===================== --}}
<section class="section" id="coming-soon">
    <div class="container">

        <div class="section-head">
            <div>
                <h2>Coming Soon</h2>
                <p>Film yang akan segera tayang. Tiket presale sudah bisa dipesan.</p>
            </div>
        </div>

        <div class="card-grid" data-movies>
            @foreach ($comingSoon as $m)
                <article
                    class="card"
                    data-title="{{ $m['title'] }}"
                    data-genre="{{ $m['genre'] }}"
                    data-slug="{{ $m['slug'] }}"
                >

                    <div class="card-poster">
                        @include('landing.poster', ['m' => $m])

                        <span class="label label-soon">Coming Soon</span>
                        <span class="label label-presale">Presale</span>
                    </div>

                    <div class="card-body">
                        <h3>{{ $m['title'] }}</h3>
                        <p class="meta">{{ $m['genre'] }} &middot; {{ $m['age'] }}</p>
                        <p class="release">Tayang {{ $m['release'] }}</p>
                        <p class="price">Mulai Rp {{ number_format($m['price'], 0, ',', '.') }}</p>
                        <a class="btn btn-primary movie-card-detail" href="{{ route('film.detail', $m['slug']) }}">
                            Detail Film
                        </a>
                        <a class="btn btn-primary movie-card-booking" href="{{ route('tiket.pesan', $m['slug']) }}">
                            Pesan Tiket
                        </a>
                    </div>
                    <a class="movie-card-hitarea" href="{{ route('film.detail', $m['slug']) }}" aria-label="Lihat detail {{ $m['title'] }}"></a>
                </article>
            @endforeach
        </div>

    </div>
</section>

{{-- ===================== NOW SHOWING ===================== --}}
<section class="section section-alt" id="now-showing">
    <div class="container">

        <div class="section-head">
            <div>
                <h2>Sedang Tayang</h2>
                <p>Pilih film favoritmu dan pesan tiketnya sekarang.</p>
            </div>

            <div class="filters" id="genreFilter">
                <button class="chip active" data-genre="all">Semua</button>

                @foreach (collect($nowShowing)->pluck('genre')->unique() as $g)
                    <button class="chip" data-genre="{{ $g }}">{{ $g }}</button>
                @endforeach
            </div>
        </div>

        <div class="card-grid" data-movies id="nowGrid">
            @foreach ($nowShowing as $m)
                <article
                    class="card"
                    data-title="{{ $m['title'] }}"
                    data-genre="{{ $m['genre'] }}"
                    data-slug="{{ $m['slug'] }}"
                >

                    <div class="card-poster">
                        @include('landing.poster', ['m' => $m])

                        <span class="label label-rating">
                            <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                            </svg>
                            {{ number_format($m['rating'], 1) }}
                        </span>

                        <span class="label label-age">{{ $m['age'] }}</span>
                    </div>

                    <div class="card-body">
                        <h3>{{ $m['title'] }}</h3>
                        <p class="meta">{{ $m['genre'] }} &middot; {{ $m['duration'] }}</p>
                        <p class="price">Mulai Rp {{ number_format($m['price'], 0, ',', '.') }}</p>
                        <a class="btn btn-primary movie-card-detail" href="{{ route('film.detail', $m['slug']) }}">
                            Detail Film
                        </a>
                        <a class="btn btn-primary movie-card-booking" href="{{ route('tiket.pesan', $m['slug']) }}">
                            Pesan Tiket
                        </a>
                    </div>
                    <a class="movie-card-hitarea" href="{{ route('film.detail', $m['slug']) }}" aria-label="Lihat detail {{ $m['title'] }}"></a>
                </article>
            @endforeach
        </div>

        <p class="empty" id="emptyNow" hidden>Tidak ada film untuk genre ini.</p>

    </div>
</section>

{{-- ===================== PROMO ===================== --}}
<section class="section" id="promo">
    <div class="container">

        <div class="section-head">
            <div>
                <h2>Promo &amp; Diskon</h2>
                <p>Hemat lebih banyak setiap kali nonton.</p>
            </div>
        </div>

        <div class="promo-grid">
            @foreach ($promos as $p)
                <article class="promo">
                    <span class="promo-tag">{{ $p['tag'] }}</span>
                    <h3>{{ $p['title'] }}</h3>
                    <p>{{ $p['desc'] }}</p>
                    <p class="promo-until">{{ $p['until'] }}</p>

                    <button
                        class="promo-code"
                        data-code="{{ $p['code'] }}"
                        title="Klik untuk menyalin kode"
                    >
                        Kode: <strong>{{ $p['code'] }}</strong>
                        <span class="copy-hint">Salin</span>
                    </button>
                </article>
            @endforeach
        </div>

    </div>
</section>

{{-- ===================== INFO ===================== --}}
<section class="section section-alt" id="info">
    <div class="container info-wrap">

        <div>
            <h2>Pengumuman</h2>

            <ul class="announce">
                @foreach ($announcements as $announcement)
                    <li>
                        <time datetime="{{ $announcement->announcement_date->toDateString() }}">
                            {{ $announcement->announcement_date->format('d M Y') }}
                        </time>
                        <span>{{ $announcement->message }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div id="cara-pesan">
            <h2>Cara Pemesanan</h2>

            <ol class="steps">
                <li><strong>Pilih film</strong> dan lokasi bioskop.</li>
                <li><strong>Pilih jadwal</strong> dan kursi.</li>
                <li><strong>Bayar</strong> lewat transfer atau dompet digital.</li>
                <li><strong>Terima tiket</strong> dan tunjukkan di bioskop.</li>
            </ol>
        </div>

    </div>
</section>

{{-- ===================== KONTAK ===================== --}}
<section class="section" id="kontak">
    <div class="container contact-wrap">

        <div>
            <h2>Hubungi Kami</h2>
            <p class="lead">Ada pertanyaan soal pemesanan atau pembayaran? Tim kami siap membantu.</p>

            <ul class="contact-list">
                <li>
                    <b>Alamat</b>
                    <span>Jl. Contoh No. 123, Jakarta 10110</span>
                </li>

                <li>
                    <b>Telepon</b>
                    <span><a href="tel:+62211234567">(021) 123-4567</a></span>
                </li>

                <li>
                    <b>Email</b>
                    <span><a href="mailto:cs@mytiket.id">cs@mytiket.id</a></span>
                </li>

                <li>
                    <b>Jam layanan</b>
                    <span>Setiap hari, 09.00 - 21.00 WIB</span>
                </li>
            </ul>
        </div>

        <form class="contact-form" id="contactForm" novalidate>
            <label>
                Nama
                <input type="text" name="nama" required>
            </label>

            <label>
                Email
                <input type="email" name="email" required>
            </label>

            <label>
                Pesan
                <textarea name="pesan" rows="4" required></textarea>
            </label>

            <button class="btn btn-primary btn-block" type="submit">Kirim Pesan</button>
            <p class="form-note" id="formNote" hidden></p>
        </form>

    </div>
</section>

</main>

{{-- ===================== FOOTER ===================== --}}
@include('landing.partials.footer')

@guest
    @include('landing.partials.login-alert')
@endguest

{{-- Alert hasil verifikasi pendaftaran (muncul sekali setelah admin menyetujui/menolak) --}}
@include('landing.partials.registration-alert')

<script>
    window.MOVIES = @json($searchIndex);
    window.MYTIKET_AUTH = @json(auth()->check());
</script>

<script src="{{ asset('js/landing.js') }}"></script>
<script src="{{ asset('js/login-alert.js') }}"></script>

</body>
</html>
