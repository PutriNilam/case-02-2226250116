<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_coming_soon_movies_show_the_requested_titles(): void
    {
        $response = $this->get('/');

        $response
            ->assertSee('BTS Arirang World Tour')
            ->assertSee('Dune: Part Three')
            ->assertSee('jumanji : Open World')
            ->assertSee('Avengers: Doomsday')
            ->assertSee('The Lord of the Rings')
            ->assertDontSee("BTS WORLD TOUR 'ARIRANG' IN JAKARTA: LIVE VIEWING")
            ->assertDontSee('Konser Bintang Dunia')
            ->assertDontSee('Laut dan Langit')
            ->assertDontSee('Warisan Sang Raja')
            ->assertDontSee('Natal di Bandung')
            ->assertDontSee('Malam Tahun Baru');
    }

    public function test_login_and_register_links_open_their_pages(): void
    {
        $this->get('/')
            ->assertSee(route('login'))
            ->assertSee(route('register'))
            ->assertSee('>Register</a>', false)
            ->assertDontSee('>Daftar</a>', false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<h1>Login</h1>', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('<h1>Create Account</h1>', false);
    }

    public function test_login_and_register_pages_show_the_required_fields(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_auth_pages_reuse_the_landing_navigation_and_footer(): void
    {
        foreach ([route('login'), route('register')] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('<header class="navbar" id="navbar">', false)
                ->assertSee('<footer class="footer">', false)
                ->assertSee('Pesan tiket bioskop online, cepat dan tanpa membership.');
        }
    }

    public function test_register_creates_a_user_with_a_hashed_password_and_logs_them_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Putri Nilam',
            'email' => 'putri@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Putri Nilam',
            'email' => 'putri@example.com',
        ]);
        $this->assertTrue(Hash::check('Password123!', User::where('email', 'putri@example.com')->firstOrFail()->password));
    }

    public function test_login_authenticates_an_existing_user(): void
    {
        $user = User::factory()->create([
            'email' => 'putri@example.com',
            'password' => 'Password123!',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'putri@example.com',
            'password' => 'Password123!',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_register_rejects_mismatched_password_confirmation(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Putri Nilam',
            'email' => 'putri@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Different123!',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'putri@example.com']);
    }
}
