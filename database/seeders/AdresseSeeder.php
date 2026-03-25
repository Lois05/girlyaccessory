<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adresse;
use App\Models\User;

class AdresseSeeder extends Seeder
{
    public function run()
    {
        $users = User::where('est_admin', false)->get();

        foreach ($users as $user) {
            // 1 ou 2 adresses par utilisateur
            $nbAdresses = rand(1, 2);
            for ($i = 0; $i < $nbAdresses; $i++) {
                $estDefaut = ($i == 0); // la première est l'adresse par défaut
                Adresse::factory()->create([
                    'utilisateur_id' => $user->id,
                    'est_defaut' => $estDefaut,
                ]);
            }
        }
    }
}
