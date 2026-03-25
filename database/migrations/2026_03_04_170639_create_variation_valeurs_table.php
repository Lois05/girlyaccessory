<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('variation_valeurs', function (Blueprint $table) {
            $table->foreignId('variation_id')->constrained('variations')->onDelete('cascade');
            $table->foreignId('valeur_attribut_id')->constrained('valeurs_attribut')->onDelete('cascade');
            $table->primary(['variation_id', 'valeur_attribut_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('variation_valeurs');
    }
};
