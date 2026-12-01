<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // NULL = user biasa, 'admin' = admin. Bisa diubah manual lewat phpMyAdmin.
            $table->string('role', 20)->nullable()->after('password');

            // pending (menunggu) | approved (disetujui) | rejected (tidak disetujui)
            $table->string('registration_status', 20)->default('pending')->after('role');

            // Diisi saat user sudah melihat alert hasil verifikasi. NULL = belum dilihat.
            $table->timestamp('status_notified_at')->nullable()->after('registration_status');
        });

        // Akun yang sudah ada sebelum fitur ini dianggap sudah disetujui.
        DB::table('users')->update(['registration_status' => 'approved']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'registration_status', 'status_notified_at']);
        });
    }
};
