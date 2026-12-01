<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'google_id', 'password', 'phone', 'avatar', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviewedSubmissions(): HasMany
    {
        return $this->hasMany(SchoolSubmission::class, 'reviewed_by');
    }

    public function checkedInTickets(): HasMany
    {
        return $this->hasMany(ETicket::class, 'checked_in_by');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPetugasLoket(): bool
    {
        return $this->role === 'petugas_loket';
    }

    public function isStafMarketing(): bool
    {
        return $this->role === 'staf_marketing';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'petugas_loket', 'staf_marketing'], true);
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Administrator',
            'petugas_loket' => 'Petugas Loket',
            'staf_marketing' => 'Staf Marketing',
            'customer' => 'Pelanggan',
            default => $this->role,
        };
    }

    public function defaultHomeRoute(): string
    {
        return match ($this->role) {
            'admin' => route('admin.dashboard', absolute: false),
            'petugas_loket' => route('admin.tickets.verify', absolute: false),
            'staf_marketing' => route('admin.school-submissions.index', absolute: false),
            default => route('dashboard', absolute: false),
        };
    }
}
