<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use App\Models\StudioSeat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminStudioController extends Controller
{
    public function index(): View
    {
        return view('admin.studios.index', [
            'studios' => Studio::query()->withCount(['seats', 'schedules'])->orderBy('name')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.studios.create', ['studio' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedStudio($request);

        DB::transaction(function () use ($validated): void {
            $studio = Studio::query()->create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            $this->syncSeats($studio, $validated['seat_numbers']);
        });

        return redirect()->route('admin.studios.index')->with('status', 'Studio dan kursinya berhasil ditambahkan.');
    }

    public function edit(Studio $studio): View
    {
        $studio->load('seats');

        return view('admin.studios.edit', compact('studio'));
    }

    public function update(Request $request, Studio $studio): RedirectResponse
    {
        $validated = $this->validatedStudio($request, $studio);

        DB::transaction(function () use ($studio, $validated): void {
            $studio->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $validated['is_active'] ?? false,
            ]);

            $this->syncSeats($studio, $validated['seat_numbers']);
        });

        return redirect()->route('admin.studios.index')->with('status', 'Studio dan kursinya berhasil diperbarui.');
    }

    public function destroy(Studio $studio): RedirectResponse
    {
        if ($studio->schedules()->exists() || $studio->seats()->where(function ($query): void {
            $query->whereHas('bookingItems')->orWhereHas('holds');
        })->exists()) {
            return back()->withErrors(['studio' => 'Studio tidak dapat dihapus karena masih digunakan jadwal atau tiket.']);
        }

        $studio->delete();

        return redirect()->route('admin.studios.index')->with('status', 'Studio berhasil dihapus.');
    }

    private function validatedStudio(Request $request, ?Studio $studio = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('studios', 'name')->ignore($studio?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'seat_numbers' => ['required', 'string', 'max:5000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $seatNumbers = collect(preg_split('/[\r\n,]+/', strtoupper($validated['seat_numbers'])))
            ->map(fn (string $seatNumber) => trim($seatNumber))
            ->filter()
            ->values();

        if ($seatNumbers->isEmpty() || $seatNumbers->count() > 300
            || $seatNumbers->contains(fn (string $seatNumber) => ! preg_match('/^[A-Z]{1,2}[0-9]{1,3}$/', $seatNumber))
            || $seatNumbers->unique()->count() !== $seatNumbers->count()) {
            throw ValidationException::withMessages([
                'seat_numbers' => 'Masukkan 1–300 nomor kursi unik (contoh A1, A2, B1), satu per baris atau dipisahkan koma.',
            ]);
        }

        $validated['seat_numbers'] = $seatNumbers->all();

        return $validated;
    }

    private function syncSeats(Studio $studio, array $seatNumbers): void
    {
        foreach ($seatNumbers as $seatNumber) {
            StudioSeat::query()->updateOrCreate(
                ['studio_id' => $studio->id, 'seat_number' => $seatNumber],
                ['is_active' => true],
            );
        }

        $removedSeats = $studio->seats()->whereNotIn('seat_number', $seatNumbers)->get();
        foreach ($removedSeats as $seat) {
            if ($seat->bookingItems()->exists() || $seat->holds()->exists()) {
                $seat->update(['is_active' => false]);
            } else {
                $seat->delete();
            }
        }
    }
}
