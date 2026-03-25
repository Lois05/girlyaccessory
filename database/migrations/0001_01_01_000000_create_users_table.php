<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');               // nom de famille
            $table->string('prenom');             // prénom
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');           // gardé en anglais pour l'auth
            $table->enum('sexe', ['homme', 'femme', 'autre'])->nullable();
            $table->string('telephone')->nullable();
            $table->boolean('est_admin')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        // Tables système (inchangées)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index(); // référence la table utilisateurs via le modèle
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
