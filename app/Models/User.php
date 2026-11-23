<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * 'role' sengaja TIDAK dimasukkan untuk mencegah mass-assignment
     * privilege escalation. Role hanya boleh di-assign secara eksplisit
     * (mis. $user->role = ...) di UserController yang dibatasi untuk admin.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
        ];
    }

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_PETUGAS = 'petugas';

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    /** Strict: hanya role `admin` (tidak termasuk super_admin). */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPetugas(): bool
    {
        return $this->role === self::ROLE_PETUGAS;
    }

    /** Hak admin operasional: admin atau super_admin (tertinggi). */
    public function hasAdminAccess(): bool
    {
        return $this->isAdmin() || $this->isSuperAdmin();
    }

    /** Label role untuk ditampilkan di UI. */
    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_ADMIN => 'Administrator',
            default => 'Petugas',
        };
    }

    /** Role yang boleh diberikan oleh user ini saat membuat/mengubah akun. */
    public function assignableRoles(): array
    {
        return match (true) {
            $this->isSuperAdmin() => [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN, self::ROLE_PETUGAS],
            $this->isAdmin() => [self::ROLE_ADMIN, self::ROLE_PETUGAS],
            default => [],
        };
    }

    /** Admin tidak boleh menyentuh akun super_admin (anti privilege-escalation). */
    public function canManageUser(User $target): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->isAdmin() && ! $target->isSuperAdmin();
    }

    public function canDeleteUser(User $target): bool
    {
        if ($target->is($this) || $target->isSuperAdmin() || ! $this->canManageUser($target)) {
            return false;
        }

        return $target->isPetugas() || $this->isSuperAdmin();
    }
}
