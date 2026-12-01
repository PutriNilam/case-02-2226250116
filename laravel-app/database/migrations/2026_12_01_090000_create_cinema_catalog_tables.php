<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('title');
            $table->string('genre');
            $table->unsignedSmallInteger('duration_minutes');
            $table->string('rating', 20)->nullable();
            $table->string('age_rating', 10)->default('SU');
            $table->string('release_label')->nullable();
            $table->unsignedInteger('price');
            $table->string('status', 20)->default('showing')->index();
            $table->text('synopsis')->nullable();
            $table->string('poster_path')->nullable();
            $table->string('color_primary', 20)->nullable();
            $table->string('color_secondary', 20)->nullable();
            $table->timestamps();
        });

        Schema::create('studios', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('studio_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('studio_id')->constrained()->cascadeOnDelete();
            $table->string('seat_number', 8);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['studio_id', 'seat_number']);
        });

        Schema::create('movie_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->restrictOnDelete();
            $table->foreignId('studio_id')->constrained()->restrictOnDelete();
            $table->date('show_date')->index();
            $table->string('starts_at', 5);
            $table->string('ends_at', 5);
            $table->timestamps();
            $table->index(['studio_id', 'show_date', 'starts_at']);
        });

        $catalog = collect(config('movies.now_showing', []))
            ->map(fn (array $movie) => $movie + ['status' => 'showing'])
            ->merge(collect(config('movies.coming_soon', []))
                ->map(fn (array $movie) => $movie + ['status' => 'coming_soon']))
            ->merge(collect(config('movies.hero_only', []))
                ->map(fn (array $movie) => $movie + ['status' => 'showing']))
            ->unique('slug')
            ->values();

        foreach ($catalog as $movie) {
            DB::table('movies')->insert([
                'slug' => $movie['slug'],
                'title' => $movie['title'],
                'genre' => $movie['genre'],
                'duration_minutes' => $movie['duration_minutes'],
                'rating' => $movie['rating'] ?? null,
                'age_rating' => $movie['age'] ?? 'SU',
                'release_label' => $movie['release'] ?? null,
                'price' => $movie['price'],
                'status' => $movie['status'],
                'synopsis' => $movie['synopsis'] ?? null,
                'poster_path' => null,
                'color_primary' => $movie['c1'] ?? null,
                'color_secondary' => $movie['c2'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $studioId = DB::table('studios')->insertGetId([
            'name' => 'Studio 1',
            'description' => 'Studio awal MyTiket',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        for ($number = 1; $number <= 20; $number++) {
            DB::table('studio_seats')->insert([
                'studio_id' => $studioId,
                'seat_number' => 'A'.$number,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $legacyBookings = DB::table('ticket_bookings')->get();
        foreach ($legacyBookings as $booking) {
            $movieId = DB::table('movies')->where('slug', $booking->movie_slug)->value('id');

            if (! $movieId) {
                $movieId = DB::table('movies')->insertGetId([
                    'slug' => $booking->movie_slug,
                    'title' => $booking->movie_title,
                    'genre' => 'Belum dikategorikan',
                    'duration_minutes' => 1,
                    'age_rating' => 'SU',
                    'price' => $booking->amount,
                    'status' => 'showing',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $seatExists = DB::table('studio_seats')
                ->where('studio_id', $studioId)
                ->where('seat_number', $booking->seat_number)
                ->exists();

            if (! $seatExists) {
                DB::table('studio_seats')->insert([
                    'studio_id' => $studioId,
                    'seat_number' => $booking->seat_number,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $scheduleExists = DB::table('movie_schedules')
                ->where('movie_id', $movieId)
                ->where('studio_id', $studioId)
                ->where('show_date', $booking->show_date)
                ->where('starts_at', $booking->starts_at)
                ->exists();

            if (! $scheduleExists) {
                DB::table('movie_schedules')->insert([
                    'movie_id' => $movieId,
                    'studio_id' => $studioId,
                    'show_date' => $booking->show_date,
                    'starts_at' => $booking->starts_at,
                    'ends_at' => $booking->ends_at,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('movie_schedules');
        Schema::dropIfExists('studio_seats');
        Schema::dropIfExists('studios');
        Schema::dropIfExists('movies');
    }
};
