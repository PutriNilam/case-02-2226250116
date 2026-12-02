<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie->title }} - MyTiket</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($movie->synopsis ?: $movie->title, 160) }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>
    @include('landing.partials.navbar')
    @include('landing.partials.search-overlay')

    <main class="movie-detail-page">
        <div class="movie-detail-wrap">
            <a href="{{ route('home') }}#now-showing" class="booking-back">&larr; Kembali ke daftar film</a>
            <article class="movie-detail-card">
                <section class="movie-detail-media">
                    @if ($posterUrl)
                        <img class="movie-detail-poster" src="{{ $posterUrl }}" alt="Poster {{ $movie->title }}">
                    @elseif (!$trailerEmbedUrl)
                        <div class="movie-detail-poster poster-fallback" style="--c1: {{ $movie->color_primary ?: '#0b3c5d' }}; --c2: {{ $movie->color_secondary ?: '#6dd3ce' }}">
                            <span>{{ $movie->title }}</span>
                        </div>
                    @endif
                    @if ($posterUrl || !$trailerEmbedUrl)
                        <span class="poster-language">{{ $movie->bahasa }}</span>
                    @endif
                </section>

                <section class="movie-detail-content">
                    @if ($trailerEmbedUrl)
                        <div class="movie-detail-trailer">
                            <iframe src="{{ $trailerEmbedUrl }}" title="Trailer {{ $movie->title }}"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                    @endif
                    <span class="movie-detail-status">
                        {{ ['showing' => 'SEDANG TAYANG', 'coming_soon' => 'COMING SOON', 'hidden' => 'TIDAK TAYANG'][$movie->status] ?? $movie->status }}
                    </span>
                    <h1>{{ $movie->title }}</h1>
                    <p class="movie-detail-synopsis">{{ $movie->synopsis ?: 'Sinopsis film belum tersedia.' }}</p>

                    <dl class="movie-detail-facts">
                        <div><dt>Genre</dt><dd>{{ $movie->genre }}</dd></div>
                        <div><dt>Bahasa</dt><dd>{{ $movie->bahasa }}</dd></div>
                        <div><dt>Durasi</dt><dd>{{ $movie->duration_minutes }} menit</dd></div>
                        <div><dt>Rating</dt><dd>{{ $movie->rating ?: 'Belum tersedia' }} / 10</dd></div>
                        <div><dt>Klasifikasi usia</dt><dd>{{ $movie->age_rating }}</dd></div>
                        <div><dt>Tanggal tayang</dt><dd>{{ $releaseDateLabel }}</dd></div>
                        <div><dt>Harga tiket</dt><dd>Rp {{ number_format($movie->price, 0, ',', '.') }}</dd></div>
                    </dl>

                    <a class="btn btn-primary btn-lg" href="{{ route('tiket.pesan', $movie->slug) }}">
                        Lihat jadwal &amp; pesan tiket
                    </a>
                </section>
            </article>
        </div>
    </main>

    @include('landing.partials.footer')
    <script>window.MOVIES = [];</script>
    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
