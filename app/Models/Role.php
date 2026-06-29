<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    // Slugs de référence — utilisés partout pour le contrôle d'accès.
    public const ADMIN = 'admin';
    public const ACCOUNTANT = 'comptable';
    public const CLIENT = 'client';

    protected $fillable = ['name', 'slug', 'description'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
