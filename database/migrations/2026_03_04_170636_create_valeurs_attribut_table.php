<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('valeurs_attribut', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attribut_id')->constrained('attributs')->onDelete('cascade');
            $table->string('valeur', 100);
            $table->string('code_couleur', 7)->nullable();
            $table->integer('ordre')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('valeurs_attribut');
    }
};
