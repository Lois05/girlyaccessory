<?php

namespace Database\Factories;

use App\Models\Produit;
use App\Models\Categorie;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProduitFactory extends Factory
{
    protected $model = Produit::class;

    public function definition()
    {
        $name = $this->faker->unique()->words(3, true);
        return [
            'nom' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->paragraphs(3, true),
            'prix' => $this->faker->randomFloat(2, 10, 200),
            'prix_comparaison' => $this->faker->optional(0.3)->randomFloat(2, 15, 250),
            'stock' => $this->faker->numberBetween(0, 100),
            'sku' => strtoupper($this->faker->unique()->bothify('SKU-####-????')),
            'categorie_id' => Categorie::factory(),
            'est_active' => true,
        ];
    }
}
