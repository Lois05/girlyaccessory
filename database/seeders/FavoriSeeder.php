<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Favori;
use App\Models\User;
use App\Models\Produit;

class FavoriSeeder extends Seeder
{
    public function run()
    {
        $users = User::where('est_admin', false)->get();
        $produits = Produit::all();

        foreach ($users as $user) {
            $nbFavoris = rand(0, 5);
            $produitsPris = $produits->random(min($nbFavoris, $produits->count()));

            foreach ($produitsPris as $produit) {
                Favori::firstOrCreate([
                    'utilisateur_id' => $user->id,
                    'produit_id' => $produit->id,
                ]);
            }
        }
    }
}
