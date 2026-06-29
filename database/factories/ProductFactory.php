<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $catalogue = [
            'Prestation de conseil', 'Développement web', 'Maintenance informatique',
            'Hébergement annuel', 'Formation bureautique', 'Audit comptable',
            'Licence logicielle', 'Support technique', 'Création graphique',
        ];

        $name = fake()->randomElement($catalogue);

        return [
            'accountant_id' => null,
            'name' => $name,
            'reference' => 'REF-'.Str::upper(Str::random(6)),
            'description' => fake()->sentence(10),
            'unit_price' => fake()->numberBetween(10, 800) * 1000,
            'default_vat_rate' => 19.25,
            'unit' => fake()->randomElement(['unité', 'heure', 'jour', 'mois', 'forfait']),
            'is_active' => true,
        ];
    }
}
