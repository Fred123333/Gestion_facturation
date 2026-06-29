<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role_id',
        'is_active', 'phone', 'google_id', 'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /* ---------------------------------------------------------------------
     |  Relations
     | -------------------------------------------------------------------- */

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /** Fiche client liée (pour un utilisateur ayant le rôle « client »). */
    public function clientProfile(): HasOne
    {
        return $this->hasOne(Client::class, 'user_id');
    }

    /** Clients gérés par ce comptable. */
    public function managedClients(): HasMany
    {
        return $this->hasMany(Client::class, 'accountant_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'accountant_id');
    }

    /* ---------------------------------------------------------------------
     |  Rôles
     | -------------------------------------------------------------------- */

    public function hasRole(string $slug): bool
    {
        return optional($this->role)->slug === $slug;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(Role::ADMIN);
    }

    public function isAccountant(): bool
    {
        return $this->hasRole(Role::ACCOUNTANT);
    }

    public function isClient(): bool
    {
        return $this->hasRole(Role::CLIENT);
    }

    /** Route du tableau de bord selon le rôle. */
    public function dashboardRoute(): string
    {
        return match (optional($this->role)->slug) {
            Role::ADMIN => 'admin.dashboard',
            Role::ACCOUNTANT => 'accountant.dashboard',
            default => 'client.dashboard',
        };
    }
}
