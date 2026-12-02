<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Movie;
use Illuminate\Support\Facades\Storage;

class LandingController extends Controller
{
    public function index()
    {
        $catalog = Movie::query()->where('status', '!=', 'hidden')->orderBy('title')->get()->keyBy('slug');
        $hero = collect([
            ['slug' => 'hunger-games-sunrise-on-the-reaping', 'title' => 'The Hunger Games: Sunrise on the Reaping', 'meta' => '2026 · Action/Adventure · 2j 38m', 'status' => 'showing', 'c1' => '#141414', 'c2' => '#c9a227', 'youtube' => 'https://youtu.be/CINFIAohu4U?si=7tyz28FO_-r6ortS'],
            ['slug' => 'narnia-the-magicians-nephew', 'title' => "Narnia: The Magician's Nephew", 'meta' => '2027 · Fantasy/Adventure', 'status' => 'soon', 'c1' => '#0b2a4a', 'c2' => '#7fd1e8', 'youtube' => 'https://youtu.be/gDJ-ini7fF0?si=q9VDJpGROGVNUyNp'],
            ['slug' => 'dune-part-three', 'title' => 'Dune: Part Three', 'meta' => '2026 · Sci-fi/Adventure · 2j 30m', 'status' => 'showing', 'c1' => '#3b1f0b', 'c2' => '#e6a15c', 'youtube' => 'https://youtu.be/uJqaGLmZpGo?si=c3KCqFL20I4O8ygD'],
        ])->filter(fn (array $slide) => $catalog->has($slide['slug']))
            ->map(function (array $slide) use ($catalog): array {
                $movie = $catalog->get($slide['slug']);
                $slide['title'] = $movie->title;
                $slide['meta'] = $movie->release_label
                    ? $movie->release_label.' · '.$movie->genre.' · '.floor($movie->duration_minutes / 60).'j '.($movie->duration_minutes % 60).'m'
                    : $movie->genre.' · '.$movie->duration_minutes.' menit';
                $slide['status'] = $movie->status === 'coming_soon' ? 'soon' : 'showing';
                $slide['age'] = $movie->age_rating;
                $slide['price'] = $movie->price;
                $slide['genre'] = $movie->genre;
                $slide['bahasa'] = $movie->bahasa;
                $slide['duration_minutes'] = $movie->duration_minutes;
                $slide['youtube'] = $movie->trailer_url;
                $slide['poster_url'] = $movie->poster_path ? Storage::disk('public')->url($movie->poster_path) : null;
                $slide['c1'] = $movie->color_primary ?: $slide['c1'];
                $slide['c2'] = $movie->color_secondary ?: $slide['c2'];

                return $slide;
            })->values()->all();

        $nowShowing = $catalog->where('status', 'showing')->map(fn (Movie $movie) => $this->cardMovie($movie))->values()->all();
        $comingSoon = $catalog->where('status', 'coming_soon')->map(fn (Movie $movie) => $this->cardMovie($movie))->values()->all();

        $promos = [
            ['tag' => 'Diskon',   'title' => 'Diskon 30% Tiket Hari Rabu',       'desc' => 'Nikmati potongan 30% untuk semua film setiap hari Rabu, tanpa syarat membership.', 'until' => 'Berlaku sampai 31 Des 2026', 'code' => 'RABUHEMAT'],
            ['tag' => 'Paket',    'title' => 'Paket Berdua Rp 80.000',           'desc' => 'Dua tiket reguler plus satu popcorn medium untuk nonton berdua.',                   'until' => 'Berlaku setiap akhir pekan', 'code' => 'BERDUA80'],
            ['tag' => 'Pelajar',  'title' => 'Tiket Pelajar Mulai Rp 30.000',    'desc' => 'Tunjukkan kartu pelajar atau mahasiswa saat menukar tiket di bioskop.',            'until' => 'Senin sampai Kamis',        'code' => 'PELAJAR30'],
        ];

        $announcements = Announcement::query()
            ->orderByDesc('announcement_date')
            ->orderByDesc('id')
            ->get();

        $cities = config('locations.cities');

        // Indeks untuk fitur pencarian (semua film, termasuk film di slider)
        $searchIndex = collect($hero)->map(fn ($m) => [
            'title' => $m['title'],
            'genre' => $m['meta'],
            'status' => $m['status'] === 'soon' ? 'Presale' : 'Tayang',
            'url' => route('film.detail', $m['slug']),
        ])
            ->merge(collect($nowShowing)->map(fn ($m) => [
                'title' => $m['title'], 'genre' => $m['genre'], 'status' => 'Tayang',
                'url' => route('film.detail', $m['slug']),
            ]))
            ->merge(collect($comingSoon)->map(fn ($m) => [
                'title' => $m['title'], 'genre' => $m['genre'], 'status' => 'Presale',
                'url' => route('film.detail', $m['slug']),
            ]))
            ->values();

        return view('welcome', compact('hero', 'nowShowing', 'comingSoon', 'promos', 'announcements', 'cities', 'searchIndex'));
    }

    private function cardMovie(Movie $movie): array
    {
        return [
            'slug' => $movie->slug,
            'title' => $movie->title,
            'genre' => $movie->genre,
            'bahasa' => $movie->bahasa,
            'rating' => is_numeric($movie->rating) ? (float) $movie->rating : 0,
            'duration' => $movie->duration_minutes.' mnt',
            'duration_minutes' => $movie->duration_minutes,
            'age' => $movie->age_rating,
            'price' => $movie->price,
            'release' => $movie->release_date?->format('d M Y') ?: ($movie->release_label ?: 'Segera hadir'),
            'poster_url' => $movie->poster_path ? Storage::disk('public')->url($movie->poster_path) : null,
            'c1' => $movie->color_primary ?: '#0b3c5d',
            'c2' => $movie->color_secondary ?: '#6dd3ce',
        ];
    }
}
