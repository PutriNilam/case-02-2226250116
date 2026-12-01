@extends('admin.cinema.layout')
@section('title', 'Kelola Studio')
@section('heading', 'Kelola Studio & Kursi')
@section('description', 'Atur studio bioskop dan layout kursi untuk jadwal tayang.')
@section('content')
<section class="admin-records">
    <div class="records-heading announcement-list-heading">
        <div><span class="admin-eyebrow">RUANG BIOSKOP</span><h2>Daftar studio</h2><p>Kursi yang pernah dipesan akan dinonaktifkan, bukan dihapus.</p></div>
        <a class="btn btn-primary" href="{{ route('admin.studios.create') }}">Tambah Studio</a>
    </div>
    @if ($studios->isEmpty())
        <div class="empty-state"><strong>Belum ada studio</strong><p>Tambahkan studio dan layout kursinya.</p></div>
    @else
        <div class="table-scroll"><table class="admin-table">
            <thead><tr><th>Studio</th><th>Kursi</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>@foreach ($studios as $studio)
                <tr>
                    <td data-label="Studio"><span class="user-name">{{ $studio->name }}</span><small class="table-subtext">{{ $studio->description }}</small></td>
                    <td data-label="Kursi">{{ $studio->seats_count }}</td>
                    <td data-label="Jadwal">{{ $studio->schedules_count }}</td>
                    <td data-label="Status">{{ $studio->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td data-label="Aksi" class="actions">
                        <a class="btn-sm btn-approve" href="{{ route('admin.studios.edit', $studio) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.studios.destroy', $studio) }}" onsubmit="return confirm('Hapus studio ini?')">
                            @csrf @method('DELETE')<button class="btn-sm btn-reject" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach</tbody>
        </table></div>
        @if ($studios->hasPages())<div class="pager">{{ $studios->links() }}</div>@endif
    @endif
</section>
@endsection
