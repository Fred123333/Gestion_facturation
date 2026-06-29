<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role_id' => Role::where('slug', Role::CLIENT)->value('id'),
            'is_active' => true,
            'phone' => fake()->numerify('6########'),
            'remember_token' => Str::random(10),
        ];
    }

    /** Compte non vérifié. */
    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }

    /** Compte désactivé. */
    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }

    /** Affecte un rôle par son slug. */
    public function role(string $slug): static
    {
        return $this->state(fn () => [
            'role_id' => Role::where('slug', $slug)->value('id'),
        ]);
    }
}
