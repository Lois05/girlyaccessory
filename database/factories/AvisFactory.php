<?php

namespace Database\Factories;

use App\Models\Avis;
use App\Models\User;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

class AvisFactory extends Factory
{
    protected $model = Avis::class;

    public function definition()
    {
        return [
            'utilisateur_id' => User::factory(),
            'produit_id' => Produit::factory(),
            'note' => $this->faker->numberBetween(1, 5),
            'titre' => $this->faker->optional()->sentence(),
            'commentaire' => $this->faker->paragraph(),
            'est_approuve' => $this->faker->boolean(80),
        ];
    }
}
