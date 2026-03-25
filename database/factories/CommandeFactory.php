<?php

namespace Database\Factories;

use App\Models\Commande;
use App\Models\User;
use App\Models\Adresse;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommandeFactory extends Factory
{
    protected $model = Commande::class;

    public function definition()
    {
        $sousTotal = $this->faker->randomFloat(2, 20, 500);
        $taxe = $sousTotal * 0.2; // 20% de TVA
        $fraisLivraison = $this->faker->randomFloat(2, 0, 15);
        $total = $sousTotal + $taxe + $fraisLivraison;

        return [
            'numero_commande' => $this->faker->unique()->bothify('CMD-####-????'),
            'utilisateur_id' => User::factory(),
            'adresse_livraison_id' => Adresse::factory(),
            'adresse_facturation_id' => $this->faker->optional()->randomElement([Adresse::factory()]),
            'sous_total' => $sousTotal,
            'taxe' => $taxe,
            'frais_livraison' => $fraisLivraison,
            'total' => $total,
            'statut' => $this->faker->randomElement(['en_attente', 'en_cours', 'expédiée', 'livrée', 'annulée']),
            'statut_paiement' => $this->faker->randomElement(['en_attente', 'payé', 'échoué']),
            'notes' => $this->faker->optional()->text(),
        ];
    }
}
