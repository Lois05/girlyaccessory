<?php

namespace Database\Factories;

use App\Models\Favori;
use App\Models\User;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

class FavoriFactory extends Factory
{
    protected $model = Favori::class;

    public function definition()
    {
        return [
            'utilisateur_id' => User::factory(),
            'produit_id' => Produit::factory(),
        ];
    }
}
