<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status_notified_at' => 'datetime',
        ];
    }

    /** role = 'admin' -> admin. Selain itu (termasuk NULL) -> user biasa. */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /** Admin selalu dianggap disetujui; user harus sudah disetujui admin. */
    public function isApproved(): bool
    {
        return $this->isAdmin() || $this->registration_status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return ! $this->isAdmin() && $this->registration_status === self::STATUS_REJECTED;
    }

    public function isPending(): bool
    {
        return ! $this->isAdmin() && ! $this->isApproved() && ! $this->isRejected();
    }

    /** Ubah status pendaftaran dan tandai agar user melihat alert hasilnya. */
    public function setRegistrationStatus(string $status): void
    {
        $this->forceFill([
            'registration_status' => $status,
            'status_notified_at' => null,
        ])->save();
    }

    public function ticketBookings(): HasMany
    {
        return $this->hasMany(TicketBooking::class);
    }
}
