<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\MovieSchedule;
use App\Models\Studio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminScheduleController extends Controller
{
    public function index(): View
    {
        return view('admin.schedules.index', [
            'schedules' => MovieSchedule::query()
                ->with(['movie', 'studio'])
                ->withCount('bookings')
                ->orderByDesc('show_date')
                ->orderBy('starts_at')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.schedules.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedSchedule($request);
        $movie = Movie::query()->findOrFail($validated['movie_id']);
        $this->ensureOnOrAfterReleaseDate($movie, $validated['show_date']);
        $endsAt = $this->endTime($validated['show_date'], $validated['starts_at'], $movie->duration_minutes);
        $this->ensureNoOverlap($validated['studio_id'], $validated['show_date'], $validated['starts_at'], $endsAt);

        MovieSchedule::query()->create($validated + ['ends_at' => $endsAt]);

        return redirect()->route('admin.schedules.index')->with('status', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(MovieSchedule $schedule): View
    {
        $schedule->load(['movie', 'studio']);
        $formData = $this->formData($schedule);
        if ($schedule->movie->status === 'hidden') {
            $formData['movies']->prepend($schedule->movie);
        }

        return view('admin.schedules.edit', $formData + ['schedule' => $schedule]);
    }

    public function update(Request $request, MovieSchedule $schedule): RedirectResponse
    {
        $validated = $this->validatedSchedule($request, $schedule);
        $movie = Movie::query()->findOrFail($validated['movie_id']);
        $this->ensureOnOrAfterReleaseDate($movie, $validated['show_date']);
        $endsAt = $this->endTime($validated['show_date'], $validated['starts_at'], $movie->duration_minutes);

        DB::transaction(function () use ($schedule, $validated, $movie, $endsAt): void {
            $schedule = MovieSchedule::query()->lockForUpdate()->findOrFail($schedule->id);
            $bookings = $schedule->bookings()->with('items')->lockForUpdate()->get();

            if ($bookings->isNotEmpty() && (int) $validated['movie_id'] !== $schedule->movie_id) {
                throw ValidationException::withMessages([
                    'movie_id' => 'Film tidak dapat diganti karena jadwal ini sudah memiliki pemesanan.',
                ]);
            }

            $scheduleChanged = $schedule->studio_id !== (int) $validated['studio_id']
                || $schedule->show_date->toDateString() !== $validated['show_date']
                || $schedule->starts_at !== $validated['starts_at']
                || $schedule->ends_at !== $endsAt;

            $this->ensureNoOverlap(
                (int) $validated['studio_id'],
                $validated['show_date'],
                $validated['starts_at'],
                $endsAt,
                $schedule->id,
            );

            $newStudioSeats = Studio::query()->findOrFail($validated['studio_id'])
                ->seats()
                ->get()
                ->keyBy('seat_number');

            foreach ($bookings as $booking) {
                foreach ($booking->items as $item) {
                    if (! $newStudioSeats->has($item->seat_number)) {
                        throw ValidationException::withMessages([
                            'studio_id' => "Studio baru tidak memiliki kursi {$item->seat_number} yang sudah dipesan.",
                        ]);
                    }
                }
            }

            $schedule->update($validated + ['ends_at' => $endsAt]);

            foreach ($bookings as $booking) {
                $items = $booking->items;
                foreach ($items as $item) {
                    $seat = $newStudioSeats->get($item->seat_number);
                    $item->update(['studio_seat_id' => $seat->id]);
                    $booking->seatHolds()->where('ticket_booking_item_id', $item->id)->update([
                        'schedule_id' => $schedule->id,
                        'studio_seat_id' => $seat->id,
                        'movie_slug' => $movie->slug,
                        'show_date' => $validated['show_date'],
                        'seat_number' => $item->seat_number,
                    ]);
                }

                $bookingChanges = [
                    'movie_slug' => $movie->slug,
                    'movie_title' => $movie->title,
                    'show_date' => $validated['show_date'],
                    'starts_at' => $validated['starts_at'],
                    'ends_at' => $endsAt,
                ];
                if ($scheduleChanged) {
                    $bookingChanges['schedule_changed_at'] = now();
                }
                $booking->update($bookingChanges);
            }
        });

        return redirect()->route('admin.schedules.index')->with('status', 'Jadwal diperbarui. Tiket terkait ikut diperbarui dan diberi pemberitahuan.');
    }

    public function destroy(MovieSchedule $schedule): RedirectResponse
    {
        if ($schedule->bookings()->exists()) {
            return back()->withErrors(['schedule' => 'Jadwal tidak dapat dihapus karena sudah memiliki pemesanan. Ubah jadwal agar tiket pelanggan ikut diperbarui.']);
        }

        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('status', 'Jadwal berhasil dihapus.');
    }

    private function formData(?MovieSchedule $schedule = null): array
    {
        return [
            'movies' => Movie::query()->where('status', '!=', 'hidden')->orderBy('title')->get(),
            'studios' => Studio::query()
                ->where(function ($query) use ($schedule): void {
                    $query->where('is_active', true);
                    if ($schedule !== null) {
                        $query->orWhereKey($schedule->studio_id);
                    }
                })
                ->withCount('seats')
                ->orderBy('name')
                ->get(),
        ];
    }

    private function validatedSchedule(Request $request, ?MovieSchedule $schedule = null): array
    {
        return $request->validate([
            'movie_id' => ['required', 'integer', 'exists:movies,id'],
            'studio_id' => [
                'required',
                'integer',
                Rule::exists('studios', 'id')->where(function ($query) use ($schedule): void {
                    $query->where('is_active', true);
                    if ($schedule !== null) {
                        $query->orWhere('id', $schedule->studio_id);
                    }
                }),
            ],
            'show_date' => ['required', 'date', 'after_or_equal:today'],
            'starts_at' => ['required', 'date_format:H:i'],
        ]);
    }

    private function endTime(string $showDate, string $startsAt, int $durationMinutes): string
    {
        $start = Carbon::createFromFormat('Y-m-d H:i', "{$showDate} {$startsAt}");
        $end = $start->copy()->addMinutes($durationMinutes);

        if (! $end->isSameDay($start)) {
            throw ValidationException::withMessages([
                'starts_at' => 'Jadwal harus selesai pada hari yang sama.',
            ]);
        }

        return $end->format('H:i');
    }

    private function ensureOnOrAfterReleaseDate(Movie $movie, string $showDate): void
    {
        if ($movie->release_date !== null && Carbon::parse($showDate)->lt($movie->release_date)) {
            throw ValidationException::withMessages([
                'show_date' => "Film ini baru rilis tanggal {$movie->release_date->format('d M Y')}. Jadwal tidak boleh sebelum tanggal tersebut.",
            ]);
        }
    }

    private function ensureNoOverlap(int $studioId, string $showDate, string $startsAt, string $endsAt, ?int $exceptId = null): void
    {
        $query = MovieSchedule::query()
            ->where('studio_id', $studioId)
            ->whereDate('show_date', $showDate);

        if ($exceptId !== null) {
            $query->where('id', '!=', $exceptId);
        }

        $overlap = $query->get(['starts_at', 'ends_at'])->contains(
            fn (MovieSchedule $existing) => $existing->starts_at < $endsAt && $existing->ends_at > $startsAt,
        );

        if ($overlap) {
            throw ValidationException::withMessages([
                'starts_at' => 'Jadwal bertabrakan dengan pemutaran lain di studio yang sama.',
            ]);
        }
    }
}
