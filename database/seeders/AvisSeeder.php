<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Avis;
use App\Models\Produit;
use App\Models\User;

class AvisSeeder extends Seeder
{
    public function run()
    {
        $produits = Produit::all();
        $users = User::where('est_admin', false)->get();

        foreach ($produits as $produit) {
            $nbAvis = rand(0, 5);
            for ($i = 0; $i < $nbAvis; $i++) {
                Avis::create([
                    'utilisateur_id' => $users->random()->id,
                    'produit_id' => $produit->id,
                    'note' => rand(3, 5),
                    'titre' => $this->randomAvisTitre(),
                    'commentaire' => $this->randomAvisCommentaire(),
                    'est_approuve' => true,
                ]);
            }
        }
    }

    private function randomAvisTitre()
    {
        $titres = [
            'Super produit !', 'Très satisfaite', 'Conforme à mes attentes',
            'Ravie de mon achat', 'Qualité au top', 'Je recommande',
            'Parfait !', 'Magnifique', 'Excellent rapport qualité/prix'
        ];
        return $titres[array_rand($titres)];
    }

    private function randomAvisCommentaire()
    {
        $commentaires = [
            'La qualité est au rendez-vous, livraison rapide.',
            'Très belle matière, confortable. Taille bien.',
            'Conforme à la description, je suis ravie.',
            'Produit fidèle aux photos, je recommande ce vendeur.',
            'Un peu petit, mais après échange tout est parfait.',
            'Livraison rapide, emballage soigné. Merci !',
            'Je l\'ai acheté pour offrir, la personne a adoré.',
            'Rien à redire, tout est parfait.'
        ];
        return $commentaires[array_rand($commentaires)];
    }
}
