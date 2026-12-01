<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\MovieSchedule;
use App\Models\TicketBooking;
use App\Models\TicketSeatHold;
use App\Services\TicketBookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TicketBookingController extends Controller
{
    public function create(Request $request, string $slug, TicketBookingService $bookingService): View
    {
        $movie = Movie::query()->where('slug', $slug)->where('status', '!=', 'hidden')->firstOrFail();
        $bookingService->expireDueHolds();

        $schedules = MovieSchedule::query()
            ->with('studio')
            ->where('movie_id', $movie->id)
            ->whereHas('studio', fn ($query) => $query->where('is_active', true))
            ->where(function ($query): void {
                $query->whereDate('show_date', '>', today()->toDateString())
                    ->orWhere(function ($todayQuery): void {
                        $todayQuery->whereDate('show_date', today()->toDateString())
                            ->where('starts_at', '>', now()->format('H:i'));
                    });
            })
            ->orderBy('show_date')
            ->orderBy('starts_at')
            ->get();

        $validated = $request->validate([
            'schedule_id' => ['sometimes', 'integer', Rule::in($schedules->pluck('id')->all())],
        ]);
        $schedule = isset($validated['schedule_id'])
            ? $schedules->firstWhere('id', (int) $validated['schedule_id'])
            : $schedules->first();

        if ($schedule) {
            $schedule->load(['studio.seats' => fn ($query) => $query->where('is_active', true)->orderBy('seat_number')]);
            $heldSeatIds = TicketSeatHold::query()
                ->where('schedule_id', $schedule->id)
                ->whereHas('booking', fn ($query) => $query->whereIn('status', [
                    TicketBooking::STATUS_AWAITING_PAYMENT,
                    TicketBooking::STATUS_PAYMENT_PENDING,
                    TicketBooking::STATUS_PAID,
                ]))
                ->pluck('studio_seat_id')
                ->all();
            $unavailableSeatIds = array_fill_keys($heldSeatIds, true);
        } else {
            $unavailableSeatIds = [];
        }

        return view('tickets.create', [
            'movie' => $movie,
            'cities' => config('locations.cities'),
            'schedules' => $schedules,
            'schedule' => $schedule,
            'unavailableSeatIds' => $unavailableSeatIds,
        ]);
    }

    public function store(Request $request, string $slug, TicketBookingService $bookingService): RedirectResponse
    {
        abort_if($request->user()->isAdmin(), 403, 'Akun admin tidak dapat memesan tiket.');

        $movie = Movie::query()->where('slug', $slug)->where('status', '!=', 'hidden')->firstOrFail();
        $validated = $request->validate([
            'schedule_id' => ['required', 'integer', 'exists:movie_schedules,id'],
            'seat_numbers' => ['required', 'array', 'min:1', 'max:10'],
            'seat_numbers.*' => ['required', 'string', 'max:8', 'distinct'],
            'passengers' => ['required', 'array'],
            'passengers.*.name' => ['required', 'string', 'max:255'],
            'passengers.*.email' => ['required', 'email', 'max:255'],
        ], [
            'seat_numbers.required' => 'Pilih setidaknya satu kursi.',
            'seat_numbers.max' => 'Maksimal 10 kursi dalam satu pesanan.',
            'seat_numbers.*.distinct' => 'Kursi tidak boleh dipilih lebih dari satu kali.',
            'passengers.*.name.required' => 'Nama penumpang harus diisi untuk setiap kursi.',
            'passengers.*.email.required' => 'Email penumpang harus diisi untuk setiap kursi.',
            'passengers.*.email.email' => 'Masukkan email penumpang yang valid.',
        ]);

        $schedule = MovieSchedule::query()
            ->with('studio')
            ->where('movie_id', $movie->id)
            ->whereHas('studio', fn ($query) => $query->where('is_active', true))
            ->findOrFail($validated['schedule_id']);

        if ($schedule->show_date->lt(today()) || ($schedule->show_date->isToday() && $schedule->starts_at <= now()->format('H:i'))) {
            throw ValidationException::withMessages([
                'schedule_id' => 'Jadwal ini sudah dimulai. Pilih jadwal lain.',
            ]);
        }

        $seatNumbers = array_values(array_unique($validated['seat_numbers']));
        $passengers = $validated['passengers'];
        $passengerSeatNumbers = array_keys($passengers);
        sort($seatNumbers);
        sort($passengerSeatNumbers);

        if ($seatNumbers !== $passengerSeatNumbers) {
            throw ValidationException::withMessages([
                'passengers' => 'Isi nama dan email penumpang untuk setiap kursi yang dipilih.',
            ]);
        }

        foreach ($passengers as &$passenger) {
            $passenger['name'] = trim($passenger['name']);
            $passenger['email'] = trim($passenger['email']);
        }
        unset($passenger);

        $bookingService->expireDueHolds($movie->slug, $schedule->show_date->toDateString());
        $booking = $bookingService->createBooking(
            $request->user(),
            $movie,
            $schedule,
            array_intersect_key($passengers, array_flip($validated['seat_numbers'])),
        );

        return redirect()->route('tiket.pemesanan.menunggu', $booking);
    }

    public function pending(Request $request, TicketBooking $booking): View|RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        if ($booking->status !== TicketBooking::STATUS_PENDING_REVIEW) {
            return redirect()->route('akun.status');
        }

        $booking->load('items');

        return view('tickets.pending', [
            'booking' => $booking,
            'cities' => config('locations.cities'),
        ]);
    }
}
