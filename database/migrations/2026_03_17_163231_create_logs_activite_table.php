<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('logs_activite', function (Blueprint $table) {
            $table->id();
            $table->string('type', 191); // ← Limite ajoutée
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('message');
            $table->json('details')->nullable();
            $table->timestamps();

            $table->index(['type', 'created_at']); // Index désormais valide
        });
    }

    public function down()
    {
        Schema::dropIfExists('logs_activite');
    }
};
