<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'role_request',
        'role_approved',
        'role_approved_at',
        'approved_by',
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
            'is_active' => 'boolean',
            'role_approved' => 'boolean',
            'role_approved_at' => 'datetime',
        ];
    }

    /**
     * Get the invoices created by this user.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin' || $this->hasRole('admin');
    }

    /**
     * Check if user has admin permissions.
     */
    public function hasAdminPermissions(): bool
    {
        return $this->isAdmin() || $this->can('manage-users') || $this->can('manage-system');
    }

    /**
     * Get user's display role.
     */
    public function getDisplayRole(): string
    {
        switch ($this->role) {
            case 'admin':
                return 'Administrador del Sistema';
            case 'employee':
                return 'Empleado de Facturación';
            case 'accountant':
                return 'Contador';
            case 'customer':
                return 'Cliente (Recibe Facturas)';
            case 'user':
            default:
                return 'Usuario del Sistema';
        }
    }

    /**
     * Check if user is a basic user.
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Check if user is a customer (receives invoices).
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Check if user is an employee.
     */
    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    /**
     * Check if user is an accountant.
     */
    public function isAccountant(): bool
    {
        return $this->role === 'accountant';
    }

    /**
     * Check if user has a pending role request.
     */
    public function hasPendingRoleRequest(): bool
    {
        return !is_null($this->role_request) && !$this->role_approved;
    }

    /**
     * Approve user's role request.
     */
    public function approveRoleRequest(User $approver): bool
    {
        if (!$this->hasPendingRoleRequest()) {
            return false;
        }

        $this->update([
            'role' => $this->role_request,
            'role_approved' => true,
            'role_approved_at' => now(),
            'approved_by' => $approver->id,
            'role_request' => null, // Clear the request
        ]);

        return true;
    }

    /**
     * Deny user's role request.
     */
    public function denyRoleRequest(): bool
    {
        if (!$this->hasPendingRoleRequest()) {
            return false;
        }

        $this->update([
            'role_request' => null,
        ]);

        return true;
    }

    /**
     * Get the admin who approved this user's role.
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
