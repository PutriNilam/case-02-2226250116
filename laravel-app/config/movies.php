<?php

return [
    'now_showing' => [
        ['slug' => 'call-me-by-your-name', 'title' => 'Call Me by Your Name', 'genre' => 'Romantis', 'rating' => 7.8, 'duration' => '132 mnt', 'duration_minutes' => 132, 'age' => '17+', 'price' => 45000, 'c1' => '#0a3d91', 'c2' => '#f5d90a'],
        ['slug' => 'the-devil-wears-prada', 'title' => 'The Devil Wears Prada', 'genre' => 'Komedi', 'rating' => 6.9, 'duration' => '109 mnt', 'duration_minutes' => 109, 'age' => '13+', 'price' => 45000, 'c1' => '#7a0c14', 'c2' => '#f2f2f2'],
        ['slug' => 'the-princess-diaries', 'title' => 'The Princess Diaries', 'genre' => 'Komedi', 'rating' => 6.3, 'duration' => '115 mnt', 'duration_minutes' => 115, 'age' => 'SU', 'price' => 40000, 'c1' => '#7ec8f0', 'c2' => '#e6338a'],
        ['slug' => 'pride-and-prejudice', 'title' => 'Pride & Prejudice', 'genre' => 'Romantis', 'rating' => 7.8, 'duration' => '129 mnt', 'duration_minutes' => 129, 'age' => '13+', 'price' => 45000, 'c1' => '#5a3a1a', 'c2' => '#f0c070'],
        ['slug' => 'little-women', 'title' => 'Little Women', 'genre' => 'Drama', 'rating' => 7.8, 'duration' => '135 mnt', 'duration_minutes' => 135, 'age' => '13+', 'price' => 45000, 'c1' => '#6b1d1d', 'c2' => '#e8dcc0'],
        ['slug' => 'the-summer-i-turned-pretty', 'title' => 'The Summer I Turned Pretty', 'genre' => 'Romantis', 'rating' => 7.2, 'duration' => '50 mnt', 'duration_minutes' => 50, 'age' => '13+', 'price' => 40000, 'c1' => '#0f6e7a', 'c2' => '#e9d8b4'],
        ['slug' => 'harry-potter-and-the-philosophers-stone', 'title' => "Harry Potter and the Philosopher's Stone", 'genre' => 'Fantasi', 'rating' => 7.6, 'duration' => '152 mnt', 'duration_minutes' => 152, 'age' => 'SU', 'price' => 50000, 'c1' => '#0b1f4a', 'c2' => '#e2b13c'],
        ['slug' => 'the-social-reckoning', 'title' => 'The Social Reckoning', 'genre' => 'Drama', 'rating' => 8.0, 'duration' => '130 mnt', 'duration_minutes' => 130, 'age' => '17+', 'price' => 50000, 'c1' => '#111111', 'c2' => '#8d99ae'],
        ['slug' => 'divergent', 'title' => 'Divergent', 'genre' => 'Fiksi Ilmiah', 'rating' => 6.7, 'duration' => '139 mnt', 'duration_minutes' => 139, 'age' => '13+', 'price' => 50000, 'c1' => '#1b2a5a', 'c2' => '#f08a5d'],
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
    'hero_trailers' => [
        'hunger-games-sunrise-on-the-reaping' => 'https://youtu.be/CINFIAohu4U?si=7tyz28FO_-r6ortS',
        'narnia-the-magicians-nephew' => 'https://youtu.be/gDJ-ini7fF0?si=q9VDJpGROGVNUyNp',
        'dune-part-three' => 'https://youtu.be/uJqaGLmZpGo?si=c3KCqFL20I4O8ygD',
    ],
    'showtime' => '13:00',
    'seat_count' => 20,
    'payment_hold_minutes' => 15,
    'bca_virtual_account' => env('BCA_VIRTUAL_ACCOUNT', '8530387063'),
    'booking_days_ahead' => 7,
];
