<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('attributs', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->enum('type', ['texte', 'nombre', 'selection', 'couleur']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('attributs');
    }
};
