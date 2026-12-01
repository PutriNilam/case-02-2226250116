@extends('admin.cinema.layout')
@section('title', 'Ubah Studio')
@section('heading', 'Ubah Studio & Kursi')
@section('description', 'Kelola layout kursi. Kursi yang sudah dipesan akan tetap tersimpan sebagai nonaktif.')
@section('content')
<section class="admin-records">
    <div class="records-heading"><span class="admin-eyebrow">RUANG BIOSKOP</span><h2>{{ $studio->name }}</h2></div>
    @include('admin.studios._form', ['studio' => $studio])
</section>
@endsection
