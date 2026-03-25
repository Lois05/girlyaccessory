<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attribut;
use App\Models\ValeurAttribut;

class AttributSeeder extends Seeder
{
    public function run()
    {
        // Attribut Taille (vêtements)
        $taille = Attribut::create(['nom' => 'Taille', 'type' => 'selection']);
        $valeursTaille = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        foreach ($valeursTaille as $index => $v) {
            ValeurAttribut::create([
                'attribut_id' => $taille->id,
                'valeur' => $v,
                'ordre' => $index,
            ]);
        }

        // Attribut Pointure (chaussures)
        $pointure = Attribut::create(['nom' => 'Pointure', 'type' => 'selection']);
        for ($i = 35; $i <= 42; $i++) {
            ValeurAttribut::create([
                'attribut_id' => $pointure->id,
                'valeur' => (string)$i,
                'ordre' => $i - 35,
            ]);
        }

        // Attribut Couleur
        $couleur = Attribut::create(['nom' => 'Couleur', 'type' => 'couleur']);
        $couleurs = [
            ['Rouge', '#FF0000'],
            ['Bleu', '#0000FF'],
            ['Vert', '#00FF00'],
            ['Noir', '#000000'],
            ['Blanc', '#FFFFFF'],
            ['Beige', '#F5F5DC'],
            ['Rose', '#FFC0CB'],
        ];
        foreach ($couleurs as $index => $c) {
            ValeurAttribut::create([
                'attribut_id' => $couleur->id,
                'valeur' => $c[0],
                'code_couleur' => $c[1],
                'ordre' => $index,
            ]);
        }

        // Attribut Matière
        $matiere = Attribut::create(['nom' => 'Matière', 'type' => 'selection']);
        $matieres = ['Coton', 'Polyester', 'Soie', 'Lin', 'Laine', 'Cuir', 'Dentelle'];
        foreach ($matieres as $index => $m) {
            ValeurAttribut::create([
                'attribut_id' => $matiere->id,
                'valeur' => $m,
                'ordre' => $index,
            ]);
        }

        // Attribut Type de peau (cosmétiques)
        $typePeau = Attribut::create(['nom' => 'Type de peau', 'type' => 'selection']);
        $types = ['Sèche', 'Grasse', 'Mixte', 'Normale', 'Sensible'];
        foreach ($types as $index => $t) {
            ValeurAttribut::create([
                'attribut_id' => $typePeau->id,
                'valeur' => $t,
                'ordre' => $index,
            ]);
        }

        // Attribut Type de cheveux
        $typeCheveux = Attribut::create(['nom' => 'Type de cheveux', 'type' => 'selection']);
        $cheveux = ['Secs', 'Gras', 'Normaux', 'Abîmés', 'Colorés'];
        foreach ($cheveux as $index => $c) {
            ValeurAttribut::create([
                'attribut_id' => $typeCheveux->id,
                'valeur' => $c,
                'ordre' => $index,
            ]);
        }
    }
}
