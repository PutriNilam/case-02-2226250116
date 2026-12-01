<form class="announcement-form cinema-admin-form" method="POST" action="{{ $schedule ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}">
    @csrf
    @if ($schedule) @method('PUT') @endif
    <label><span>Film</span>
        <select name="movie_id" required>
            @foreach ($movies as $movie)
                <option value="{{ $movie->id }}" @selected((string) old('movie_id', $schedule?->movie_id) === (string) $movie->id)>{{ $movie->title }} · {{ $movie->duration_minutes }} menit</option>
            @endforeach
        </select>
    </label>
    <label><span>Studio</span>
        <select name="studio_id" required>
            @foreach ($studios as $studio)
                <option value="{{ $studio->id }}" @selected((string) old('studio_id', $schedule?->studio_id) === (string) $studio->id)>{{ $studio->name }} · {{ $studio->seats_count }} kursi</option>
            @endforeach
        </select>
    </label>
    @include('admin.cinema._field', ['name' => 'show_date', 'label' => 'Tanggal tayang', 'type' => 'date', 'required' => true, 'schedule' => $schedule, 'default' => today()->toDateString()])
    @include('admin.cinema._field', ['name' => 'starts_at', 'label' => 'Jam mulai', 'type' => 'time', 'required' => true, 'schedule' => $schedule, 'default' => '13:00'])
    @if ($schedule)
        <p class="muted">Jadwal saat ini berakhir pukul {{ $schedule->ends_at }}. Jam selesai akan dihitung ulang mengikuti durasi film.</p>
    @endif
    @if ($movies->isEmpty() || $studios->isEmpty())
        <p class="field-error">Tambahkan setidaknya satu film dan satu studio aktif sebelum membuat jadwal.</p>
    @endif
    <div class="announcement-form-actions">
        <button class="btn btn-primary" type="submit" @disabled($movies->isEmpty() || $studios->isEmpty())>{{ $schedule ? 'Simpan Perubahan' : 'Tambah Jadwal' }}</button>
        <a class="btn btn-secondary" href="{{ route('admin.schedules.index') }}">Kembali</a>
    </div>
</form>
