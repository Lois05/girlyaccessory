<?php

namespace Database\Factories;

use App\Models\ArticleCommande;
use App\Models\Commande;
use App\Models\Variation;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleCommandeFactory extends Factory
{
    protected $model = ArticleCommande::class;

    public function definition()
    {
        $quantite = $this->faker->numberBetween(1, 5);
        $prixUnitaire = $this->faker->randomFloat(2, 10, 100);
        return [
            'commande_id' => Commande::factory(),
            'variation_id' => Variation::factory(),
            'quantite' => $quantite,
            'prix_unitaire' => $prixUnitaire,
            'total_ligne' => $quantite * $prixUnitaire,
        ];
    }
}
