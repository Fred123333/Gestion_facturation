<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'recorded_by' => User::factory(),
            'amount' => fake()->numberBetween(50, 500) * 1000,
            'paid_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'method' => fake()->randomElement(array_keys(Payment::METHODS)),
            'reference' => fake()->boolean(50) ? 'TRX-'.fake()->numerify('########') : null,
            'notes' => null,
        ];
    }
}
