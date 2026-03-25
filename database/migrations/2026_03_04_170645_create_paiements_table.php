<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('paiements', function (Blueprint $table) {
        $table->id();
        $table->foreignId('commande_id')->constrained()->onDelete('cascade');
        $table->enum('methode', ['MTN', 'MOOV', 'CELTIIS']);
        $table->string('transaction_id')->nullable();
        $table->decimal('montant', 10, 2);
        $table->enum('statut', ['en_attente', 'réussi', 'échoué'])->default('en_attente');
        $table->json('payload')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
