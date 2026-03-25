<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,           // Dépendant de rien
            CategorieSeeder::class,      // Dépendant de rien
            AttributSeeder::class,       // Dépendant de rien
            ProduitSeeder::class,        // Dépend de Categorie et Attribut (via valeurs)
            AvisSeeder::class,            // Dépend de User et Produit
            AdresseSeeder::class,         // Dépend de User
            CommandeSeeder::class,        // Dépend de User, Adresse, Variation
            PaiementSeeder::class,        // Dépend de Commande
            PanierSeeder::class,          // Dépend de User et Variation
            FavoriSeeder::class,          // Dépend de User et Produit
        ]);
    }
}
