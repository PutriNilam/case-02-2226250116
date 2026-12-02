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

    public function test_location_navigation_does_not_show_placeholder_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="locBtn"', false)
            ->assertDontSee('id="location"> ... </div>', false)
            ->assertDontSee('@auth ... @else ... @endauth');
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
            ->assertSee('class="landing-auth-actions"', false)
            ->assertSee('>Sign Up</a>', false)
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

    public function test_register_creates_a_pending_user_without_logging_them_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Putri Nilam',
            'email' => 'putri@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'name' => 'Putri Nilam',
            'email' => 'putri@example.com',
            'role' => null,
            'registration_status' => 'pending',
        ]);
        $this->assertTrue(Hash::check('Password123!', User::where('email', 'putri@example.com')->firstOrFail()->password));

        $this->get('/')
            ->assertOk()
            ->assertSee(route('login'))
            ->assertSee(route('register'))
            ->assertDontSee('Putri Nilam')
            ->assertDontSee('Logout');
    }

    public function test_registration_pending_page_shows_guest_navigation_and_login_option(): void
    {
        $this->withSession(['registration_email' => 'putri@example.com'])
            ->get(route('register.pending'))
            ->assertOk()
            ->assertSee('Menunggu Verifikasi')
            ->assertSee('putri@example.com')
            ->assertSee(route('login'))
            ->assertSee(route('register'))
            ->assertSee('>Login</a>', false)
            ->assertSee('>Register</a>', false);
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

    public function test_pending_and_rejected_users_cannot_log_in(): void
    {
        $statuses = [
            User::STATUS_PENDING => 'Pendaftaran Anda masih menunggu persetujuan admin. Anda dapat login setelah akun disetujui.',
            User::STATUS_REJECTED => 'Pendaftaran Anda tidak disetujui admin, sehingga Anda tidak dapat login.',
        ];

        foreach ($statuses as $status => $message) {
            $user = User::factory()->create([
                'email' => "{$status}@example.com",
                'password' => 'Password123!',
                'registration_status' => $status,
            ]);

            $this->from(route('login'))
                ->post(route('login.store'), [
                    'email' => $user->email,
                    'password' => 'Password123!',
                ])
                ->assertRedirect(route('login'))
                ->assertSessionHasErrors(['email' => $message]);

            $this->assertGuest();
        }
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

    public function test_guest_sees_login_alert_markup_with_login_and_register_buttons(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="loginAlert"', false)
            ->assertSee('Anda harus login terlebih dahulu untuk memesan tiket.')
            ->assertSee('id="loginAlertLogin"', false)
            ->assertSee('id="loginAlertRegister"', false);
    }

    public function test_logged_in_user_does_not_get_login_alert(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertOk()
            ->assertDontSee('id="loginAlert"', false);
    }

    public function test_guest_is_redirected_to_login_when_opening_order_page_directly(): void
    {
        $this->get(route('tiket.pesan', 'dune-part-three'))
            ->assertRedirect(route('login'));
    }

    public function test_login_redirects_to_home_even_with_a_next_parameter(): void
    {
        $user = User::factory()->create(['password' => 'Password123!']);

        $this->get(route('login', ['next' => '/film/dune-part-three/pesan']))->assertOk();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'Password123!'])
            ->assertRedirect(route('home'));
    }

    public function test_next_parameter_rejects_external_urls(): void
    {
        $this->get(route('login', ['next' => '//evil.example.com']))->assertOk();

        $this->assertNull(session('url.intended'));
    }

    public function test_logged_in_user_can_open_order_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('tiket.pesan', 'dune-part-three'))
            ->assertOk();
    }

    // ===================== ROLE & VERIFIKASI PENDAFTARAN =====================

    public function test_register_cannot_set_role_or_status_via_form(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Hacker',
            'email' => 'hacker@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
            'registration_status' => 'approved',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'hacker@example.com',
            'role' => null,
            'registration_status' => 'pending',
        ]);
    }

    public function test_admin_and_approved_user_login_redirect_to_home(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'Password123!']);
        $user = User::factory()->create(['password' => 'Password123!']);

        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'Password123!'])
            ->assertRedirect(route('home'));

        $this->post(route('logout'));

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'Password123!'])
            ->assertRedirect(route('home'));
    }

    public function test_user_with_null_role_is_treated_as_regular_user_and_cannot_open_admin(): void
    {
        $user = User::factory()->create(['role' => null]);

        $this->actingAs($user)->get(route('admin.registrations'))->assertForbidden();
        $this->actingAs($user)->patch(route('admin.registrations.approve', $user))->assertForbidden();
    }

    public function test_guest_cannot_open_admin_dashboard(): void
    {
        $this->get(route('admin.registrations'))->assertRedirect(route('login'));
    }

    public function test_admin_sees_pending_registrations_and_can_approve(): void
    {
        $admin = User::factory()->admin()->create();
        $pending = User::factory()->pending()->create(['name' => 'Budi Pending']);

        $this->actingAs($admin)->get(route('admin.registrations'))
            ->assertOk()
            ->assertSee('Budi Pending')
            ->assertSee('Setujui')
            ->assertSee('Tolak')
            ->assertDontSee('<header class="navbar"', false)
            ->assertDontSee('<footer class="footer"', false);

        $this->actingAs($admin)->patch(route('admin.registrations.approve', $pending))
            ->assertRedirect();

        $this->assertSame('approved', $pending->fresh()->registration_status);
        $this->assertNull($pending->fresh()->status_notified_at);
    }

    public function test_admin_can_reject_and_admin_accounts_are_not_listed_or_changeable(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'bos-admin@example.com']);
        $pending = User::factory()->pending()->create();

        $this->actingAs($admin)->patch(route('admin.registrations.reject', $pending))->assertRedirect();
        $this->assertSame('rejected', $pending->fresh()->registration_status);

        $this->actingAs($admin)->get(route('admin.registrations', ['status' => 'all']))
            ->assertOk()
            ->assertDontSee('bos-admin@example.com');

        $this->actingAs($admin)->patch(route('admin.registrations.reject', $admin))->assertForbidden();
    }

    public function test_only_pending_registrations_show_actions_and_terminal_statuses_cannot_change(): void
    {
        $admin = User::factory()->admin()->create();
        $approved = User::factory()->create([
            'name' => 'Akun Disetujui',
            'registration_status' => User::STATUS_APPROVED,
        ]);
        $rejected = User::factory()->rejected()->create(['name' => 'Akun Ditolak']);

        $this->actingAs($admin)->get(route('admin.registrations', ['status' => 'approved']))
            ->assertOk()
            ->assertSee('Akun Disetujui')
            ->assertSee('Sudah diproses')
            ->assertDontSee(route('admin.registrations.approve', $approved))
            ->assertDontSee(route('admin.registrations.reject', $approved));

        $this->actingAs($admin)->get(route('admin.registrations', ['status' => 'rejected']))
            ->assertOk()
            ->assertSee('Akun Ditolak')
            ->assertDontSee(route('admin.registrations.approve', $rejected))
            ->assertDontSee(route('admin.registrations.reject', $rejected));

        $this->actingAs($admin)->patch(route('admin.registrations.reject', $approved))->assertStatus(409);
        $this->actingAs($admin)->patch(route('admin.registrations.approve', $rejected))->assertStatus(409);

        $this->assertSame(User::STATUS_APPROVED, $approved->fresh()->registration_status);
        $this->assertSame(User::STATUS_REJECTED, $rejected->fresh()->registration_status);
    }

    public function test_pending_user_cannot_order_and_is_sent_to_status_page(): void
    {
        $this->actingAs(User::factory()->pending()->create())
            ->get(route('tiket.pesan', 'dune-part-three'))
            ->assertRedirect(route('akun.status'));
    }

    public function test_user_dismisses_registration_alert_with_close_button_and_it_stays_hidden(): void
    {
        $user = User::factory()->pending()->create();
        $user->setRegistrationStatus('approved');

        $this->actingAs($user)->get('/')
            ->assertOk()
            ->assertSee('id="registrationAlert"', false)
            ->assertSee('Pendaftaran Berhasil')
            ->assertSee('type="submit" class="login-alert-close"', false)
            ->assertDontSee('Mengerti');
        $this->assertNull($user->fresh()->status_notified_at);

        $this->from(route('home'))
            ->actingAs($user->fresh())
            ->post(route('akun.registration-notice.dismiss'))
            ->assertRedirect(route('home'));

        $this->assertNotNull($user->fresh()->status_notified_at);
        $this->actingAs($user->fresh())->get('/')
            ->assertOk()
            ->assertDontSee('id="registrationAlert"', false);
    }

    public function test_rejected_user_sees_alert_and_status_page_says_not_approved(): void
    {
        $user = User::factory()->pending()->create();
        $user->setRegistrationStatus('rejected');

        $this->actingAs($user)->get('/')
            ->assertSee('Pendaftaran Tidak Disetujui');

        $this->actingAs($user->fresh())->get(route('akun.status'))
            ->assertOk()
            ->assertSee('Pendaftaran Tidak Disetujui');

        $this->actingAs($user->fresh())->get(route('tiket.pesan', 'dune-part-three'))
            ->assertRedirect(route('akun.status'));
    }

    public function test_alert_stays_unseen_if_page_does_not_render_it(): void
    {
        $user = User::factory()->pending()->create();
        $user->setRegistrationStatus('approved');

        // Halaman pesan tiket tidak memuat alert -> belum dianggap dilihat
        $this->actingAs($user)->get(route('tiket.pesan', 'dune-part-three'))->assertOk();

        $this->assertNull($user->fresh()->status_notified_at);
    }

    public function test_seeder_creates_admin_and_demo_user_with_correct_roles(): void
    {
        $this->seed();

        $admin = User::where('email', 'everdeen@gmail.com')->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('1234qweasd', $admin->password));

        $this->post(route('login.store'), [
            'email' => 'everdeen@gmail.com',
            'password' => '1234qweasd',
        ])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($admin);

        $demo = User::where('email', 'user@mytiket.id')->firstOrFail();
        $this->assertNull($demo->role);
        $this->assertTrue($demo->isApproved());

        // Aman dijalankan ulang
        $this->seed();
        $this->assertSame(1, User::where('email', 'everdeen@gmail.com')->count());
    }
}
