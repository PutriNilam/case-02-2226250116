@extends('admin.cinema.layout')
@section('title', 'Kelola Film')
@section('heading', 'Kelola Film')
@section('description', 'Tambahkan dan perbarui informasi film yang tersedia di MyTiket.')
@section('content')
<section class="admin-records">
    <div class="records-heading announcement-list-heading">
        <div><span class="admin-eyebrow">KATALOG BIOSKOP</span><h2>Daftar film</h2><p>Film yang masih memiliki jadwal tidak dapat dihapus.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.films.create') }}">Tambah Film</a>
    </div>
    @if ($movies->isEmpty())
        <div class="empty-state"><strong>Belum ada film</strong><p>Tambahkan film untuk membuat jadwal tayang.</p></div>
    @else
        <div class="table-scroll"><table class="admin-table">
            <thead><tr><th>Poster &amp; film</th><th>Genre / durasi</th><th>Tanggal tayang</th><th>Rating</th><th>Harga</th><th>Status</th><th>Jadwal</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach ($movies as $movie)
                <tr>
                    <td data-label="Poster & film" class="movie-admin-title">
                        @if ($movie->poster_path)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($movie->poster_path) }}" alt="" loading="lazy">
                        @else
                            <span class="movie-admin-poster-empty" aria-hidden="true">Poster</span>
                        @endif
                        <span><span class="user-name">{{ $movie->title }}</span><small class="table-subtext">{{ $movie->slug }}</small></span>
                    </td>
                    <td data-label="Genre / durasi">{{ $movie->genre }}<small class="table-subtext">{{ $movie->duration_minutes }} menit</small></td>
                    <td data-label="Tanggal tayang">{{ $movie->release_date?->format('d M Y') ?: ($movie->release_label ?: '—') }}</td>
                    <td data-label="Rating">{{ $movie->rating ?: '—' }} · {{ $movie->age_rating }}</td>
                    <td data-label="Harga">Rp {{ number_format($movie->price, 0, ',', '.') }}</td>
                    <td data-label="Status">{{ ['showing' => 'Sedang tayang', 'coming_soon' => 'Coming soon', 'hidden' => 'Sembunyikan'][$movie->status] ?? $movie->status }}</td>
                    <td data-label="Jadwal">{{ $movie->schedules_count }}</td>
                    <td data-label="Aksi" class="actions">
                        <a class="btn-sm btn-approve" href="{{ route('admin.films.edit', $movie) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.films.destroy', $movie) }}" onsubmit="return confirm('Hapus film ini?')">
                            @csrf @method('DELETE')<button class="btn-sm btn-reject" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        @if ($movies->hasPages())<div class="pager">{{ $movies->links() }}</div>@endif
    @endif
</section>
@endsection
