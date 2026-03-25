<?php

namespace Database\Factories;

use App\Models\Paiement;
use App\Models\Commande;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaiementFactory extends Factory
{
    protected $model = Paiement::class;

    public function definition()
    {
        return [
            'commande_id' => Commande::factory(),
            'methode' => $this->faker->randomElement(['MTN', 'MOOV', 'CELTIIS']),
            'transaction_id' => $this->faker->uuid(),
            'montant' => $this->faker->randomFloat(2, 20, 500),
            'statut' => $this->faker->randomElement(['en_attente', 'réussi', 'échoué']),
            'payload' => json_encode(['test' => true]),
        ];
    }
}
