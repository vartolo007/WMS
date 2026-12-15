<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\CompanyStatus;
use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Not tenant-scoped on purpose (T13): login looks users up before anyone is authenticated.
 * Reach company users through $company->users() and guard access with UserPolicy.
 */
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
        'company_id',
        'name',
        'email',
        'password',
        'role',
        'is_active',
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'is_active' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function isOwner(): bool
    {
        return $this->role === Role::Owner;
    }

    public function isWarehouse(): bool
    {
        return $this->role === Role::Warehouse;
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === Role::SuperAdmin;
    }

    /**
     * A deactivated account may not sign in or stay signed in at all (FR-05).
     * Used by login and by EnsureSubscriptionActive.
     */
    public function isDeactivated(): bool
    {
        return ! $this->is_active;
    }

    /**
     * Users of a suspended company may sign in but reach only the suspended-subscription page (FR-03).
     * The platform owner has no company and is never affected; an expired trial does not count.
     */
    public function companyIsSuspended(): bool
    {
        return ! $this->isSuperAdmin() && $this->company?->status === CompanyStatus::Suspended;
    }
}
