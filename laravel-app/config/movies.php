<?php

return [
    'now_showing' => [
        ['slug' => 'bayang-di-kota-tua', 'title' => 'Bayang di Kota Tua', 'genre' => 'Horor', 'rating' => 8.4, 'duration' => '112 mnt', 'duration_minutes' => 112, 'age' => '17+', 'price' => 45000, 'c1' => '#2b1b2e', 'c2' => '#9F5C64'],
        ['slug' => 'pulang-ke-pelabuhan', 'title' => 'Pulang ke Pelabuhan', 'genre' => 'Drama', 'rating' => 8.9, 'duration' => '124 mnt', 'duration_minutes' => 124, 'age' => '13+', 'price' => 45000, 'c1' => '#0f3b4c', 'c2' => '#e0a96d'],
        ['slug' => 'misi-kode-merah', 'title' => 'Misi Kode Merah', 'genre' => 'Aksi', 'rating' => 7.8, 'duration' => '131 mnt', 'duration_minutes' => 131, 'age' => '17+', 'price' => 50000, 'c1' => '#3a0d0d', 'c2' => '#e4572e'],
        ['slug' => 'senja-di-ujung-jalan', 'title' => 'Senja di Ujung Jalan', 'genre' => 'Romantis', 'rating' => 8.1, 'duration' => '105 mnt', 'duration_minutes' => 105, 'age' => '13+', 'price' => 45000, 'c1' => '#4a2040', 'c2' => '#f4a6a0'],
        ['slug' => 'petualangan-bimo', 'title' => 'Petualangan Bimo', 'genre' => 'Animasi', 'rating' => 9.0, 'duration' => '98 mnt', 'duration_minutes' => 98, 'age' => 'SU', 'price' => 40000, 'c1' => '#12355b', 'c2' => '#6ec6ca'],
        ['slug' => 'tawa-di-pasar-malam', 'title' => 'Tawa di Pasar Malam', 'genre' => 'Komedi', 'rating' => 7.6, 'duration' => '101 mnt', 'duration_minutes' => 101, 'age' => '13+', 'price' => 40000, 'c1' => '#3d2c00', 'c2' => '#f2c14e'],
        ['slug' => 'garis-waktu', 'title' => 'Garis Waktu', 'genre' => 'Fiksi Ilmiah', 'rating' => 8.3, 'duration' => '138 mnt', 'duration_minutes' => 138, 'age' => '13+', 'price' => 50000, 'c1' => '#0b1d3a', 'c2' => '#7b6cf6'],
        ['slug' => 'rumah-nomor-13', 'title' => 'Rumah Nomor 13', 'genre' => 'Thriller', 'rating' => 7.9, 'duration' => '116 mnt', 'duration_minutes' => 116, 'age' => '17+', 'price' => 45000, 'c1' => '#1c1c1c', 'c2' => '#8d99ae'],
    ],
    'coming_soon' => [
        ['slug' => 'bts-world-tour-arirang-in-jakarta-live-viewing', 'title' => 'BTS Arirang World Tour', 'genre' => 'Konser', 'release' => '4 Des 2026', 'age' => 'SU', 'price' => 75000, 'duration_minutes' => 120, 'c1' => '#1a0b3b', 'c2' => '#ff4fa3'],
        ['slug' => 'dune-part-three', 'title' => 'Dune: Part Three', 'genre' => 'Fiksi Ilmiah/Petualangan', 'release' => '11 Des 2026', 'age' => '13+', 'price' => 50000, 'duration_minutes' => 150, 'c1' => '#06323f', 'c2' => '#3ec1d3'],
        ['slug' => 'jumanji-open-world', 'title' => 'jumanji : Open World', 'genre' => 'Petualangan', 'release' => '18 Des 2026', 'age' => '13+', 'price' => 50000, 'duration_minutes' => 120, 'c1' => '#3b2300', 'c2' => '#d4a017'],
        ['slug' => 'avengers-doomsday', 'title' => 'Avengers: Doomsday', 'genre' => 'Aksi/Petualangan', 'release' => '24 Des 2026', 'age' => 'SU', 'price' => 45000, 'duration_minutes' => 120, 'c1' => '#0d3b2e', 'c2' => '#e63946'],
        ['slug' => 'the-lord-of-the-rings', 'title' => 'The Lord of the Rings', 'genre' => 'Fantasi/Petualangan', 'release' => '31 Des 2026', 'age' => '13+', 'price' => 45000, 'duration_minutes' => 120, 'c1' => '#2d1e4f', 'c2' => '#ffd166'],
    ],
    'hero_only' => [
        ['slug' => 'hunger-games-sunrise-on-the-reaping', 'title' => 'The Hunger Games: Sunrise on the Reaping', 'genre' => 'Action/Adventure', 'price' => 45000, 'duration_minutes' => 158],
        ['slug' => 'narnia-the-magicians-nephew', 'title' => "Narnia: The Magician's Nephew", 'genre' => 'Fantasy/Adventure', 'price' => 45000, 'duration_minutes' => 120],
    ],
    'showtime' => '13:00',
    'seat_count' => 20,
    'payment_hold_minutes' => 15,
    'bca_virtual_account' => env('BCA_VIRTUAL_ACCOUNT', '8530387063'),
    'booking_days_ahead' => 7,
];
