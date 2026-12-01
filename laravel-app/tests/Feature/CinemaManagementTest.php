<?php

namespace Tests\Feature;

use App\Models\Movie;
use App\Models\MovieSchedule;
use App\Models\Studio;
use App\Models\StudioSeat;
use App\Models\TicketBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CinemaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_movies_studios_and_schedules_and_prevent_overlaps(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);
        $this->get(route('admin.films.index'))->assertOk();
        $this->get(route('admin.films.create'))
            ->assertOk()
            ->assertSee('Sedang tayang')
            ->assertSee('Coming soon')
            ->assertSee('Sembunyikan');
        $this->get(route('admin.studios.index'))->assertOk();
        $this->get(route('admin.studios.create'))->assertOk();
        $this->get(route('admin.schedules.index'))->assertOk();
        $this->get(route('admin.schedules.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.films.store'), [
            'slug' => 'film-baru',
            'title' => 'Film Baru',
            'genre' => 'Drama',
            'duration_minutes' => 110,
            'rating' => '8.1',
            'age_rating' => '13+',
            'release_label' => 'Desember 2026',
            'release_date' => '2026-12-24',
            'price' => 50000,
            'status' => 'showing',
            'synopsis' => 'Sinopsis film.',
            'trailer_url' => 'https://youtu.be/AbCdEfGhijk',
            'poster' => UploadedFile::fake()->image('poster-lama.jpg'),
        ])->assertRedirect(route('admin.films.index'));

        $movie = Movie::query()->where('slug', 'film-baru')->firstOrFail();
        $oldPosterPath = $movie->poster_path;
        Storage::disk('public')->assertExists($oldPosterPath);
        $this->actingAs($admin)->get(route('admin.films.edit', $movie))->assertOk();
        $this->actingAs($admin)->put(route('admin.films.update', $movie), [
            'slug' => 'film-baru',
            'title' => 'Film Baru Diperbarui',
            'genre' => 'Drama',
            'duration_minutes' => 110,
            'rating' => '8.2',
            'age_rating' => '13+',
            'release_label' => 'Desember 2026',
            'release_date' => '2026-12-24',
            'price' => 55000,
            'status' => 'showing',
            'synopsis' => 'Sinopsis baru.',
            'trailer_url' => 'https://www.youtube.com/watch?v=AbCdEfGhijk',
            'poster' => UploadedFile::fake()->image('poster-baru.png'),
        ])->assertRedirect(route('admin.films.index'));
        $this->assertSame('Film Baru Diperbarui', $movie->fresh()->title);
        $this->assertNotSame($oldPosterPath, $movie->fresh()->poster_path);
        Storage::disk('public')->assertMissing($oldPosterPath);
        Storage::disk('public')->assertExists($movie->fresh()->poster_path);

        $this->actingAs($admin)->post(route('admin.studios.store'), [
            'name' => 'Studio Uji',
            'description' => 'Studio untuk pengujian.',
            'is_active' => '1',
            'seat_numbers' => "A1\nA2\nB1",
        ])->assertRedirect(route('admin.studios.index'));

        $studio = Studio::query()->where('name', 'Studio Uji')->firstOrFail();
        $this->assertDatabaseCount('studio_seats', 23);
        $this->actingAs($admin)->get(route('admin.studios.edit', $studio))->assertOk();

        $showDate = $movie->release_date->copy()->addDays(2)->toDateString();
        $this->actingAs($admin)->post(route('admin.schedules.store'), [
            'movie_id' => $movie->id,
            'studio_id' => $studio->id,
            'show_date' => $showDate,
            'starts_at' => '13:00',
        ])->assertRedirect(route('admin.schedules.index'));

        $schedule = MovieSchedule::query()->where('studio_id', $studio->id)->firstOrFail();
        $this->assertSame('14:50', $schedule->ends_at);
        $this->actingAs($admin)->get(route('admin.schedules.edit', $schedule))->assertOk();

        $this->actingAs($admin)->put(route('admin.films.update', $movie), [
            'slug' => 'film-baru',
            'title' => 'Film Baru Diperbarui',
            'genre' => 'Drama',
            'duration_minutes' => 115,
            'rating' => '8.2',
            'age_rating' => '13+',
            'release_label' => 'Desember 2026',
            'price' => 55000,
            'status' => 'showing',
            'synopsis' => 'Sinopsis baru.',
        ])->assertRedirect(route('admin.films.index'));
        $this->assertSame('14:55', $schedule->fresh()->ends_at);

        $this->actingAs($admin)->post(route('admin.schedules.store'), [
            'movie_id' => $movie->id,
            'studio_id' => $studio->id,
            'show_date' => $showDate,
            'starts_at' => '14:00',
        ])->assertSessionHasErrors('starts_at');

        $this->actingAs($admin)->delete(route('admin.films.destroy', $movie))
            ->assertSessionHasErrors('movie');
        $this->actingAs($admin)->delete(route('admin.studios.destroy', $studio))
            ->assertSessionHasErrors('studio');

        $this->get(route('film.detail', 'film-baru'))
            ->assertOk()
            ->assertSee('Film Baru Diperbarui')
            ->assertSee('Sinopsis baru.')
            ->assertSee('24 Dec 2026')
            ->assertSee('https://www.youtube-nocookie.com/embed/AbCdEfGhijk?rel=0', false)
            ->assertSeeInOrder([
                'class="movie-detail-trailer"',
                'class="movie-detail-status"',
            ], false)
            ->assertSee(Storage::disk('public')->url($movie->fresh()->poster_path), false);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('film.detail', 'film-baru'), false)
            ->assertSeeInOrder([
                'class="btn btn-primary movie-card-detail" href="'.route('film.detail', 'film-baru').'"',
                'Detail Film',
                'class="btn btn-primary movie-card-booking" href="'.route('tiket.pesan', 'film-baru').'"',
                'Pesan Tiket',
            ], false);
    }

    public function test_one_booking_can_contain_multiple_passengers_and_maximum_is_ten(): void
    {
        $movie = Movie::query()->where('slug', 'dune-part-three')->firstOrFail();
        $studio = Studio::query()->firstOrFail();
        $schedule = $this->createSchedule($movie, $studio, today()->addDay()->toDateString());
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($user)->post(route('tiket.pesan.store', $movie->slug), [
            'schedule_id' => $schedule->id,
            'seat_numbers' => ['A1', 'A2'],
            'passengers' => [
                'A1' => ['name' => 'Penumpang Satu', 'email' => 'satu@example.com'],
                'A2' => ['name' => 'Penumpang Dua', 'email' => 'dua@example.com'],
            ],
        ])->assertRedirect();

        $booking = TicketBooking::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertSame(100000, $booking->amount);
        $this->assertSame(['A1', 'A2'], $booking->items()->orderBy('seat_number')->pluck('seat_number')->all());
        $this->assertSame(['Penumpang Satu', 'Penumpang Dua'], $booking->items()->orderBy('seat_number')->pluck('passenger_name')->all());

        $this->actingAs($admin)->patch(route('admin.bookings.approve', $booking))->assertRedirect();
        $this->assertSame(TicketBooking::STATUS_AWAITING_PAYMENT, $booking->fresh()->status);
        $this->assertDatabaseCount('ticket_seat_holds', 2);

        $tooManySeats = array_map(fn (int $number) => 'A'.$number, range(1, 11));
        $tooManyPassengers = [];
        foreach ($tooManySeats as $seat) {
            $tooManyPassengers[$seat] = ['name' => 'Penumpang '.$seat, 'email' => strtolower($seat).'@example.com'];
        }

        $this->actingAs($user)->post(route('tiket.pesan.store', $movie->slug), [
            'schedule_id' => $schedule->id,
            'seat_numbers' => $tooManySeats,
            'passengers' => $tooManyPassengers,
        ])->assertSessionHasErrors('seat_numbers');
        $this->assertSame(1, TicketBooking::query()->where('user_id', $user->id)->count());
    }

    public function test_changing_a_booked_schedule_updates_booking_hold_and_eticket_warning(): void
    {
        $movie = Movie::query()->where('slug', 'call-me-by-your-name')->firstOrFail();
        $originalStudio = Studio::query()->firstOrFail();
        $newStudio = Studio::query()->create(['name' => 'Studio Pindah', 'description' => null, 'is_active' => true]);
        foreach (range(1, 20) as $seatNumber) {
            StudioSeat::query()->create([
                'studio_id' => $newStudio->id,
                'seat_number' => 'A'.$seatNumber,
                'is_active' => true,
            ]);
        }

        $schedule = $this->createSchedule($movie, $originalStudio, today()->addDay()->toDateString());
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($user)->post(route('tiket.pesan.store', $movie->slug), [
            'schedule_id' => $schedule->id,
            'seat_numbers' => ['A1'],
            'passengers' => ['A1' => ['name' => 'Penumpang Satu', 'email' => 'satu@example.com']],
        ])->assertRedirect();
        $booking = TicketBooking::query()->where('user_id', $user->id)->firstOrFail();
        $this->actingAs($admin)->patch(route('admin.bookings.approve', $booking))->assertRedirect();
        $booking->update([
            'status' => TicketBooking::STATUS_PAID,
            'payment_submitted_at' => now(),
        ]);

        $newDate = today()->addDays(3)->toDateString();
        $this->actingAs($admin)->put(route('admin.schedules.update', $schedule), [
            'movie_id' => $movie->id,
            'studio_id' => $newStudio->id,
            'show_date' => $newDate,
            'starts_at' => '14:00',
        ])->assertRedirect(route('admin.schedules.index'));

        $booking->refresh();
        $booking->load('items');
        $item = $booking->items->firstOrFail();
        $hold = $booking->seatHolds()->firstOrFail();
        $this->assertSame($newDate, $booking->show_date->toDateString());
        $this->assertSame('14:00', $booking->starts_at);
        $this->assertNotNull($booking->schedule_changed_at);
        $this->assertSame($newStudio->id, $item->studioSeat->studio_id);
        $this->assertSame($item->studio_seat_id, $hold->studio_seat_id);

        $this->actingAs($user)->get(route('akun.status'))
            ->assertOk()
            ->assertSee('Perhatian: jadwal film berubah')
            ->assertSee('14:00–16:12');
    }

    public function test_admin_can_delete_a_film_and_its_uploaded_poster_when_it_has_no_schedules(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $posterPath = UploadedFile::fake()->image('to-delete.jpg')->storePublicly('movie-posters', 'public');
        $movie = Movie::query()->create([
            'slug' => 'film-untuk-dihapus',
            'title' => 'Film untuk dihapus',
            'genre' => 'Drama',
            'duration_minutes' => 100,
            'rating' => '7.5',
            'age_rating' => 'SU',
            'price' => 40000,
            'status' => 'coming_soon',
            'poster_path' => $posterPath,
        ]);

        $this->actingAs($admin)->delete(route('admin.films.destroy', $movie))
            ->assertRedirect(route('admin.films.index'));

        $this->assertDatabaseMissing('movies', ['id' => $movie->id]);
        Storage::disk('public')->assertMissing($posterPath);
    }

    public function test_admin_cannot_create_or_update_a_schedule_before_the_movie_release_date(): void
    {
        $admin = User::factory()->admin()->create();
        $releaseDate = today()->addDays(10);
        $movie = Movie::query()->create([
            'slug' => 'film-belum-rilis',
            'title' => 'Film Belum Rilis',
            'genre' => 'Drama',
            'duration_minutes' => 100,
            'age_rating' => 'SU',
            'release_date' => $releaseDate->toDateString(),
            'price' => 40000,
            'status' => 'coming_soon',
        ]);
        $studio = Studio::query()->firstOrFail();
        $beforeRelease = $releaseDate->copy()->subDay()->toDateString();
        $errorMessage = "Film ini baru rilis tanggal {$releaseDate->format('d M Y')}. Jadwal tidak boleh sebelum tanggal tersebut.";

        $this->followingRedirects()->actingAs($admin)->from(route('admin.schedules.create'))
            ->post(route('admin.schedules.store'), [
                'movie_id' => $movie->id,
                'studio_id' => $studio->id,
                'show_date' => $beforeRelease,
                'starts_at' => '13:00',
            ])
            ->assertOk()
            ->assertSee($errorMessage);

        $this->actingAs($admin)->post(route('admin.schedules.store'), [
            'movie_id' => $movie->id,
            'studio_id' => $studio->id,
            'show_date' => $releaseDate->toDateString(),
            'starts_at' => '13:00',
        ])->assertRedirect(route('admin.schedules.index'));
        $schedule = MovieSchedule::query()->where('movie_id', $movie->id)->firstOrFail();

        $this->followingRedirects()->actingAs($admin)->from(route('admin.schedules.edit', $schedule))
            ->put(route('admin.schedules.update', $schedule), [
                'movie_id' => $movie->id,
                'studio_id' => $studio->id,
                'show_date' => $beforeRelease,
                'starts_at' => '13:00',
            ])
            ->assertOk()
            ->assertSee($errorMessage);
        $this->assertSame($releaseDate->toDateString(), $schedule->fresh()->show_date->toDateString());
    }

    private function createSchedule(Movie $movie, Studio $studio, string $showDate): MovieSchedule
    {
        $startsAt = '13:00';
        $endsAt = Carbon::createFromFormat('Y-m-d H:i', "{$showDate} {$startsAt}")
            ->addMinutes($movie->duration_minutes)
            ->format('H:i');

        return MovieSchedule::query()->create([
            'movie_id' => $movie->id,
            'studio_id' => $studio->id,
            'show_date' => $showDate,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ]);
    }
}
