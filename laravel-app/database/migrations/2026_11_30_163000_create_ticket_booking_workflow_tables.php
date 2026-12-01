<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('movie_slug', 120);
            $table->string('movie_title');
            $table->date('show_date');
            $table->string('starts_at', 5);
            $table->string('ends_at', 5);
            $table->string('seat_number', 4);
            $table->unsignedInteger('amount');
            $table->string('status', 30)->default('pending_review')->index();
            $table->string('payment_proof_path')->nullable();
            $table->timestamp('payment_submitted_at')->nullable();
            $table->timestamp('payment_expires_at')->nullable();
            $table->timestamp('user_notified_at')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->index(['movie_slug', 'show_date', 'seat_number']);
        });

        Schema::create('ticket_seat_holds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_booking_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('movie_slug', 120);
            $table->date('show_date');
            $table->string('seat_number', 4);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique(['movie_slug', 'show_date', 'seat_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_seat_holds');
        Schema::dropIfExists('ticket_bookings');
    }
};
