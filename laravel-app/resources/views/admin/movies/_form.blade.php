<form class="announcement-form cinema-admin-form" method="POST" enctype="multipart/form-data" action="{{ $movie ? route('admin.films.update', $movie) : route('admin.films.store') }}">
    @csrf
    @if ($movie) @method('PUT') @endif
    @include('admin.cinema._field', ['name' => 'title', 'label' => 'Judul film', 'required' => true, 'movie' => $movie])
    @include('admin.cinema._field', ['name' => 'slug', 'label' => 'Slug URL (huruf kecil dan tanda hubung)', 'required' => true, 'movie' => $movie])
    @include('admin.cinema._field', ['name' => 'genre', 'label' => 'Genre', 'required' => true, 'movie' => $movie])
    <label>
        <span>Bahasa film</span>
        <input type="text" name="bahasa" value="{{ old('bahasa', $movie?->bahasa) }}" maxlength="100" placeholder="Contoh: Indonesia, Inggris, Korea" required>
        <small>Masukkan bahasa utama film.</small>
        @error('bahasa')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    @include('admin.cinema._field', ['name' => 'duration_minutes', 'label' => 'Durasi (menit)', 'type' => 'number', 'min' => 1, 'max' => 600, 'required' => true, 'movie' => $movie])
    @include('admin.cinema._field', ['name' => 'rating', 'label' => 'Rating film', 'movie' => $movie])
    @include('admin.cinema._field', ['name' => 'age_rating', 'label' => 'Klasifikasi usia (contoh SU, 13+, 17+)', 'required' => true, 'movie' => $movie, 'default' => 'SU'])
    @include('admin.cinema._field', ['name' => 'release_label', 'label' => 'Informasi rilis', 'movie' => $movie])
    @include('admin.cinema._field', ['name' => 'release_date', 'label' => 'Tanggal tayang', 'type' => 'date', 'required' => !$movie, 'movie' => $movie])
    @include('admin.cinema._field', ['name' => 'price', 'label' => 'Harga tiket (Rp)', 'type' => 'number', 'min' => 1, 'max' => 10000000, 'required' => true, 'movie' => $movie])
    <label><span>Status film</span>
        <select name="status" required>
            @foreach (['showing' => 'Sedang tayang', 'coming_soon' => 'Coming soon', 'hidden' => 'Sembunyikan'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $movie?->status ?? 'showing') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    @include('admin.cinema._field', ['name' => 'synopsis', 'label' => 'Sinopsis', 'type' => 'textarea', 'movie' => $movie])
    <label>
        <span>Trailer YouTube</span>
        <input type="url" name="trailer_url" value="{{ old('trailer_url', $movie?->trailer_url) }}" placeholder="https://youtu.be/xxxxxxxxxxx">
        <small>Tambahkan tautan video YouTube untuk halaman detail film.</small>
        @error('trailer_url')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <label>
        <span>Poster film (JPG, PNG, WebP; maksimal 5 MB)</span>
        <input type="file" name="poster" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        @error('poster')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    @if ($movie?->poster_path)
        <div class="movie-poster-current">
            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($movie->poster_path) }}" alt="Poster {{ $movie->title }}">
            <label><input type="checkbox" name="remove_poster" value="1" @checked(old('remove_poster'))> Hapus poster saat ini</label>
        </div>
    @endif
    <div class="announcement-form-actions">
        <button class="btn btn-primary" type="submit">{{ $movie ? 'Simpan Perubahan' : 'Tambah Film' }}</button>
        <a class="btn btn-secondary" href="{{ route('admin.films.index') }}">Kembali</a>
    </div>
</form>
