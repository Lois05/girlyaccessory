<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('visites', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 191); // ← Limite à 191
            $table->string('ip_address', 45)->nullable();
            $table->string('page')->nullable();
            $table->timestamp('visited_at')->useCurrent();

            $table->index(['session_id', 'visited_at']); // Maintenant valide
            $table->index('visited_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('visites');
    }
};
