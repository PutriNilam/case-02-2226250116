<?php

namespace Tests\Feature;

use App\Models\TicketBooking;
use App\Models\Movie;
use App\Models\MovieSchedule;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketPresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seat_selection_requires_an_explicit_request_submission(): void
    {
        $user = User::factory()->create();
        $movie = Movie::query()->where('slug', 'call-me-by-your-name')->firstOrFail();
        $studio = Studio::query()->firstOrFail();
        $showDate = today()->addDay()->toDateString();
        $schedule = MovieSchedule::query()->create([
            'movie_id' => $movie->id,
            'studio_id' => $studio->id,
            'show_date' => $showDate,
            'starts_at' => '13:00',
            'ends_at' => '15:12',
        ]);

        $this->actingAs($user)
            ->get(route('tiket.pesan', [
                'slug' => 'call-me-by-your-name',
                'schedule_id' => $schedule->id,
            ]))
            ->assertOk()
            ->assertSee('id="seatSubmitButton" disabled', false)
            ->assertSee('name="seat_numbers[]"', false)
            ->assertSee('Kirim Permintaan')
            ->assertDontSee('form.requestSubmit()', false);
    }

    public function test_paid_booking_displays_ticket_details_and_barcode(): void
    {
        $user = User::factory()->create();
        $booking = TicketBooking::factory()->create([
            'user_id' => $user->id,
            'show_date' => '2026-12-10',
            'starts_at' => '19:30',
            'ends_at' => '21:22',
            'seat_number' => 'A7',
            'status' => TicketBooking::STATUS_PAID,
            'payment_submitted_at' => now(),
            'booking_approved_at' => now(),
            'created_at' => '2026-12-01 08:15:00',
        ]);

        $response = $this->actingAs($user)
            ->get(route('akun.status'))
            ->assertOk()
            ->assertSee('id="ticketBookingAlert"', false)
            ->assertSee('Pembayaran Berhasil')
            ->assertSee('Pembayaran Anda telah disetujui. E-ticket dapat dilihat di riwayat pembayaran.')
            ->assertSee(route('akun.status').'#riwayat-pembayaran', false)
            ->assertSee('data-booking-success-close', false)
            ->assertSee('>Kembali</a>', false)
            ->assertSee('Waktu pemesanan:')
            ->assertSee('01 Dec 2026, 15:15 WIB')
            ->assertSee('Lihat e-ticket');

        $html = $response->getContent();
        $this->assertSame(1, substr_count($html, 'data-ticket-notice-auto-dismiss'));
        $this->assertStringContainsString('data-booking-success-auto-dismiss', $html);
        $paymentNoticeStart = strpos($html, 'id="ticketBookingAlert"');
        $successNoticeStart = strpos($html, 'class="panel status-panel booking-success-panel"');
        $successNoticeEnd = strpos($html, '</section>', $successNoticeStart);
        $backButtonPosition = strpos($html, '>Kembali</a>', $successNoticeEnd);
        $paymentHistoryStart = strpos($html, 'id="riwayat-pembayaran"');
        $this->assertNotFalse($paymentNoticeStart);
        $this->assertNotFalse($successNoticeStart);
        $this->assertLessThan($successNoticeStart, $paymentNoticeStart);
        $this->assertNotFalse($successNoticeEnd);
        $this->assertNotFalse($backButtonPosition);
        $this->assertNotFalse($paymentHistoryStart);
        $this->assertGreaterThan($successNoticeEnd, $backButtonPosition);
        $bookingHistory = substr($html, 0, $paymentHistoryStart);
        $paymentHistory = substr($html, $paymentHistoryStart);
        $ticketCode = 'MT'.str_pad((string) $booking->id, 8, '0', STR_PAD_LEFT);

        $this->assertStringNotContainsString('E-TICKET', $bookingHistory);
        $this->assertStringContainsString('<details class="e-ticket-disclosure">', $paymentHistory);
        $this->assertStringContainsString('E-TICKET', $paymentHistory);
        $this->assertStringContainsString($ticketCode, $paymentHistory);
        $this->assertStringContainsString('10 Dec 2026', $paymentHistory);
        $this->assertStringContainsString('19:30–21:22', $paymentHistory);
        $this->assertStringContainsString('A7', $paymentHistory);
        $this->assertStringContainsString('Barcode e-ticket', $paymentHistory);
        $this->assertStringContainsString('Selamat menikmati film!', $paymentHistory);

        $this->assertNotNull($booking->fresh()->user_notified_at);
        $this->actingAs($user)
            ->get(route('akun.status'))
            ->assertOk()
            ->assertDontSee('id="ticketBookingAlert"', false)
            ->assertSee('Lihat e-ticket');
    }

    public function test_booking_success_notice_uses_the_admin_approval_time_for_its_one_minute_lifetime(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $booking = TicketBooking::factory()->create([
            'user_id' => $user->id,
            'status' => TicketBooking::STATUS_PENDING_REVIEW,
        ]);
        $approvedAt = now();

        $this->actingAs($admin)
            ->patch(route('admin.bookings.approve', $booking))
            ->assertRedirect();

        $booking->refresh();
        $this->assertSame($approvedAt->timestamp, $booking->booking_approved_at->timestamp);

        $this->travelTo($approvedAt->copy()->addSeconds(59));
        $this->actingAs($user)
            ->get(route('akun.status'))
            ->assertOk()
            ->assertSee('Tiket Anda Berhasil Dipesan')
            ->assertSee('data-booking-success-approved-at="'.($approvedAt->timestamp * 1000).'"', false);

        $this->travelTo($approvedAt->copy()->addMinute());
        $this->actingAs($user)
            ->get(route('akun.status'))
            ->assertOk()
            ->assertDontSee('data-booking-success-auto-dismiss', false)
            ->assertSee('>Kembali</a>', false)
            ->assertSee('href="'.route('home').'"', false)
            ->assertSee('Riwayat pemesanan tiket');
    }

    public function test_payment_approval_notice_is_visible_on_the_landing_page(): void
    {
        $user = User::factory()->create();
        TicketBooking::factory()->create([
            'user_id' => $user->id,
            'status' => TicketBooking::STATUS_PAID,
            'payment_submitted_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('home'))
            ->assertOk()
            ->assertSee('id="ticketBookingAlert"', false)
            ->assertSee('Pembayaran Berhasil')
            ->assertSee(route('akun.status').'#riwayat-pembayaran', false)
            ->assertSee('Lihat e-ticket')
            ->assertSee('data-ticket-notice-auto-dismiss', false);

        $html = $response->getContent();
        $alertPosition = strpos($html, 'id="ticketBookingAlert"');
        $heroPosition = strpos($html, 'id="beranda"');
        $this->assertNotFalse($alertPosition);
        $this->assertNotFalse($heroPosition);
        $this->assertLessThan($heroPosition, $alertPosition);
    }
}
