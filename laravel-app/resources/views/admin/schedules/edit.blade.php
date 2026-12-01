@extends('admin.cinema.layout')
@section('title', 'Ubah Jadwal')
@section('heading', 'Ubah Jadwal Tayang')
@section('description', 'Tiket terkait akan diperbarui saat tanggal, jam, atau studio diubah.')
@section('content')
<section class="admin-records">
    <div class="records-heading"><span class="admin-eyebrow">PEMUTARAN FILM</span><h2>{{ $schedule->movie->title }} · {{ $schedule->show_date->format('d M Y') }}</h2></div>
    @include('admin.schedules._form', ['schedule' => $schedule])
</section>
@endsection
