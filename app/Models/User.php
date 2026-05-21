<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Branch;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
    |----------------------------------------------------
    | ROLE CONSTANTS (SOURCE OF TRUTH)
    |----------------------------------------------------
    */
    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_CASHIER = 'cashier';
    public const ROLE_INVENTORY = 'inventory';

    /*
    |----------------------------------------------------
    | ROLE OPTIONS (FOR DROPDOWNS)
    |----------------------------------------------------
    */
    public static function roleOptions(): array
    {
        return [
            self::ROLE_SUPER_ADMIN => 'Admin',
            self::ROLE_ADMIN => 'Branch Manager',
            self::ROLE_CASHIER => 'Cashier',
            self::ROLE_INVENTORY => 'Inventory',
        ];
    }

    /*
    |----------------------------------------------------
    | MASS ASSIGNMENT
    |----------------------------------------------------
    */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'branch_id',
           'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |----------------------------------------------------
    | RELATIONSHIP
    |----------------------------------------------------
    */
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /*
    |----------------------------------------------------
    | ROLE CHECKS
    |----------------------------------------------------
    */
    public function isSuperAdmin()
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isCashier()
    {
        return $this->role === self::ROLE_CASHIER;
    }

    public function isInventory()
    {
        return $this->role === self::ROLE_INVENTORY;
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /*
    |----------------------------------------------------
    | ROLE LABEL (FOR UI DISPLAY)
    |----------------------------------------------------
    */
    public function getRoleLabel()
    {
        return self::roleOptions()[$this->role] ?? ucfirst($this->role);
    }


    public function isActive(): bool
{
    return (bool) $this->is_active;
}
}