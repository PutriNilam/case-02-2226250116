@if ($errors->any())
    <div class="auth-alert alert-dismissible" role="alert">
        <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
        <strong>Pengumuman belum tersimpan.</strong>
        <p>Periksa kembali tanggal dan isi pengumuman.</p>
    </div>
@endif

<form class="announcement-form" method="POST"
      action="{{ $announcement ? route('admin.pengumuman.update', $announcement) : route('admin.pengumuman.store') }}">
    @csrf
    @if ($announcement)
        @method('PUT')
    @endif

    <label>
        <span>Tanggal pengumuman</span>
        <input type="date" name="announcement_date"
               value="{{ old('announcement_date', $announcement ? $announcement->announcement_date->format('Y-m-d') : now()->toDateString()) }}"
               required>
        @error('announcement_date')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </label>

    <label>
        <span>Isi pengumuman</span>
        <textarea name="message" rows="5" maxlength="2000" required>{{ old('message', $announcement->message ?? '') }}</textarea>
        @error('message')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </label>

    <div class="announcement-form-actions">
        <button class="btn btn-primary" type="submit">{{ $announcement ? 'Simpan Perubahan' : 'Tambah Pengumuman' }}</button>
        <a class="btn btn-outline" href="{{ route('admin.pengumuman.index') }}">Batal</a>
    </div>
</form>
