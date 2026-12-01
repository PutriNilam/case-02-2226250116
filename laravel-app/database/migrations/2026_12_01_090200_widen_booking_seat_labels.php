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
            $table->string('seat_number', 8)->change();
        });

        Schema::table('ticket_seat_holds', function (Blueprint $table) {
            $table->string('seat_number', 8)->change();
        });
    }

    public function down(): void
    {
        if (DB::table('ticket_bookings')->whereRaw('length(seat_number) > 4')->exists()
            || DB::table('ticket_seat_holds')->whereRaw('length(seat_number) > 4')->exists()) {
            throw new RuntimeException('Seat labels longer than four characters must be updated before rolling back this migration.');
        }

        Schema::table('ticket_bookings', function (Blueprint $table) {
            $table->string('seat_number', 4)->change();
        });

        Schema::table('ticket_seat_holds', function (Blueprint $table) {
            $table->string('seat_number', 4)->change();
        });
    }
};
