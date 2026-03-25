<?php

namespace Database\Factories;

use App\Models\Variation;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

class VariationFactory extends Factory
{
    protected $model = Variation::class;

    public function definition()
    {
        return [
            'produit_id' => Produit::factory(),
            'prix' => $this->faker->optional(0.5)->randomFloat(2, 5, 150),
            'stock' => $this->faker->numberBetween(0, 50),
            'sku' => $this->faker->optional()->bothify('VAR-####-????'),
            'image' => $this->faker->optional()->imageUrl(),
        ];
    }
}
