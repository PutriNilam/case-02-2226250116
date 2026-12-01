<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Akun admin dicatat di sini (email & password).
     * Aman dijalankan berulang kali.
     */
    private const ADMINS = [
        ['name' => 'Admin MyTiket', 'email' => 'everdeen@gmail.com', 'password' => '1234qweasd'],
    ];

    /** Akun user demo (sudah disetujui) untuk mencoba pemesanan tiket. */
    private const DEMO_USER = ['name' => 'User Demo', 'email' => 'user@mytiket.id', 'password' => 'User#12345'];

    public function run(): void
    {
        foreach (self::ADMINS as $admin) {
            $this->upsert($admin, User::ROLE_ADMIN, User::STATUS_APPROVED);
        }

        // role NULL = user biasa
        $this->upsert(self::DEMO_USER, null, User::STATUS_APPROVED);
    }

    private function upsert(array $data, ?string $role, string $status): void
    {
        $user = User::firstOrNew(['email' => $data['email']]);

        // role & status tidak bisa diisi lewat form (bukan mass-assignable), jadi pakai forceFill.
        $user->forceFill([
            'name' => $data['name'],
            'password' => $data['password'],
            'role' => $role,
            'registration_status' => $status,
            'email_verified_at' => now(),
        ])->save();
    }
}
