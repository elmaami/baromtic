<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_qos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_radio_id')->constrained('site_radios')->cascadeOnDelete();
            $table->timestampTz('ts');
            $table->float('latence')->nullable();
            $table->float('debit')->nullable();
            $table->integer('coupures')->nullable();
            $table->timestamps();

            $table->index(['site_radio_id', 'ts']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_qos');
    }
};
