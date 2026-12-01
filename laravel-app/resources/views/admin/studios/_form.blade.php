<form class="announcement-form cinema-admin-form" method="POST" action="{{ $studio ? route('admin.studios.update', $studio) : route('admin.studios.store') }}">
    @csrf
    @if ($studio) @method('PUT') @endif
    @include('admin.cinema._field', ['name' => 'name', 'label' => 'Nama studio', 'required' => true, 'studio' => $studio])
    @include('admin.cinema._field', ['name' => 'description', 'label' => 'Keterangan studio', 'type' => 'textarea', 'rows' => 2, 'studio' => $studio])
    <label class="studio-active-field">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $studio?->is_active ?? true))>
        <span>Studio aktif dan dapat dipilih untuk jadwal baru</span>
    </label>
    <label>
        <span>Nomor kursi (pisahkan per baris atau koma)</span>
        <textarea name="seat_numbers" rows="8" required>{{ old('seat_numbers', $studio ? $studio->seats->pluck('seat_number')->implode("\n") : "A1\nA2\nA3\nA4\nA5\nB1\nB2\nB3\nB4\nB5") }}</textarea>
        <small>Contoh A1, A2, A3. Maksimal 300 kursi per studio.</small>
        @error('seat_numbers')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <div class="announcement-form-actions">
        <button class="btn btn-primary" type="submit">{{ $studio ? 'Simpan Perubahan' : 'Tambah Studio' }}</button>
        <a class="btn btn-secondary" href="{{ route('admin.studios.index') }}">Kembali</a>
    </div>
</form>
