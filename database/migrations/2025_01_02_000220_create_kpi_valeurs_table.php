<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_valeurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_definition_id')->constrained('kpi_definitions')->cascadeOnDelete();
            $table->foreignId('operateur_id')->nullable()->constrained('operateurs')->nullOnDelete();
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->string('periode'); // ex: 2027-01
            $table->float('valeur');
            $table->integer('n')->nullable(); // taille d'échantillon
            $table->timestamps();

            $table->index(['kpi_definition_id', 'periode']);
            $table->unique(['kpi_definition_id', 'operateur_id', 'region_id', 'periode'], 'kpi_valeur_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_valeurs');
    }
};
