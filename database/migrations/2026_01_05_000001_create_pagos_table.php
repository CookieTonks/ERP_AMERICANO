<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cargo_id')->constrained('cargos')->restrictOnDelete();
            $table->decimal('monto', 10, 2);
            $table->date('fecha');
            $table->enum('metodo', ['efectivo', 'transferencia', 'tarjeta', 'otro'])->nullable();
            $table->string('referencia', 100)->nullable();
            $table->string('notas', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
