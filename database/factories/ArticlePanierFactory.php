<?php

namespace Database\Factories;

use App\Models\ArticlePanier;
use App\Models\Panier;
use App\Models\Variation;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticlePanierFactory extends Factory
{
    protected $model = ArticlePanier::class;

    public function definition()
    {
        return [
            'panier_id' => Panier::factory(),
            'variation_id' => Variation::factory(),
            'quantite' => $this->faker->numberBetween(1, 3),
            'prix_unitaire' => $this->faker->randomFloat(2, 10, 100),
        ];
    }
}
