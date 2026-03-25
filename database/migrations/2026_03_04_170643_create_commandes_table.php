<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_commande', 50)->unique();
            $table->foreignId('utilisateur_id')->constrained('utilisateurs')->onDelete('restrict');
            $table->foreignId('adresse_livraison_id')->constrained('adresses')->onDelete('restrict');
            $table->foreignId('adresse_facturation_id')->nullable()->constrained('adresses')->onDelete('restrict');
            $table->decimal('sous_total', 10, 2);
            $table->decimal('taxe', 10, 2);
            $table->decimal('frais_livraison', 10, 2);
            $table->decimal('total', 10, 2);
            $table->enum('statut', ['en_attente', 'en_cours', 'expédiée', 'livrée', 'annulée'])->default('en_attente');
            $table->enum('statut_paiement', ['en_attente', 'payé', 'échoué'])->default('en_attente');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('commandes');
    }
};
