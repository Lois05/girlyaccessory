<?php
// database/migrations/xxxx_create_conversations_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            // ✅ Adaptation à ta table 'utilisateurs'
            $table->foreignId('client_id')->constrained('utilisateurs')->onDelete('cascade');
            $table->foreignId('admin_id')->nullable()->constrained('utilisateurs')->onDelete('set null');

            $table->enum('statut', ['ouverte', 'fermee'])->default('ouverte');
            $table->timestamp('dernier_message_at')->nullable();
            $table->timestamps();

            $table->index(['client_id', 'statut']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('conversations');
    }
};
