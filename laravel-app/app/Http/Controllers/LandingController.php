<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    public function index()
    {
        // Film yang tampil di slider hero (status: showing = sedang tayang, soon = coming soon + presale).
        // Untuk poster asli: public/images/posters/{slug}.jpg
        $hero = [
            ['slug' => 'hunger-games-sunrise-on-the-reaping', 'title' => 'The Hunger Games: Sunrise on the Reaping', 'meta' => '2026 · Action/Adventure · 2j 38m', 'status' => 'showing', 'c1' => '#141414', 'c2' => '#c9a227'],
            ['slug' => 'narnia-the-magicians-nephew',          'title' => "Narnia: The Magician's Nephew",            'meta' => '2027 · Fantasy/Adventure',          'status' => 'soon',    'c1' => '#0b2a4a', 'c2' => '#7fd1e8'],
            ['slug' => 'dune-part-three',                      'title' => 'Dune: Part Three',                         'meta' => '2026 · Sci-fi/Adventure · 2j 30m',  'status' => 'showing', 'c1' => '#3b1f0b', 'c2' => '#e6a15c'],
        ];

        // Data contoh. Nanti ganti dengan query ke database (model Film, Promo).
        $nowShowing = [
            ['slug' => 'bayang-di-kota-tua',  'title' => 'Bayang di Kota Tua',  'genre' => 'Horor',   'rating' => 8.4, 'duration' => '112 mnt', 'age' => '17+', 'price' => 45000, 'c1' => '#2b1b2e', 'c2' => '#9F5C64'],
            ['slug' => 'pulang-ke-pelabuhan', 'title' => 'Pulang ke Pelabuhan', 'genre' => 'Drama',   'rating' => 8.9, 'duration' => '124 mnt', 'age' => '13+', 'price' => 45000, 'c1' => '#0f3b4c', 'c2' => '#e0a96d'],
            ['slug' => 'misi-kode-merah',     'title' => 'Misi Kode Merah',     'genre' => 'Aksi',    'rating' => 7.8, 'duration' => '131 mnt', 'age' => '17+', 'price' => 50000, 'c1' => '#3a0d0d', 'c2' => '#e4572e'],
            ['slug' => 'senja-di-ujung-jalan', 'title' => 'Senja di Ujung Jalan', 'genre' => 'Romantis', 'rating' => 8.1, 'duration' => '105 mnt', 'age' => '13+', 'price' => 45000, 'c1' => '#4a2040', 'c2' => '#f4a6a0'],
            ['slug' => 'petualangan-bimo',    'title' => 'Petualangan Bimo',    'genre' => 'Animasi', 'rating' => 9.0, 'duration' => '98 mnt',  'age' => 'SU',  'price' => 40000, 'c1' => '#12355b', 'c2' => '#6ec6ca'],
            ['slug' => 'tawa-di-pasar-malam', 'title' => 'Tawa di Pasar Malam', 'genre' => 'Komedi',  'rating' => 7.6, 'duration' => '101 mnt', 'age' => '13+', 'price' => 40000, 'c1' => '#3d2c00', 'c2' => '#f2c14e'],
            ['slug' => 'garis-waktu',         'title' => 'Garis Waktu',         'genre' => 'Fiksi Ilmiah', 'rating' => 8.3, 'duration' => '138 mnt', 'age' => '13+', 'price' => 50000, 'c1' => '#0b1d3a', 'c2' => '#7b6cf6'],
            ['slug' => 'rumah-nomor-13',      'title' => 'Rumah Nomor 13',      'genre' => 'Thriller', 'rating' => 7.9, 'duration' => '116 mnt', 'age' => '17+', 'price' => 45000, 'c1' => '#1c1c1c', 'c2' => '#8d99ae'],
        ];

        $comingSoon = [
            ['slug' => 'bts-world-tour-arirang-in-jakarta-live-viewing', 'title' => 'BTS Arirang World Tour', 'genre' => 'Konser', 'release' => '4 Des 2026', 'age' => 'SU', 'price' => 75000, 'c1' => '#1a0b3b', 'c2' => '#ff4fa3'],
            ['slug' => 'dune-part-three', 'title' => 'Dune: Part Three', 'genre' => 'Fiksi Ilmiah/Petualangan', 'release' => '11 Des 2026', 'age' => '13+', 'price' => 50000, 'c1' => '#06323f', 'c2' => '#3ec1d3'],
            ['slug' => 'jumanji-open-world', 'title' => 'jumanji : Open World', 'genre' => 'Petualangan', 'release' => '18 Des 2026', 'age' => '13+', 'price' => 50000, 'c1' => '#3b2300', 'c2' => '#d4a017'],
            ['slug' => 'avengers-doomsday', 'title' => 'Avengers: Doomsday', 'genre' => 'Aksi/Petualangan', 'release' => '24 Des 2026', 'age' => 'SU', 'price' => 45000, 'c1' => '#0d3b2e', 'c2' => '#e63946'],
            ['slug' => 'the-lord-of-the-rings', 'title' => 'The Lord of the Rings', 'genre' => 'Fantasi/Petualangan', 'release' => '31 Des 2026', 'age' => '13+', 'price' => 45000, 'c1' => '#2d1e4f', 'c2' => '#ffd166'],
        ];

        $promos = [
            ['tag' => 'Diskon',   'title' => 'Diskon 30% Tiket Hari Rabu',       'desc' => 'Nikmati potongan 30% untuk semua film setiap hari Rabu, tanpa syarat membership.', 'until' => 'Berlaku sampai 31 Des 2026', 'code' => 'RABUHEMAT'],
            ['tag' => 'Paket',    'title' => 'Paket Berdua Rp 80.000',           'desc' => 'Dua tiket reguler plus satu popcorn medium untuk nonton berdua.',                   'until' => 'Berlaku setiap akhir pekan', 'code' => 'BERDUA80'],
            ['tag' => 'Pelajar',  'title' => 'Tiket Pelajar Mulai Rp 30.000',    'desc' => 'Tunjukkan kartu pelajar atau mahasiswa saat menukar tiket di bioskop.',            'until' => 'Senin sampai Kamis',        'code' => 'PELAJAR30'],
        ];

        $announcements = [
            ['date' => '28 Nov 2026', 'text' => 'Penjualan tiket presale film bulan Desember sudah dibuka.'],
            ['date' => '25 Nov 2026', 'text' => 'Jadwal tayang akhir pekan diperbarui setiap Kamis pukul 10.00 WIB.'],
            ['date' => '20 Nov 2026', 'text' => 'Pembayaran kini mendukung transfer bank dan dompet digital.'],
        ];

        $cities = config('locations.cities');

        // Indeks untuk fitur pencarian (semua film, termasuk film di slider)
        $searchIndex = collect($hero)->map(fn ($m) => [
                'title'  => $m['title'],
                'genre'  => $m['meta'],
                'status' => $m['status'] === 'soon' ? 'Presale' : 'Tayang',
                'url'    => route('tiket.pesan', $m['slug']),
            ])
            ->merge(collect($nowShowing)->map(fn ($m) => [
                'title' => $m['title'], 'genre' => $m['genre'], 'status' => 'Tayang',
                'url'   => route('tiket.pesan', $m['slug']),
            ]))
            ->merge(collect($comingSoon)->map(fn ($m) => [
                'title' => $m['title'], 'genre' => $m['genre'], 'status' => 'Presale',
                'url'   => route('tiket.pesan', $m['slug']),
            ]))
            ->values();

        return view('welcome', compact('hero', 'nowShowing', 'comingSoon', 'promos', 'announcements', 'cities', 'searchIndex'));
    }

    // Halaman sementara sampai fitur login/register/pemesanan dibuat.
    public function placeholder(string $title, ?string $slug = null)
    {
        return view('landing.placeholder', ['title' => $title, 'slug' => $slug]);
    }
}
