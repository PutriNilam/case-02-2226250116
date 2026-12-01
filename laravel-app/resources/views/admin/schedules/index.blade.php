@extends('admin.cinema.layout')
@section('title', 'Kelola Jadwal')
@section('heading', 'Kelola Jadwal Tayang')
@section('description', 'Atur film, studio, tanggal, dan jam pemutaran.')
@section('content')
<section class="admin-records">
    <div class="records-heading announcement-list-heading">
        <div><span class="admin-eyebrow">PEMUTARAN FILM</span><h2>Daftar jadwal</h2><p>Perubahan jadwal otomatis memperbarui pemesanan terkait.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.schedules.create') }}">Tambah Jadwal</a>
    </div>
    @if ($schedules->isEmpty())
        <div class="empty-state"><strong>Belum ada jadwal</strong><p>Tambahkan jadwal untuk mulai menerima pemesanan.</p></div>
    @else
        <div class="table-scroll"><table class="admin-table">
            <thead><tr><th>Film</th><th>Tanggal</th><th>Jam</th><th>Studio</th><th>Pemesanan</th><th>Aksi</th></tr></thead>
            <tbody>@foreach ($schedules as $schedule)
                <tr>
                    <td data-label="Film"><span class="user-name">{{ $schedule->movie->title }}</span></td>
                    <td data-label="Tanggal">{{ $schedule->show_date->format('d M Y') }}</td>
                    <td data-label="Jam">{{ $schedule->starts_at }}–{{ $schedule->ends_at }}</td>
                    <td data-label="Studio">{{ $schedule->studio->name }}</td>
                    <td data-label="Pemesanan">{{ $schedule->bookings_count }}</td>
                    <td data-label="Aksi" class="actions">
                        <a class="btn-sm btn-approve" href="{{ route('admin.schedules.edit', $schedule) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                            @csrf @method('DELETE')<button class="btn-sm btn-reject" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach</tbody>
        </table></div>
        @if ($schedules->hasPages())<div class="pager">{{ $schedules->links() }}</div>@endif
    @endif
</section>
@endsection
