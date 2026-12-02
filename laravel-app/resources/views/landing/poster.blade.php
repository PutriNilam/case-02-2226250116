{{-- Poster unggahan didahulukan; film lama tetap memakai file poster berdasar slug. --}}
@if (!empty($m['poster_url']))
    <img src="{{ $m['poster_url'] }}" alt="Poster {{ $m['title'] }}" loading="lazy">
@elseif (file_exists(public_path('images/posters/'.$m['slug'].'.jpg')))
    <img src="{{ asset('images/posters/'.$m['slug'].'.jpg') }}" alt="Poster {{ $m['title'] }}" loading="lazy">
@else
    <div class="poster-fallback" style="--c1: {{ $m['c1'] }}; --c2: {{ $m['c2'] }}">
        <span>{{ $m['title'] }}</span>
    </div>
@endif
@if (($showLanguage ?? true) && !empty($m['bahasa']))
    <span class="poster-language">{{ $m['bahasa'] }}</span>
@endif
