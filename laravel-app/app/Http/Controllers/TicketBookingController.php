<?php

namespace App\Http\Controllers;

use App\Models\TicketBooking;
use App\Models\TicketSeatHold;
use App\Services\TicketBookingService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketBookingController extends Controller
{
    public function create(Request $request, string $slug, TicketBookingService $bookingService): View
    {
        $movie = $this->movies()->get($slug);
        abort_unless($movie, 404, 'Film tidak ditemukan.');

        [$firstDate, $lastDate] = $this->scheduleWindow();
        $validated = $request->validate([
            'date' => ['sometimes', 'date', 'after_or_equal:'.$firstDate, 'before_or_equal:'.$lastDate],
        ]);
        $showDate = $validated['date'] ?? $firstDate;

        $bookingService->expireDueHolds($slug, $showDate);

        $paidSeats = TicketSeatHold::query()
            ->where('movie_slug', $slug)
            ->whereDate('show_date', $showDate)
            ->whereHas('booking', fn ($query) => $query->where('status', TicketBooking::STATUS_PAID))
            ->pluck('seat_number')
            ->all();

        $startTime = Carbon::createFromFormat('H:i', config('movies.showtime'));
        $endTime = $startTime->copy()->addMinutes($movie['duration_minutes']);
        $dates = collect(range(0, (int) config('movies.booking_days_ahead') - 1))
            ->map(fn (int $offset) => Carbon::parse($firstDate)->addDays($offset));

        return view('tickets.create', [
            'movie' => $movie,
            'cities' => config('locations.cities'),
            'showDate' => $showDate,
            'dates' => $dates,
            'startTime' => $startTime->format('H:i'),
            'endTime' => $endTime->format('H:i'),
            'seatCount' => (int) config('movies.seat_count'),
            'availableSeatCount' => (int) config('movies.seat_count') - count($paidSeats),
            'paidSeats' => $paidSeats,
        ]);
    }

    public function store(Request $request, string $slug, TicketBookingService $bookingService): RedirectResponse
    {
        abort_if($request->user()->isAdmin(), 403, 'Akun admin tidak dapat memesan tiket.');

        $movie = $this->movies()->get($slug);
        abort_unless($movie, 404, 'Film tidak ditemukan.');

        [$firstDate, $lastDate] = $this->scheduleWindow();
        $validated = $request->validate([
            'show_date' => ['required', 'date', 'after_or_equal:'.$firstDate, 'before_or_equal:'.$lastDate],
            'seat_number' => ['required', Rule::in($this->seatNumbers())],
        ]);

        $bookingService->expireDueHolds($slug, $validated['show_date']);

        $paidSeat = TicketSeatHold::query()
            ->where('movie_slug', $slug)
            ->whereDate('show_date', $validated['show_date'])
            ->where('seat_number', $validated['seat_number'])
            ->whereHas('booking', fn ($query) => $query->where('status', TicketBooking::STATUS_PAID))
            ->exists();
        abort_if($paidSeat, 409, 'Kursi ini sudah terjual.');

        $startTime = Carbon::createFromFormat('H:i', config('movies.showtime'));
        $endTime = $startTime->copy()->addMinutes($movie['duration_minutes']);

        $booking = $request->user()->ticketBookings()->create([
            'movie_slug' => $slug,
            'movie_title' => $movie['title'],
            'show_date' => $validated['show_date'],
            'starts_at' => $startTime->format('H:i'),
            'ends_at' => $endTime->format('H:i'),
            'seat_number' => $validated['seat_number'],
            'amount' => $movie['price'],
            'status' => TicketBooking::STATUS_PENDING_REVIEW,
        ]);

        return redirect()->route('tiket.pemesanan.menunggu', $booking);
    }

    public function pending(Request $request, TicketBooking $booking): View|RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        if ($booking->status !== TicketBooking::STATUS_PENDING_REVIEW) {
            return redirect()->route('akun.status');
        }

        return view('tickets.pending', [
            'booking' => $booking,
            'cities' => config('locations.cities'),
        ]);
    }

    private function movies(): \Illuminate\Support\Collection
    {
        return collect(config('movies.now_showing'))
            ->merge(config('movies.coming_soon'))
            ->merge(config('movies.hero_only'))
            ->keyBy('slug');
    }

    private function seatNumbers(): array
    {
        return collect(range(1, (int) config('movies.seat_count')))
            ->map(fn (int $number) => 'A'.$number)
            ->all();
    }

    private function scheduleWindow(): array
    {
        $firstDate = today();
        $showStart = $firstDate->copy()->setTimeFromTimeString(config('movies.showtime'));

        if (now()->greaterThanOrEqualTo($showStart)) {
            $firstDate->addDay();
        }

        $lastDate = $firstDate->copy()->addDays((int) config('movies.booking_days_ahead') - 1);

        return [$firstDate->toDateString(), $lastDate->toDateString()];
    }
}
