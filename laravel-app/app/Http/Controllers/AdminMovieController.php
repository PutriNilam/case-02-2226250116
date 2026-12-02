<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\MovieSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminMovieController extends Controller
{
    public function index(): View
    {
        return view('admin.movies.index', [
            'movies' => Movie::query()->withCount('schedules')->orderBy('title')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.movies.create', ['movie' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedMovie($request);
        $posterPath = $request->file('poster')?->storePublicly('movie-posters', 'public');
        if ($request->hasFile('poster') && ! is_string($posterPath)) {
            throw new \RuntimeException('Poster film gagal disimpan.');
        }
        if ($posterPath !== null) {
            $validated['poster_path'] = $posterPath;
        }
        unset($validated['poster'], $validated['remove_poster']);

        Movie::query()->create($validated);

        return redirect()->route('admin.films.index')->with('status', 'Film berhasil ditambahkan.');
    }

    public function edit(Movie $film): View
    {
        return view('admin.movies.edit', ['movie' => $film]);
    }

    public function update(Request $request, Movie $film): RedirectResponse
    {
        $validated = $this->validatedMovie($request, $film);
        $oldPosterPath = $film->poster_path;
        $posterPath = $request->file('poster')?->storePublicly('movie-posters', 'public');
        if ($request->hasFile('poster') && ! is_string($posterPath)) {
            throw new \RuntimeException('Poster film gagal disimpan.');
        }

        if ($posterPath !== null) {
            $validated['poster_path'] = $posterPath;
        } elseif ($request->boolean('remove_poster')) {
            $validated['poster_path'] = null;
        }
        unset($validated['poster'], $validated['remove_poster']);

        DB::transaction(function () use ($film, $validated): void {
            $film = Movie::query()->lockForUpdate()->findOrFail($film->id);
            $film->update($validated);

            foreach ($film->schedules()->with('bookings')->lockForUpdate()->get() as $schedule) {
                $start = Carbon::createFromFormat('Y-m-d H:i', $schedule->show_date->toDateString().' '.$schedule->starts_at);
                $end = $start->copy()->addMinutes($film->duration_minutes);
                if (! $end->isSameDay($start)) {
                    throw ValidationException::withMessages([
                        'duration_minutes' => "Durasi film membuat jadwal {$schedule->show_date->format('d M Y')} melewati hari berikutnya.",
                    ]);
                }

                $endsAt = $end->format('H:i');
                if ($schedule->ends_at !== $endsAt) {
                    $overlap = MovieSchedule::query()
                        ->where('studio_id', $schedule->studio_id)
                        ->whereDate('show_date', $schedule->show_date)
                        ->where('id', '!=', $schedule->id)
                        ->where('starts_at', '<', $endsAt)
                        ->where('ends_at', '>', $schedule->starts_at)
                        ->exists();
                    if ($overlap) {
                        throw ValidationException::withMessages([
                            'duration_minutes' => "Perubahan durasi bertabrakan dengan jadwal lain di {$schedule->studio->name}.",
                        ]);
                    }

                    $schedule->update(['ends_at' => $endsAt]);
                }

                foreach ($schedule->bookings as $booking) {
                    $bookingChanges = [
                        'movie_slug' => $film->slug,
                        'movie_title' => $film->title,
                        'ends_at' => $endsAt,
                    ];
                    if ($booking->ends_at !== $endsAt) {
                        $bookingChanges['schedule_changed_at'] = now();
                    }
                    $booking->update($bookingChanges);
                    $booking->seatHolds()->update(['movie_slug' => $film->slug]);
                }
            }
        });

        if ($oldPosterPath !== $film->fresh()->poster_path) {
            $this->deleteManagedPoster($oldPosterPath);
        }

        return redirect()->route('admin.films.index')->with('status', 'Film berhasil diperbarui.');
    }

    public function destroy(Movie $film): RedirectResponse
    {
        if ($film->schedules()->exists()) {
            return back()->withErrors(['movie' => 'Film tidak dapat dihapus selama masih memiliki jadwal.']);
        }

        $posterPath = $film->poster_path;
        $film->delete();
        $this->deleteManagedPoster($posterPath);

        return redirect()->route('admin.films.index')->with('status', 'Film berhasil dihapus.');
    }

    private function validatedMovie(Request $request, ?Movie $movie = null): array
    {
        return $request->validate([
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('movies', 'slug')->ignore($movie?->id)],
            'title' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:120'],
            'bahasa' => ['required', 'string', 'max:100'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'age_rating' => ['required', 'string', 'max:10'],
            'release_label' => ['nullable', 'string', 'max:80'],
            'release_date' => [$movie === null ? 'required' : 'nullable', 'date'],
            'price' => ['required', 'integer', 'min:1', 'max:10000000'],
            'status' => ['required', Rule::in(['showing', 'coming_soon', 'hidden'])],
            'synopsis' => ['nullable', 'string', 'max:5000'],
            'trailer_url' => [
                'nullable',
                'url',
                'max:2048',
                'regex:~^(https?://)?(www\.)?(youtube\.com/watch\?v=|youtube\.com/embed/|youtu\.be/)[A-Za-z0-9_-]{11}.*$~i',
            ],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_poster' => ['sometimes', 'boolean'],
        ], [
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'bahasa.required' => 'Isi bahasa film.',
            'bahasa.max' => 'Bahasa film maksimal 100 karakter.',
            'duration_minutes.max' => 'Durasi film maksimal 600 menit.',
            'trailer_url.regex' => 'Masukkan tautan trailer YouTube yang valid.',
            'poster.image' => 'Poster harus berupa gambar.',
            'poster.mimes' => 'Format poster harus JPG, PNG, atau WebP.',
            'poster.max' => 'Ukuran poster maksimal 5 MB.',
        ]);
    }

    private function deleteManagedPoster(?string $path): void
    {
        if ($path !== null && str_starts_with($path, 'movie-posters/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
