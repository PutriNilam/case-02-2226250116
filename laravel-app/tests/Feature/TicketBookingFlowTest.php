<?php

namespace Tests\Feature;

use App\Models\Movie;
use App\Models\MovieSchedule;
use App\Models\Studio;
use App\Models\TicketBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketBookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_a_seat_and_admin_can_verify_payment(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $showDate = today()->addDay()->toDateString();
        $schedule = $this->createSchedule('dune-part-three', $showDate);

        $this->actingAs($user)
            ->get(route('tiket.pesan', ['slug' => 'dune-part-three', 'schedule_id' => $schedule->id]))
            ->assertOk()
            ->assertSee('A20')
            ->assertSee('13:00–15:30')
            ->assertSee('Data setiap pembeli')
            ->assertSee('Nama pembeli')
            ->assertSee('Email pembeli')
            ->assertDontSee('penumpang');

        $response = $this->actingAs($user)->post(route('tiket.pesan.store', 'dune-part-three'), [
            'schedule_id' => $schedule->id,
            'seat_numbers' => ['A1'],
            'passengers' => ['A1' => ['name' => 'Penumpang Satu', 'email' => 'satu@example.com']],
        ]);

        $booking = TicketBooking::query()->where('user_id', $user->id)->firstOrFail();
        $response->assertRedirect(route('tiket.pemesanan.menunggu', $booking));
        $this->assertSame(TicketBooking::STATUS_PENDING_REVIEW, $booking->status);

        $this->actingAs($user)->get(route('tiket.pemesanan.menunggu', $booking))
            ->assertOk()
            ->assertSee('Pesanan Sedang Menunggu Persetujuan')
            ->assertSee('Kursi')
            ->assertSee('<dt>Pembeli</dt>', false)
            ->assertDontSee('Pendaftaran Disetujui');

        $this->actingAs($admin)->patch(route('admin.bookings.approve', $booking))->assertRedirect();
        $booking->refresh();
        $this->assertSame(TicketBooking::STATUS_AWAITING_PAYMENT, $booking->status);
        $this->assertNotNull($booking->payment_expires_at);

        $this->actingAs($user)
            ->get(route('tiket.pembayaran', $booking))
            ->assertOk()
            ->assertSee(config('movies.bca_virtual_account'));

        $this->actingAs($user)->post(route('tiket.pembayaran.upload', $booking), [
            'payment_proof' => UploadedFile::fake()->image('bukti.jpg', 10, 10, 'jpeg'),
        ])->assertRedirect(route('akun.status'));

        $booking->refresh();
        $this->assertSame(TicketBooking::STATUS_PAYMENT_PENDING, $booking->status);
        Storage::disk('local')->assertExists($booking->payment_proof_path);

        $this->actingAs($admin)->get(route('admin.payments'))
            ->assertOk()
            ->assertSee($user->email)
            ->assertSee(route('admin.payments.proof', $booking));
        $this->actingAs($admin)->get(route('admin.payments.proof', $booking))->assertOk();
        $this->actingAs($admin)->patch(route('admin.payments.approve', $booking))->assertRedirect();
        $this->assertSame(TicketBooking::STATUS_PAID, $booking->fresh()->status);

        $this->actingAs($user)
            ->get(route('tiket.pesan', ['slug' => 'dune-part-three', 'date' => $showDate]))
            ->assertSee('value="A1"', false)
            ->assertSee('class="seat-option seat-sold"', false);
    }

    public function test_successful_ticket_request_shows_notification_instead_of_registration_alert(): void
    {
        $user = User::factory()->create();
        $schedule = $this->createSchedule('dune-part-three', today()->addDay()->toDateString());

        $response = $this->actingAs($user)
            ->post(route('tiket.pesan.store', 'dune-part-three'), [
                'schedule_id' => $schedule->id,
                'seat_numbers' => ['A1'],
                'passengers' => ['A1' => ['name' => 'Penumpang Satu', 'email' => 'satu@example.com']],
            ]);

        $booking = TicketBooking::query()->where('user_id', $user->id)->firstOrFail();
        $response->assertRedirect(route('tiket.pemesanan.menunggu', $booking));

        $this->actingAs($user->fresh())
            ->get(route('tiket.pemesanan.menunggu', $booking))
            ->assertOk()
            ->assertSee('id="ticketBookingAlert"', false)
            ->assertSee('Pesanan Sedang Menunggu Persetujuan')
            ->assertDontSee('id="registrationAlert"', false);

        $this->assertNotNull($booking->fresh()->user_notified_at);
        $this->assertNull($user->fresh()->status_notified_at);
    }

    public function test_selected_seats_require_buyer_data_and_complete_request_is_sent_to_admin(): void
    {
        $user = User::factory()->create();
        $schedule = $this->createSchedule('dune-part-three', today()->addDay()->toDateString());
        $bookingUrl = route('tiket.pesan.store', 'dune-part-three');
        $formUrl = route('tiket.pesan', ['slug' => 'dune-part-three', 'schedule_id' => $schedule->id]);

        $this->followingRedirects()->actingAs($user)->from($formUrl)
            ->post($bookingUrl, [
                'schedule_id' => $schedule->id,
                'seat_numbers' => ['A1', 'A2'],
                'passengers' => [
                    'A1' => ['name' => 'Pembeli Satu', 'email' => 'satu@example.com'],
                    'A2' => ['name' => '', 'email' => 'dua@example.com'],
                ],
            ])
            ->assertOk()
            ->assertSee('Pemesanan belum terkirim.')
            ->assertSee('Nama pembeli harus diisi untuk setiap kursi.');
        $this->assertDatabaseCount('ticket_bookings', 0);

        $response = $this->actingAs($user)->post($bookingUrl, [
            'schedule_id' => $schedule->id,
            'seat_numbers' => ['A1', 'A2'],
            'passengers' => [
                'A1' => ['name' => 'Pembeli Satu', 'email' => 'satu@example.com'],
                'A2' => ['name' => 'Pembeli Dua', 'email' => 'dua@example.com'],
            ],
        ]);
        $booking = TicketBooking::query()->where('user_id', $user->id)->firstOrFail();
        $response->assertRedirect(route('tiket.pemesanan.menunggu', $booking));
        $this->assertSame(TicketBooking::STATUS_PENDING_REVIEW, $booking->status);
        $this->assertSame(2, $booking->items()->count());

        $this->actingAs($user)->get(route('tiket.pemesanan.menunggu', $booking))
            ->assertOk()
            ->assertSee('Permintaan kursi berhasil dikirim.')
            ->assertDontSee('Pemesanan belum terkirim.');
    }

    public function test_user_cannot_open_another_users_pending_booking_page(): void
    {
        $booking = TicketBooking::factory()->create([
            'status' => TicketBooking::STATUS_PENDING_REVIEW,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('tiket.pemesanan.menunggu', $booking))
            ->assertNotFound();
    }

    public function test_user_can_open_booking_and_payment_history_from_the_top_navigation(): void
    {
        $user = User::factory()->create();
        $pendingBooking = TicketBooking::factory()->create([
            'user_id' => $user->id,
            'movie_title' => 'Pesanan Menunggu',
            'status' => TicketBooking::STATUS_PENDING_REVIEW,
            'payment_submitted_at' => null,
        ]);
        $payment = TicketBooking::factory()->create([
            'user_id' => $user->id,
            'movie_title' => 'Pembayaran Terkirim',
            'status' => TicketBooking::STATUS_PAYMENT_PENDING,
            'payment_submitted_at' => now(),
            'booking_approved_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('akun.status'))
            ->assertOk()
            ->assertSee(route('akun.status').'#riwayat-pemesanan', false)
            ->assertSee(route('akun.status').'#riwayat-pembayaran', false)
            ->assertSee('id="riwayat-pemesanan"', false)
            ->assertSee('id="riwayat-pembayaran"', false)
            ->assertSee('id="booking-'.$pendingBooking->id.'"', false)
            ->assertSee('id="payment-'.$payment->id.'"', false)
            ->assertSee('Tiket Anda Berhasil Dipesan')
            ->assertSee('>Kembali</a>', false)
            ->assertSee('href="'.route('home').'"', false)
            ->assertDontSee('STATUS PENDAFTARAN')
            ->assertDontSee('Pendaftaran akun Anda berhasil.')
            ->assertDontSee('id="payment-'.$pendingBooking->id.'"', false);
    }

    public function test_account_history_does_not_show_a_booking_success_message_without_orders(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('akun.status'))
            ->assertOk()
            ->assertDontSee('Tiket Anda Berhasil Dipesan')
            ->assertDontSee('STATUS PENDAFTARAN');
    }

    public function test_admin_rejects_a_second_request_for_a_seat_already_held(): void
    {
        $admin = User::factory()->admin()->create();
        $attributes = [
            'movie_slug' => 'bayang-di-kota-tua',
            'movie_title' => 'Bayang di Kota Tua',
            'show_date' => today()->toDateString(),
            'starts_at' => '13:00',
            'ends_at' => '14:52',
            'seat_number' => 'A2',
            'amount' => 45000,
            'status' => TicketBooking::STATUS_PENDING_REVIEW,
        ];
        $first = TicketBooking::factory()->create($attributes);
        $second = TicketBooking::factory()->create($attributes);

        $this->actingAs($admin)->patch(route('admin.bookings.approve', $first))->assertRedirect();
        $this->actingAs($admin)->patch(route('admin.bookings.approve', $second))->assertRedirect();

        $this->assertSame(TicketBooking::STATUS_AWAITING_PAYMENT, $first->fresh()->status);
        $this->assertSame(TicketBooking::STATUS_BOOKING_REJECTED, $second->fresh()->status);
    }

    public function test_expired_payment_hold_releases_the_seat(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = TicketBooking::factory()->create([
            'movie_slug' => 'bayang-di-kota-tua',
            'movie_title' => 'Bayang di Kota Tua',
            'show_date' => today()->toDateString(),
            'starts_at' => '13:00',
            'ends_at' => '14:52',
            'seat_number' => 'A3',
            'amount' => 45000,
            'status' => TicketBooking::STATUS_PENDING_REVIEW,
        ]);

        $this->actingAs($admin)->patch(route('admin.bookings.approve', $booking))->assertRedirect();
        $this->travel(16)->minutes();
        $this->actingAs($booking->user)->get(route('akun.status'))->assertOk();

        $this->assertSame(TicketBooking::STATUS_EXPIRED, $booking->fresh()->status);
        $this->assertDatabaseMissing('ticket_seat_holds', ['ticket_booking_id' => $booking->id]);
    }

    private function createSchedule(string $slug, string $showDate): MovieSchedule
    {
        $movie = Movie::query()->where('slug', $slug)->firstOrFail();
        $studio = Studio::query()->firstOrFail();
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
