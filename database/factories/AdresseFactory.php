<?php

namespace Database\Factories;

use App\Models\Adresse;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdresseFactory extends Factory
{
    protected $model = Adresse::class;

    public function definition()
    {
        return [
            'utilisateur_id' => User::factory(),
            'type' => $this->faker->randomElement(['livraison', 'facturation']),
            'prenom' => $this->faker->firstName(),
            'nom' => $this->faker->lastName(),
            'adresse_ligne1' => $this->faker->streetAddress(),
            'adresse_ligne2' => $this->faker->optional()->secondaryAddress(),
            'code_postal' => $this->faker->postcode(),
            'ville' => $this->faker->city(),
            'pays' => $this->faker->country(),
            'telephone' => $this->faker->phoneNumber(),
            'est_defaut' => false,
        ];
    }
}
