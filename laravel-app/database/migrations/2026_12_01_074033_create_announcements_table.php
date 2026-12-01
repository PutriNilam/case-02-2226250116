<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->date('announcement_date')->index();
            $table->text('message');
            $table->timestamps();
        });

        $now = now();
        DB::table('announcements')->insert([
            [
                'announcement_date' => '2026-11-28',
                'message' => 'Penjualan tiket presale film bulan Desember sudah dibuka.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'announcement_date' => '2026-11-25',
                'message' => 'Jadwal tayang akhir pekan diperbarui setiap Kamis pukul 10.00 WIB.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'announcement_date' => '2026-11-20',
                'message' => 'Pembayaran kini mendukung transfer bank dan dompet digital.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
