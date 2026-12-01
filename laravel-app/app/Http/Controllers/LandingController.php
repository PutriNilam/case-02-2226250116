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

        $nowShowing = config('movies.now_showing');
        $comingSoon = config('movies.coming_soon');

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
}
