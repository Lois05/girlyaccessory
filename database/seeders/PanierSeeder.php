<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Panier;
use App\Models\ArticlePanier;
use App\Models\User;
use App\Models\Variation;

class PanierSeeder extends Seeder
{
    public function run()
    {
        $users = User::where('est_admin', false)->get();

        foreach ($users as $user) {
            // 50% de chance d'avoir un panier actif
            if (rand(0, 1)) {
                $panier = Panier::create([
                    'utilisateur_id' => $user->id,
                    'session_id' => null,
                    'statut' => 'actif',
                ]);

                // Ajouter 1 à 3 articles
                $nbArticles = rand(1, 3);
                $variations = Variation::inRandomOrder()->take($nbArticles)->get();

                foreach ($variations as $variation) {
                    $prix = $variation->prix ?? $variation->produit->prix;
                    ArticlePanier::create([
                        'panier_id' => $panier->id,
                        'variation_id' => $variation->id,
                        'quantite' => rand(1, 2),
                        'prix_unitaire' => $prix,
                    ]);
                }
            }
        }
    }
}
