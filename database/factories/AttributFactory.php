<?php

namespace Database\Factories;

use App\Models\Attribut;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttributFactory extends Factory
{
    protected $model = Attribut::class;

    public function definition()
    {
        return [
            'nom' => $this->faker->unique()->randomElement(['Taille', 'Couleur', 'Matière', 'Pointure', 'Type de peau', 'Style']),
            'type' => $this->faker->randomElement(['texte', 'selection', 'couleur']),
        ];
    }
}