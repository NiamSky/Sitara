<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
        ];
    }

    /**
     * Relationship: User has many roles (many-to-many)
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * Helper: Check if user has a specific role by name
     */
    public function hasRole(string $roleName): bool
    {
        return $this->roles->contains('name', $roleName);
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->roles()->whereIn('name', $roles)->exists();
    }

    /**
     * Check if user has all of the given roles
     */
    public function hasAllRoles(array $roles): bool
    {
        return $this->roles()->whereIn('name', $roles)->count() === count($roles);
    }

    /**
     * Assign roles to user
     */
    public function assignRole(string|array $roles): void
    {
        $roles = is_string($roles) ? [$roles] : $roles;
        $roleIds = Role::whereIn('name', $roles)->pluck('id');
        $this->roles()->syncWithoutDetaching($roleIds);
    }

    /**
     * Remove roles from user
     */
    public function removeRole(string|array $roles): void
    {
        $roles = is_string($roles) ? [$roles] : $roles;
        $roleIds = Role::whereIn('name', $roles)->pluck('id');
        $this->roles()->detach($roleIds);
    }
}
