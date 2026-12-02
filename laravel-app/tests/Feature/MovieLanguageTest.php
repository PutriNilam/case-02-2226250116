<?php

namespace Tests\Feature;

use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovieLanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_a_movie_language_and_it_is_shown_on_the_detail_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.films.create'))
            ->assertOk()
            ->assertSee('name="bahasa"', false)
            ->assertSee('Contoh: Indonesia, Inggris, Korea');

        $this->actingAs($admin)
            ->post(route('admin.films.store'), [
                'slug' => 'film-berbahasa-korea',
                'title' => 'Film Berbahasa Korea',
                'genre' => 'Drama',
                'bahasa' => 'Korea',
                'duration_minutes' => 120,
                'age_rating' => '13+',
                'release_date' => '2026-12-01',
                'price' => 50000,
                'status' => 'showing',
            ])
            ->assertRedirect(route('admin.films.index'));

        $this->assertDatabaseHas('movies', [
            'slug' => 'film-berbahasa-korea',
            'bahasa' => 'Korea',
        ]);

        $this->get(route('film.detail', 'film-berbahasa-korea'))
            ->assertOk()
            ->assertSee('class="poster-language">Korea</span>', false)
            ->assertSee('<dt>Bahasa</dt><dd>Korea</dd>', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('class="poster-language">Korea</span>', false);
    }

    public function test_movie_language_is_required(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.films.store'), [
                'slug' => 'film-tanpa-bahasa',
                'title' => 'Film Tanpa Bahasa',
                'genre' => 'Drama',
                'duration_minutes' => 120,
                'age_rating' => '13+',
                'release_date' => '2026-12-01',
                'price' => 50000,
                'status' => 'showing',
            ])
            ->assertSessionHasErrors('bahasa');

        $this->assertDatabaseMissing('movies', ['slug' => 'film-tanpa-bahasa']);
    }

    public function test_hero_slider_shows_short_language_codes_next_to_the_status(): void
    {
        $movie = Movie::query()->where('slug', 'dune-part-three')->firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<span class="pill pill-language" title="Bahasa Inggris">ENG</span>', false);

        $movie->update(['bahasa' => 'Indonesia']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<span class="pill pill-language" title="Bahasa Indonesia">IND</span>', false);
    }
}
