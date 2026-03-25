<?php

namespace Database\Factories;

use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategorieFactory extends Factory
{
    protected $model = Categorie::class;

    public function definition()
    {
        $name = $this->faker->unique()->words(2, true);
        return [
            'nom' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(),
            'categorie_parent_id' => null,
            'est_active' => true,
            'ordre' => $this->faker->numberBetween(0, 10),
        ];
    }
}
