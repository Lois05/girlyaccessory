<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorieSeeder extends Seeder
{
    public function run()
    {
        // Catégories principales
        $vetements = Categorie::create([
            'nom' => 'Vêtements',
            'slug' => 'vetements',
            'description' => 'Tous nos vêtements pour femme',
            'est_active' => true,
            'ordre' => 1,
        ]);

        $chaussures = Categorie::create([
            'nom' => 'Chaussures',
            'slug' => 'chaussures',
            'description' => 'Chaussures pour toutes les occasions',
            'est_active' => true,
            'ordre' => 2,
        ]);

        $sacs = Categorie::create([
            'nom' => 'Sacs & Accessoires',
            'slug' => 'sacs-accessoires',
            'description' => 'Sacs, ceintures, bijoux...',
            'est_active' => true,
            'ordre' => 3,
        ]);

        $beaute = Categorie::create([
            'nom' => 'Beauté & Soins',
            'slug' => 'beaute-soins',
            'description' => 'Soins pour le visage, le corps, les cheveux',
            'est_active' => true,
            'ordre' => 4,
        ]);

        // Sous-catégories Vêtements
        Categorie::create([
            'nom' => 'Robes',
            'slug' => 'robes',
            'description' => 'Robes longues, courtes, soirée...',
            'categorie_parent_id' => $vetements->id,
            'est_active' => true,
            'ordre' => 1,
        ]);

        Categorie::create([
            'nom' => 'Tops & Chemisiers',
            'slug' => 'tops-chemisiers',
            'description' => 'Tous nos hauts',
            'categorie_parent_id' => $vetements->id,
            'est_active' => true,
            'ordre' => 2,
        ]);

        Categorie::create([
            'nom' => 'Pantalons & Jeans',
            'slug' => 'pantalons-jeans',
            'description' => 'Pantalons, jeans, leggings',
            'categorie_parent_id' => $vetements->id,
            'est_active' => true,
            'ordre' => 3,
        ]);

        Categorie::create([
            'nom' => 'Manteaux & Vestes',
            'slug' => 'manteaux-vestes',
            'description' => 'Pour l\'hiver et la mi-saison',
            'categorie_parent_id' => $vetements->id,
            'est_active' => true,
            'ordre' => 4,
        ]);

        // Sous-catégories Chaussures
        Categorie::create([
            'nom' => 'Baskets',
            'slug' => 'baskets',
            'description' => 'Baskets mode et confort',
            'categorie_parent_id' => $chaussures->id,
            'est_active' => true,
            'ordre' => 1,
        ]);

        Categorie::create([
            'nom' => 'Escarpins',
            'slug' => 'escarpins',
            'description' => 'Talons pour toutes les occasions',
            'categorie_parent_id' => $chaussures->id,
            'est_active' => true,
            'ordre' => 2,
        ]);

        Categorie::create([
            'nom' => 'Bottes',
            'slug' => 'bottes',
            'description' => 'Bottes et bottines',
            'categorie_parent_id' => $chaussures->id,
            'est_active' => true,
            'ordre' => 3,
        ]);

        // Sous-catégories Sacs & Accessoires
        Categorie::create([
            'nom' => 'Sacs à main',
            'slug' => 'sacs-a-main',
            'description' => 'Sacs pour le quotidien',
            'categorie_parent_id' => $sacs->id,
            'est_active' => true,
            'ordre' => 1,
        ]);

        Categorie::create([
            'nom' => 'Bijoux',
            'slug' => 'bijoux',
            'description' => 'Colliers, boucles d\'oreilles, bracelets',
            'categorie_parent_id' => $sacs->id,
            'est_active' => true,
            'ordre' => 2,
        ]);

        Categorie::create([
            'nom' => 'Ceintures',
            'slug' => 'ceintures',
            'description' => 'Ceintures en cuir et autres matières',
            'categorie_parent_id' => $sacs->id,
            'est_active' => true,
            'ordre' => 3,
        ]);

        // Sous-catégories Beauté & Soins
        Categorie::create([
            'nom' => 'Soins visage',
            'slug' => 'soins-visage',
            'description' => 'Crèmes, sérums, nettoyants',
            'categorie_parent_id' => $beaute->id,
            'est_active' => true,
            'ordre' => 1,
        ]);

        Categorie::create([
            'nom' => 'Soins cheveux',
            'slug' => 'soins-cheveux',
            'description' => 'Shampoings, après-shampoings, masques',
            'categorie_parent_id' => $beaute->id,
            'est_active' => true,
            'ordre' => 2,
        ]);

        Categorie::create([
            'nom' => 'Maquillage',
            'slug' => 'maquillage',
            'description' => 'Rouge à lèvres, fonds de teint, mascaras',
            'categorie_parent_id' => $beaute->id,
            'est_active' => true,
            'ordre' => 3,
        ]);
    }
}
