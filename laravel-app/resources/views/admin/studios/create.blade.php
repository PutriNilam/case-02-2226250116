@extends('admin.cinema.layout')
@section('title', 'Tambah Studio')
@section('heading', 'Tambah Studio')
@section('description', 'Buat studio beserta daftar kursi yang akan tersedia.')
@section('content')
<section class="admin-records">
    <div class="records-heading"><span class="admin-eyebrow">RUANG BIOSKOP</span><h2>Informasi studio</h2></div>
    @include('admin.studios._form', ['studio' => null])
</section>
@endsection
