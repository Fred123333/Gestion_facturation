<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 *
 * Génère l'en-tête d'une facture. Les lignes et les totaux sont ajoutés
 * ensuite (voir InvoiceSeeder) puis recalculés via recalculateTotals().
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $issue = fake()->dateTimeBetween('-8 months', 'now');
        $due = (clone $issue)->modify('+30 days');

        return [
            'invoice_number' => Invoice::generateNumber(),
            'reference' => fake()->boolean(40) ? 'BC-'.fake()->numerify('#####') : null,
            'client_id' => Client::factory(),
            'created_by' => User::factory(),
            'issue_date' => $issue,
            'due_date' => $due,
            'status' => Invoice::DRAFT,
            'notes' => fake()->boolean(30) ? fake()->sentence(8) : null,
            'subtotal' => 0,
            'discount_total' => 0,
            'vat_total' => 0,
            'total' => 0,
            'currency' => 'XAF',
        ];
    }

    public function status(string $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
