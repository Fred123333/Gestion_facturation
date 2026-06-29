<?php

namespace Database\Factories;

use App\Models\InvoiceItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InvoiceItem>
 */
class InvoiceItemFactory extends Factory
{
    protected $model = InvoiceItem::class;

    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 10);
        $unitPrice = fake()->numberBetween(10, 500) * 1000;
        $vatRate = 19.25;
        $discountRate = fake()->randomElement([0, 0, 0, 5, 10]);

        $computed = InvoiceItem::compute($quantity, $unitPrice, $vatRate, $discountRate);

        return [
            'product_id' => null,
            'description' => fake()->randomElement([
                'Prestation de conseil', 'Développement web', 'Maintenance',
                'Hébergement', 'Formation', 'Support technique',
            ]),
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'vat_rate' => $vatRate,
            'discount_rate' => $discountRate,
            'line_subtotal' => $computed['line_subtotal'],
            'line_total' => $computed['line_total'],
        ];
    }

    public function forProduct(Product $product): static
    {
        return $this->state(fn () => [
            'product_id' => $product->id,
            'description' => $product->name,
            'unit_price' => $product->unit_price,
            'vat_rate' => $product->default_vat_rate,
        ]);
    }
}
