<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_bookings', function (Blueprint $table) {
            $table->foreignId('schedule_id')->nullable()->after('user_id')->constrained('movie_schedules')->restrictOnDelete();
            $table->timestamp('schedule_changed_at')->nullable()->after('booking_approved_at');
        });

        Schema::create('ticket_booking_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('studio_seat_id')->nullable()->constrained()->nullOnDelete();
            $table->string('seat_number', 8);
            $table->string('passenger_name');
            $table->string('passenger_email');
            $table->timestamps();
            $table->unique(['ticket_booking_id', 'seat_number']);
        });

        Schema::table('ticket_seat_holds', function (Blueprint $table) {
            $table->index('ticket_booking_id');
            $table->dropUnique('ticket_seat_holds_ticket_booking_id_unique');
            $table->dropUnique('ticket_seat_holds_movie_slug_show_date_seat_number_unique');
            $table->foreignId('schedule_id')->nullable()->after('ticket_booking_id')->constrained('movie_schedules')->cascadeOnDelete();
            $table->foreignId('studio_seat_id')->nullable()->after('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ticket_booking_item_id')->nullable()->after('studio_seat_id')->constrained()->cascadeOnDelete();
            $table->unique('ticket_booking_item_id');
            $table->unique(['schedule_id', 'studio_seat_id']);
        });

        $bookings = DB::table('ticket_bookings')->get();
        foreach ($bookings as $booking) {
            $scheduleId = DB::table('movie_schedules')
                ->where('movie_id', DB::table('movies')->where('slug', $booking->movie_slug)->value('id'))
                ->where('show_date', $booking->show_date)
                ->where('starts_at', $booking->starts_at)
                ->value('id');

            DB::table('ticket_bookings')->where('id', $booking->id)->update([
                'schedule_id' => $scheduleId,
            ]);

            $seatId = DB::table('studio_seats')
                ->where('seat_number', $booking->seat_number)
                ->value('id');

            $passenger = DB::table('users')->where('id', $booking->user_id)->first();
            $itemId = DB::table('ticket_booking_items')->insertGetId([
                'ticket_booking_id' => $booking->id,
                'studio_seat_id' => $seatId,
                'seat_number' => $booking->seat_number,
                'passenger_name' => $passenger->name,
                'passenger_email' => $passenger->email,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('ticket_seat_holds')
                ->where('ticket_booking_id', $booking->id)
                ->update([
                    'schedule_id' => $scheduleId,
                    'studio_seat_id' => $seatId,
                    'ticket_booking_item_id' => $itemId,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('ticket_seat_holds', function (Blueprint $table) {
            $table->dropUnique(['ticket_booking_item_id']);
            $table->dropUnique(['schedule_id', 'studio_seat_id']);
            $table->dropConstrainedForeignId('ticket_booking_item_id');
            $table->dropConstrainedForeignId('studio_seat_id');
            $table->dropConstrainedForeignId('schedule_id');
            $table->unique('ticket_booking_id');
            $table->unique(['movie_slug', 'show_date', 'seat_number']);
        });

        Schema::dropIfExists('ticket_booking_items');

        Schema::table('ticket_bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('schedule_id');
            $table->dropColumn('schedule_changed_at');
        });
    }
};
