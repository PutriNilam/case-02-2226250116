<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_announcements(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertSee('Kelola Pengumuman')
            ->assertSee('Tambah Pengumuman');

        $this->post(route('admin.pengumuman.store'), [
            'announcement_date' => '2026-12-15',
            'message' => 'Jadwal libur telah diperbarui.',
        ])->assertRedirect(route('admin.pengumuman.index'));

        $announcement = Announcement::query()->where('message', 'Jadwal libur telah diperbarui.')->firstOrFail();

        $this->get(route('admin.pengumuman.edit', $announcement))
            ->assertOk()
            ->assertSee('Jadwal libur telah diperbarui.');

        $this->put(route('admin.pengumuman.update', $announcement), [
            'announcement_date' => '2026-12-16',
            'message' => 'Jadwal libur terbaru telah diperbarui.',
        ])->assertRedirect(route('admin.pengumuman.index'));

        $announcement->refresh();
        $this->assertSame('2026-12-16', $announcement->announcement_date->toDateString());
        $this->assertSame('Jadwal libur terbaru telah diperbarui.', $announcement->message);

        $this->delete(route('admin.pengumuman.destroy', $announcement))
            ->assertRedirect(route('admin.pengumuman.index'));

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_announcements_are_displayed_on_the_landing_page(): void
    {
        Announcement::query()->create([
            'announcement_date' => '2026-12-15',
            'message' => 'Informasi terbaru untuk pelanggan.',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Informasi terbaru untuk pelanggan.');
    }

    public function test_regular_users_cannot_manage_announcements(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.pengumuman.index'))
            ->assertForbidden();
    }
}
