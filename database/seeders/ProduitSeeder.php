<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produit;
use App\Models\Variation;
use App\Models\Categorie;
use App\Models\ValeurAttribut;

class ProduitSeeder extends Seeder
{
    public function run()
    {
        // Récupérer les catégories par slug
        $robeCat = Categorie::where('slug', 'robes')->first();
        $basketCat = Categorie::where('slug', 'baskets')->first();
        $sacCat = Categorie::where('slug', 'sacs-a-main')->first();
        $soinVisageCat = Categorie::where('slug', 'soins-visage')->first();
        $topCat = Categorie::where('slug', 'tops-chemisiers')->first();

        // Récupérer les valeurs d'attributs nécessaires
        $tailles = ValeurAttribut::whereHas('attribut', fn($q) => $q->where('nom', 'Taille'))->get();
        $couleurs = ValeurAttribut::whereHas('attribut', fn($q) => $q->where('nom', 'Couleur'))->get();
        $pointures = ValeurAttribut::whereHas('attribut', fn($q) => $q->where('nom', 'Pointure'))->get();

        // Produit 1 : Robe fleurie
        if ($robeCat) {
            $produit1 = Produit::create([
                'nom' => 'Robe fleurie d\'été',
                'slug' => 'robe-fleurie-ete',
                'description' => 'Une magnifique robe légère parfaite pour l\'été. Imprimé floral, manches courtes, tissu fluide.',
                'prix' => 6500.00,
                'prix_comparaison' => 7000.00,
                'stock' => 50,
                'sku' => 'ROBE001',
                'categorie_id' => $robeCat->id,
                'est_active' => true,
            ]);

            // Variations : combinaisons taille x couleur
            foreach ($couleurs as $couleur) {
                foreach ($tailles as $taille) {
                    $variation = Variation::create([
                        'produit_id' => $produit1->id,
                        'prix' => null, // utilise le prix du produit
                        'stock' => rand(5, 15),
                        'sku' => 'ROBE001-' . $couleur->valeur . '-' . $taille->valeur,
                        'image' => null,
                    ]);
                    $variation->valeursAttribut()->attach([$taille->id, $couleur->id]);
                }
            }
        }

        // Produit 2 : Baskets mode
        if ($basketCat) {
            $produit2 = Produit::create([
                'nom' => 'Baskets mode blanc',
                'slug' => 'baskets-mode-blanc',
                'description' => 'Baskets tendance, semelle confortable, parfaites pour un look décontracté. Disponibles en plusieurs pointures.',
                'prix' => 7900.00,
                'prix_comparaison' => null,
                'stock' => 30,
                'sku' => 'BSK001',
                'categorie_id' => $basketCat->id,
                'est_active' => true,
            ]);

            foreach ($pointures as $pointure) {
                $variation = Variation::create([
                    'produit_id' => $produit2->id,
                    'prix' => null,
                    'stock' => rand(2, 8),
                    'sku' => 'BSK001-' . $pointure->valeur,
                    'image' => null,
                ]);
                $variation->valeursAttribut()->attach($pointure->id);
            }
        }

        // Produit 3 : Sac en cuir
        if ($sacCat) {
            $produit3 = Produit::create([
                'nom' => 'Sac en cuir noir',
                'slug' => 'sac-cuir-noir',
                'description' => 'Sac à main en cuir véritable, élégant et intemporel. Compartiment principal et poche intérieure.',
                'prix' => 5000.00,
                'prix_comparaison' => 6500.00,
                'stock' => 15,
                'sku' => 'SAC001',
                'categorie_id' => $sacCat->id,
                'est_active' => true,
            ]);

            Variation::create([
                'produit_id' => $produit3->id,
                'prix' => null,
                'stock' => 15,
                'sku' => 'SAC001',
                'image' => null,
            ]);
        }

        // Produit 4 : Crème hydratante
        if ($soinVisageCat) {
            $produit4 = Produit::create([
                'nom' => 'Crème hydratante visage',
                'slug' => 'creme-hydratante-visage',
                'description' => 'Crème légère pour tous types de peaux. Hydratation 24h, non comédogène.',
                'prix' => 6500.00,
                'prix_comparaison' => 5600.00,
                'stock' => 100,
                'sku' => 'COS001',
                'categorie_id' => $soinVisageCat->id,
                'est_active' => true,
            ]);

            Variation::create([
                'produit_id' => $produit4->id,
                'prix' => null,
                'stock' => 100,
                'sku' => 'COS001',
                'image' => null,
            ]);
        }

        // Produit 5 : Top en dentelle
        if ($topCat) {
            $produit5 = Produit::create([
                'nom' => 'Top en dentelle',
                'slug' => 'top-dentelle',
                'description' => 'Top délicat en dentelle, parfait pour une soirée. Doublure intégrée.',
                'prix' => 3000.00,
                'prix_comparaison' => 4500.00,
                'stock' => 25,
                'sku' => 'TOP001',
                'categorie_id' => $topCat->id,
                'est_active' => true,
            ]);

            foreach ($couleurs->take(3) as $couleur) {
                foreach ($tailles->take(4) as $taille) {
                    $variation = Variation::create([
                        'produit_id' => $produit5->id,
                        'prix' => null,
                        'stock' => rand(3, 10),
                        'sku' => 'TOP001-' . $couleur->valeur . '-' . $taille->valeur,
                        'image' => null,
                    ]);
                    $variation->valeursAttribut()->attach([$taille->id, $couleur->id]);
                }
            }
        }
    }
}
