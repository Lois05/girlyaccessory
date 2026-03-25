<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('adresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilisateur_id')->constrained('utilisateurs')->onDelete('cascade');
            $table->enum('type', ['livraison', 'facturation']);
            $table->string('prenom');
            $table->string('nom');
            $table->string('adresse_ligne1');
            $table->string('adresse_ligne2')->nullable();
            $table->string('code_postal', 20);
            $table->string('ville', 100);
            $table->string('pays', 100);
            $table->string('telephone', 20)->nullable();
            $table->boolean('est_defaut')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('adresses');
    }
};
