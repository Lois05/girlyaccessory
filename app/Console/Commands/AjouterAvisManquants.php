<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Produit;
use App\Models\Avis;
use App\Models\User;

class AjouterAvisManquants extends Command
{
    protected $signature = 'avis:ajouter';
    protected $description = 'Ajoute des avis factices aux produits qui n’en ont pas';

    public function handle()
    {
        $users = User::where('est_admin', false)->get();
        if ($users->isEmpty()) {
            $this->error('Aucun utilisateur client trouvé');
            return;
        }

        $produitsSansAvis = Produit::whereDoesntHave('avis')->get();

        if ($produitsSansAvis->isEmpty()) {
            $this->info('Tous les produits ont déjà des avis.');
            return;
        }

        foreach ($produitsSansAvis as $produit) {
            $nbAvis = rand(1, 3);
            for ($i = 0; $i < $nbAvis; $i++) {
                Avis::create([
                    'utilisateur_id' => $users->random()->id,
                    'produit_id' => $produit->id,
                    'note' => rand(3, 5),
                    'titre' => 'Avis automatique',
                    'commentaire' => 'Produit sympa, je recommande.',
                    'est_approuve' => true,
                ]);
            }
            $this->info("Ajouté $nbAvis avis pour {$produit->nom}");
        }

        $this->info('Terminé.');
    }
}
