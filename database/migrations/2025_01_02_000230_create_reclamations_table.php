<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reclamations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('operateur_id')->constrained('operateurs')->cascadeOnDelete();
            $table->string('categorie');
            $table->text('description')->nullable();
            $table->string('statut')->default('ouverte');
            $table->integer('delai')->nullable(); // délai de résolution en heures
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reclamations');
    }
};
