<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'last_login',
        'status',
        'force_password_change',
        'is_default_account',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'email_verified_at'     => 'datetime',
            'last_login'            => 'datetime',
            'password'              => 'hashed',
            'force_password_change' => 'boolean',
            'is_default_account'    => 'boolean',
        ];
    }

    // =================================================================
    // ROLE CHECKING METHODS
    // =================================================================

    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ADMIN       = 'admin';
    const ROLE_STAFF       = 'staff';
    const ROLE_MANAGER     = 'manager';
    const ROLE_SALES       = 'sales';
    const ROLE_SUPPORT     = 'support';
    const ROLE_CUSTOMER    = 'customer';   // For future customer accounts
    const ROLE_USER        = 'user';       // Generic user

        /**
     * All available roles.
     */
    public static function allRoles(): array
    {
        return [
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_ADMIN       => 'Admin',
            self::ROLE_STAFF       => 'Staff',
            self::ROLE_MANAGER     => 'Manager',
            self::ROLE_SALES       => 'Sales',
            self::ROLE_SUPPORT     => 'Support',
            self::ROLE_CUSTOMER    => 'Customer',
            self::ROLE_USER        => 'User',
        ];
    }
 /**
     * Team-level roles (people who work for the business).
     */
    public static function teamRoles(): array
    {
        return [
            self::ROLE_SUPER_ADMIN,
            self::ROLE_ADMIN,
            self::ROLE_STAFF,
            self::ROLE_MANAGER,
            self::ROLE_SALES,
            self::ROLE_SUPPORT,
        ];
    }

    /**
     * Customer-level roles (external users).
     */
    public static function customerRoles(): array
    {
        return [
            self::ROLE_CUSTOMER,
            self::ROLE_USER,
        ];
    }

    // =================================================================
    // ROLE CHECKING METHODS
    // =================================================================

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN]);
    }

    public function isStaff(): bool
    {
        return $this->role === self::ROLE_STAFF;
    }

    public function isCustomer(): bool
    {
        return in_array($this->role, [self::ROLE_CUSTOMER, self::ROLE_USER]);
    }

    public function isTeamMember(): bool
    {
        return in_array($this->role, self::teamRoles());
    }

    // =================================================================
    // PERMISSION METHODS
    // =================================================================

    /**
     * Can access admin dashboard.
     */
    public function canAccessAdmin(): bool
    {
        return $this->isTeamMember();
    }

    /**
     * Can manage events.
     */
    public function canManageEvents(): bool
    {
        return $this->isTeamMember();
    }

    /**
     * Can manage inventory/products (super_admin + admin only).
     */
    public function canManageInventory(): bool
    {
        return $this->isAdmin();
    }

    /**
     * Can manage staff/users (super_admin only).
     */
    public function canManageStaff(): bool
    {
        return $this->isSuperAdmin();
    }

    /**
     * Can manage subscribers (super_admin only).
     */
    public function canManageSubscribers(): bool
    {
        return $this->isSuperAdmin();
    }

    /**
     * Can delete sales (admin + super_admin).
     */
    public function canDeleteSales(): bool
    {
        return $this->isAdmin();
    }

    // =================================================================
    // HELPERS
    // =================================================================

    /**
     * Get readable role label.
     */
    public function getRoleLabel(): string
    {
        $roles = self::allRoles();
        return $roles[$this->role] ?? ucfirst(str_replace('_', ' ', $this->role));
    }

    /**
     * Get role badge color (for UI).
     */
    public function getRoleBadgeColor(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => 'purple',
            self::ROLE_ADMIN       => 'blue',
            self::ROLE_STAFF       => 'green',
            self::ROLE_MANAGER     => 'yellow',
            self::ROLE_SALES       => 'green',
            self::ROLE_SUPPORT     => 'blue',
            self::ROLE_CUSTOMER    => 'gray',
            default                => 'gray',
        };
    }

    /**
     * Check if user is active.
     */
    public function isActive(): bool
    {
        return ($this->status ?? 'active') === 'active';
    }

    /**
     * Update last login timestamp.
     */
    public function recordLogin(): void
    {
        $this->update(['last_login' => now()]);
    }
}