<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'password',
        'avatar',

        // New system
        'role',
        'status',
    ];

    /**
     * Hidden attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'membership_expires_at' => 'datetime',

            // legacy (kept for safety)
            'is_admin' => 'boolean',
            'is_blocked' => 'boolean',

            'password' => 'hashed',
        ];
    }

    /* =====================================================
     | ROLE HELPERS (NEW SYSTEM)
     |=====================================================*/

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    /* =====================================================
     | STATUS HELPERS (NEW SYSTEM)
     |=====================================================*/

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isBlocked(): bool
    {
        return $this->status === 'blocked';
    }

    /* =====================================================
     | BACKWARD COMPATIBILITY (IMPORTANT)
     |=====================================================*/

    /**
     * These ensure old logic does NOT break
     * while we migrate to role/status system
     */

    public function getIsAdminAttribute(): bool
    {
        return in_array($this->role, ['admin', 'super_admin']);
    }

    public function getIsBlockedAttribute(): bool
    {
        return $this->status === 'blocked';
    }
}
