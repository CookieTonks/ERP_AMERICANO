<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos')->cascadeOnDelete();
            $table->date('fecha');
            $table->time('hora')->nullable();
            $table->string('rival', 150);
            $table->string('lugar', 200)->nullable();
            $table->enum('resultado', ['pendiente', 'ganado', 'perdido', 'empate', 'cancelado'])
                  ->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partidos');
    }
};
