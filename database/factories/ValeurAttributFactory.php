<?php

namespace Database\Factories;

use App\Models\ValeurAttribut;
use App\Models\Attribut;
use Illuminate\Database\Eloquent\Factories\Factory;

class ValeurAttributFactory extends Factory
{
    protected $model = ValeurAttribut::class;

    public function definition()
    {
        $attribut = Attribut::inRandomOrder()->first() ?? Attribut::factory()->create();
        $type = $attribut->type;

        $valeur = match($type) {
            'couleur' => $this->faker->safeColorName(),
            'selection' => $this->faker->randomElement(['S', 'M', 'L', 'XL', 'Petit', 'Moyen', 'Grand', '38', '39', '40']),
            default => $this->faker->word(),
        };

        return [
            'attribut_id' => $attribut->id,
            'valeur' => $valeur,
            'code_couleur' => $type === 'couleur' ? $this->faker->hexColor() : null,
            'ordre' => $this->faker->numberBetween(0, 10),
        ];
    }
}
