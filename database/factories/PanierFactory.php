<?php

namespace Database\Factories;

use App\Models\Panier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PanierFactory extends Factory
{
    protected $model = Panier::class;

    public function definition()
    {
        return [
            'utilisateur_id' => User::factory(),
            'session_id' => $this->faker->optional()->uuid(),
            'statut' => $this->faker->randomElement(['actif', 'abandonné', 'converti']),
        ];
    }
}
