<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - MyTiX</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="placeholder-page">
    <main class="placeholder-box">
        <h1>{{ $title }}</h1>
        @if ($slug)
            <p>Film: <strong>{{ str_replace('-', ' ', $slug) }}</strong></p>
        @endif
        <p>Halaman ini sedang dalam pengembangan.</p>
        <a class="btn btn-primary" href="{{ route('home') }}">Kembali ke Beranda</a>
    </main>
</body>
</html>
