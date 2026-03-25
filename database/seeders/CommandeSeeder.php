<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Commande;
use App\Models\ArticleCommande;
use App\Models\User;
use App\Models\Variation;

class CommandeSeeder extends Seeder
{
    public function run()
    {
        $users = User::where('est_admin', false)->get(); // This returns Eloquent models, not stdClass
        $variations = Variation::all();

        foreach ($users as $user) {
            $nbCommandes = rand(0, 3);
            for ($i = 0; $i < $nbCommandes; $i++) {
                // Récupérer une adresse de l'utilisateur
                $adresse = $user->adresses()->inRandomOrder()->first(); // $user must be an Eloquent model, not stdClass
                if (!$adresse) continue;

                // Créer la commande
                $commande = Commande::factory()->create([
                    'utilisateur_id' => $user->id,
                    'adresse_livraison_id' => $adresse->id,
                    'adresse_facturation_id' => $adresse->id,
                ]);

                // Ajouter 1 à 3 articles
                $nbArticles = rand(1, 3);
                $totalCommande = 0;
                for ($j = 0; $j < $nbArticles; $j++) {
                    $variation = $variations->random();
                    $quantite = rand(1, 2);
                    $prix = $variation->prix ?? $variation->produit->prix;
                    $totalLigne = $quantite * $prix;
                    $totalCommande += $totalLigne;

                    ArticleCommande::create([
                        'commande_id' => $commande->id,
                        'variation_id' => $variation->id,
                        'quantite' => $quantite,
                        'prix_unitaire' => $prix,
                        'total_ligne' => $totalLigne,
                    ]);
                }

                // Mettre à jour les totaux de la commande
                $commande->sous_total = $totalCommande;
                $commande->taxe = $totalCommande * 0.2;
                $commande->total = $commande->sous_total + $commande->taxe + $commande->frais_livraison;
                $commande->save();
            }
        }
    }
}
