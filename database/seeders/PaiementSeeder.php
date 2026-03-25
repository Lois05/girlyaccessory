<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paiement;
use App\Models\Commande;

class PaiementSeeder extends Seeder
{
    public function run()
    {
        $commandes = Commande::all();

        foreach ($commandes as $commande) {
            // Un paiement par commande
            Paiement::factory()->create([
                'commande_id' => $commande->id,
                'montant' => $commande->total,
                'statut' => 'réussi',
            ]);

            // Mettre à jour le statut de paiement de la commande
            $commande->statut_paiement = 'payé';
            $commande->save();
        }
    }
}
