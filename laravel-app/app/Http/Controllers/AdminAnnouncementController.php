<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.announcements.index', [
            'announcements' => Announcement::query()
                ->orderByDesc('announcement_date')
                ->orderByDesc('id')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.create', ['announcement' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Announcement::query()->create($this->validatedAnnouncement($request));

        return redirect()->route('admin.pengumuman.index')->with('status', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($this->validatedAnnouncement($request));

        return redirect()->route('admin.pengumuman.index')->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.pengumuman.index')->with('status', 'Pengumuman berhasil dihapus.');
    }

    private function validatedAnnouncement(Request $request): array
    {
        return $request->validate([
            'announcement_date' => ['required', 'date'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'announcement_date.required' => 'Tanggal pengumuman wajib diisi.',
            'announcement_date.date' => 'Tanggal pengumuman tidak valid.',
            'message.required' => 'Isi pengumuman wajib diisi.',
            'message.max' => 'Isi pengumuman maksimal 2000 karakter.',
        ]);
    }
}
