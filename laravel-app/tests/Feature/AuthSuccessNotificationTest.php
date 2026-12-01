<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthSuccessNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_login_shows_a_dismissible_notification(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'password',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('home'))
            ->assertSessionHas('auth_success', 'Login berhasil.');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Login berhasil.')
            ->assertSee('data-auth-success-close', false)
            ->assertSee('auth-success-notice.js');
    }

    public function test_successful_registration_shows_a_dismissible_notification(): void
    {
        $this->post(route('register.store'), [
            'name' => 'New Member',
            'email' => 'new-member@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home'))
            ->assertSessionHas('auth_success', 'Pendaftaran berhasil dikirim dan sedang menunggu persetujuan admin.');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Pendaftaran berhasil dikirim dan sedang menunggu persetujuan admin.')
            ->assertSee('data-auth-success-close', false)
            ->assertSee('auth-success-notice.js');
    }

    public function test_admin_login_also_redirects_to_home(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('home'))
            ->assertSessionHas('auth_success', 'Login admin berhasil.');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Login admin berhasil.')
            ->assertSee('Dashboard Admin');
    }

    public function test_registration_form_includes_live_password_match_feedback(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('id="passwordMatchMessage"', false)
            ->assertSee('Password do not match')
            ->assertSee('register-password-match.js');
    }
}
