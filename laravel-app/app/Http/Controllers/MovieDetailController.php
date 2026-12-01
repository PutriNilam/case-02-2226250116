<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MovieDetailController extends Controller
{
    public function show(string $slug): View
    {
        $movie = Movie::query()->where('slug', $slug)->where('status', '!=', 'hidden')->firstOrFail();
        $trailerId = $this->youtubeVideoId($movie->trailer_url);
        $posterUrl = $movie->poster_path
            ? Storage::disk('public')->url($movie->poster_path)
            : (file_exists(public_path('images/posters/'.$movie->slug.'.jpg'))
                ? asset('images/posters/'.$movie->slug.'.jpg')
                : null);

        return view('movies.show', [
            'movie' => $movie,
            'posterUrl' => $posterUrl,
            'trailerEmbedUrl' => $trailerId ? 'https://www.youtube-nocookie.com/embed/'.$trailerId.'?rel=0' : null,
            'releaseDateLabel' => $movie->release_date?->format('d M Y') ?: ($movie->release_label ?: 'Belum diumumkan'),
            'cities' => config('locations.cities'),
        ]);
    }

    private function youtubeVideoId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $parts = parse_url($url);
        if (! is_array($parts)) {
            return null;
        }
        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');
        $videoId = null;

        if ($host === 'youtu.be' || $host === 'www.youtu.be') {
            $videoId = explode('/', $path)[0] ?? null;
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            parse_str($parts['query'] ?? '', $query);
            $videoId = $query['v'] ?? (preg_match('~^(?:embed|shorts)/([A-Za-z0-9_-]{11})$~', $path, $matches) ? $matches[1] : null);
        }

        return is_string($videoId) && preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId) ? $videoId : null;
    }
}
