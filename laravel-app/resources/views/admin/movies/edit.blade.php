@extends('admin.cinema.layout')
@section('title', 'Ubah Film')
@section('heading', 'Ubah Film')
@section('description', 'Perbarui genre, durasi, rating, sinopsis, atau status film.')
@section('content')
<section class="admin-records">
    <div class="records-heading"><span class="admin-eyebrow">KATALOG BIOSKOP</span><h2>{{ $movie->title }}</h2></div>
    @include('admin.movies._form', ['movie' => $movie])
</section>
@endsection
