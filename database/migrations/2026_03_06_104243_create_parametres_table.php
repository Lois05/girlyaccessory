<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
{
    if (!Schema::hasTable('parametres')) {
        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->string('cle')->unique();
            $table->text('valeur')->nullable();
            $table->timestamps();
        });
    }

    // Vérifier et insérer seulement les paramètres manquants
    $defaultParams = [
        'nom_site' => 'Ma Boutique',
        'email_contact' => 'contact@maboutique.com',
        'telephone' => '+225 01 23 45 67',
        'adresse' => 'Abidjan, Côte d\'Ivoire',
        'devise' => 'FCFA',
        'frais_port' => '2500',
        'seuil_livraison_gratuite' => '50000',
        'tva' => '18',
        'email_commandes' => 'commandes@maboutique.com',
        'maintenance_mode' => '0',
    ];

    foreach ($defaultParams as $cle => $valeur) {
        DB::table('parametres')->updateOrInsert(
            ['cle' => $cle],
            ['valeur' => $valeur, 'created_at' => now(), 'updated_at' => now()]
        );
    }
}

    public function down()
    {
        Schema::dropIfExists('parametres');
    }
};
