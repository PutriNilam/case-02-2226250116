@extends('admin.cinema.layout')
@section('title', 'Tambah Jadwal')
@section('heading', 'Tambah Jadwal Tayang')
@section('description', 'Pilih film, studio, tanggal, dan jam mulai. Jam selesai dihitung dari durasi film.')
@section('content')
<section class="admin-records">
    <div class="records-heading"><span class="admin-eyebrow">PEMUTARAN FILM</span><h2>Informasi jadwal</h2></div>
    @include('admin.schedules._form', ['schedule' => null])
</section>
@endsection
