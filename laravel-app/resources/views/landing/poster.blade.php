{{-- Poster: pakai file public/images/posters/{slug}.jpg jika ada, kalau tidak pakai gradasi + judul. --}}
@if (file_exists(public_path('images/posters/'.$m['slug'].'.jpg')))
    <img src="{{ asset('images/posters/'.$m['slug'].'.jpg') }}" alt="Poster {{ $m['title'] }}" loading="lazy">
@else
    <div class="poster-fallback" style="--c1: {{ $m['c1'] }}; --c2: {{ $m['c2'] }}">
        <span>{{ $m['title'] }}</span>
    </div>
@endif
