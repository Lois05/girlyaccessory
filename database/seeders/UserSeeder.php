<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Créer un administrateur
        User::create([
            'nom' => 'Admin',
            'prenom' => 'Super',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
            'sexe' => 'femme', // ou autre
            'telephone' => '0123456789',
            'est_admin' => true,
            'email_verified_at' => now(),
        ]);

        // Créer 10 utilisateurs normaux via la factory
        User::factory(10)->create();
    }
}
