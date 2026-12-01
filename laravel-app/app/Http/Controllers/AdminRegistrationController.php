<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminRegistrationController extends Controller
{
    private const FILTERS = ['pending', 'approved', 'rejected', 'all'];

    /** Daftar pendaftaran akun (hanya user biasa, bukan admin). */
    public function index(Request $request): View
    {
        $filter = $request->query('status', 'pending');
        $filter = in_array($filter, self::FILTERS, true) ? $filter : 'pending';

        $query = $this->regularUsers();

        if ($filter !== 'all') {
            $query->where('registration_status', $filter);
        }

        return view('admin.registrations', [
            'cities' => config('locations.cities'),
            'users' => $query->latest()->paginate(15)->withQueryString(),
            'filter' => $filter,
            'counts' => [
                'pending' => $this->regularUsers()->where('registration_status', User::STATUS_PENDING)->count(),
                'approved' => $this->regularUsers()->where('registration_status', User::STATUS_APPROVED)->count(),
                'rejected' => $this->regularUsers()->where('registration_status', User::STATUS_REJECTED)->count(),
                'all' => $this->regularUsers()->count(),
            ],
        ]);
    }

    public function approve(User $user): RedirectResponse
    {
        return $this->changeStatus($user, User::STATUS_APPROVED, 'disetujui');
    }

    public function reject(User $user): RedirectResponse
    {
        return $this->changeStatus($user, User::STATUS_REJECTED, 'ditolak');
    }

    private function changeStatus(User $user, string $status, string $label): RedirectResponse
    {
        abort_if($user->isAdmin(), 403, 'Akun admin tidak bisa diverifikasi.');
        abort_unless(
            $user->registration_status === User::STATUS_PENDING,
            409,
            'Pendaftaran ini sudah diproses.',
        );

        $user->setRegistrationStatus($status);

        return back()->with('status', "Pendaftaran {$user->name} berhasil {$label}.");
    }

    private function regularUsers(): Builder
    {
        return User::query()->where(function (Builder $q) {
            $q->whereNull('role')->orWhere('role', '!=', User::ROLE_ADMIN);
        });
    }
}
