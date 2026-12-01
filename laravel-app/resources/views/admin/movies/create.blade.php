@extends('admin.cinema.layout')
@section('title', 'Tambah Film')
@section('heading', 'Tambah Film')
@section('description', 'Isi detail film yang akan ditampilkan di katalog.')
@section('content')
<section class="admin-records">
    <div class="records-heading"><span class="admin-eyebrow">KATALOG BIOSKOP</span><h2>Informasi film</h2></div>
    @include('admin.movies._form', ['movie' => null])
</section>
@endsection
