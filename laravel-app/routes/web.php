<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminRegistrationController;
use App\Http\Controllers\AdminAnnouncementController;
use App\Http\Controllers\AdminMovieController;
use App\Http\Controllers\AdminScheduleController;
use App\Http\Controllers\AdminStudioController;
use App\Http\Controllers\AdminTicketController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MovieDetailController;
use App\Http\Controllers\TicketBookingController;
use App\Http\Controllers\TicketPaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/film/{slug}', [MovieDetailController::class, 'show'])->name('film.detail');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');
});
Route::get('/pendaftaran/menunggu', [AuthController::class, 'showRegistrationPending'])->name('register.pending');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // Status pendaftaran akun (user)
    Route::get('/akun/status', [AccountController::class, 'status'])->name('akun.status');
    Route::post('/akun/notifikasi-pendaftaran/tutup', [AccountController::class, 'dismissRegistrationNotice'])
        ->name('akun.registration-notice.dismiss');

    // Pesan tiket: harus login DAN pendaftaran sudah disetujui admin
    Route::get('/film/{slug}/pesan', [TicketBookingController::class, 'create'])
        ->middleware('approved')
        ->name('tiket.pesan');
    Route::post('/film/{slug}/pesan', [TicketBookingController::class, 'store'])
        ->middleware('approved')
        ->name('tiket.pesan.store');
    Route::get('/pemesanan/{booking}/menunggu', [TicketBookingController::class, 'pending'])
        ->middleware('approved')
        ->name('tiket.pemesanan.menunggu');
    Route::get('/pemesanan/{booking}/pembayaran', [TicketPaymentController::class, 'show'])
        ->middleware('approved')
        ->name('tiket.pembayaran');
    Route::post('/pemesanan/{booking}/pembayaran', [TicketPaymentController::class, 'upload'])
        ->middleware('approved')
        ->name('tiket.pembayaran.upload');
});

// Khusus admin: verifikasi pendaftaran akun
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('films', AdminMovieController::class)->except(['show'])->parameters(['films' => 'film']);
    Route::resource('studios', AdminStudioController::class)->except(['show']);
    Route::resource('schedules', AdminScheduleController::class)->except(['show']);
    Route::resource('pengumuman', AdminAnnouncementController::class)
        ->except(['show'])
        ->parameters(['pengumuman' => 'announcement']);

    Route::get('/pendaftaran', [AdminRegistrationController::class, 'index'])->name('registrations');
    Route::patch('/pendaftaran/{user}/setujui', [AdminRegistrationController::class, 'approve'])->name('registrations.approve');
    Route::patch('/pendaftaran/{user}/tolak', [AdminRegistrationController::class, 'reject'])->name('registrations.reject');

    Route::get('/pemesanan', [AdminTicketController::class, 'bookings'])->name('bookings');
    Route::patch('/pemesanan/{booking}/setujui', [AdminTicketController::class, 'approveBooking'])->name('bookings.approve');
    Route::patch('/pemesanan/{booking}/tolak', [AdminTicketController::class, 'rejectBooking'])->name('bookings.reject');

    Route::get('/pembayaran', [AdminTicketController::class, 'payments'])->name('payments');
    Route::get('/pembayaran/{booking}/bukti', [AdminTicketController::class, 'paymentProof'])->name('payments.proof');
    Route::patch('/pembayaran/{booking}/setujui', [AdminTicketController::class, 'approvePayment'])->name('payments.approve');
    Route::patch('/pembayaran/{booking}/tolak', [AdminTicketController::class, 'rejectPayment'])->name('payments.reject');
});
