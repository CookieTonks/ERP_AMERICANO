<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cargos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jugador_id')->constrained('jugadores')->restrictOnDelete();
            $table->foreignId('cargo_grupo_id')->nullable()->constrained('cargo_grupos')->nullOnDelete();
            $table->foreignId('concepto_pago_id')->constrained('conceptos_pago')->restrictOnDelete();
            $table->string('descripcion', 255)->nullable();
            $table->decimal('monto', 10, 2);
            $table->date('fecha_vencimiento')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cargos');
    }
};
