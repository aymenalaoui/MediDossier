<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    private ?array $permissionsCache = null;

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_active' => 'boolean'];
    }

    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }

    public function hasPermission(string $permission): bool
    {
        $this->permissionsCache ??= RolePermission::where('role', $this->role)->pluck('permission')->all();

        return in_array($permission, $this->permissionsCache, true);
    }

    public function isMedecin(): bool
    {
        return $this->role === 'medecin';
    }

    public function getRoleLabelAttribute(): string
    {
        return config('permissions.roles')[$this->role] ?? $this->role;
    }
}
