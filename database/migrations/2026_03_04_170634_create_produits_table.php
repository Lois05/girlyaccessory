<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 255);
            $table->string('slug', 191)->unique();
            $table->text('description');
            $table->decimal('prix', 10, 2);
            $table->decimal('prix_comparaison', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->string('sku', 100)->unique();
            $table->foreignId('categorie_id')->constrained('categories')->onDelete('restrict');
            $table->boolean('est_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('produits');
    }
};
