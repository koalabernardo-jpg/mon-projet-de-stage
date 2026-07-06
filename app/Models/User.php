<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
public function isDG(): bool
    {
    return $this->role === 'dg';
    }
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'agent_id',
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

    // Relations
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    // Helpers rôles
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMagasinier(): bool
    {
        return $this->role === 'magasinier';
    }

    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    public function roles()
{
    return $this->belongsToMany(Role::class, 'role_user');
}
// Vérifie si l'utilisateur a un rôle spécifique
public function hasPermission(string $permission): bool
{
    return $this->roles()
                ->whereHas('permissions', fn($q) => $q->where('nom', $permission))
                ->exists();
}
}