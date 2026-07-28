<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reponses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('menage_id')->nullable()->constrained('menages')->nullOnDelete();
            $table->foreignId('operateur_id')->nullable()->constrained('operateurs')->nullOnDelete();
            $table->jsonb('valeur');
            $table->timestampTz('horodatage');
            $table->string('source')->default('web');
            $table->timestamps();

            $table->index(['question_id', 'horodatage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reponses');
    }
};
