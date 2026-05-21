<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipo', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('logo', 255)->nullable();
            $table->string('color_primario', 7)->default('#1a3a5c');
            $table->string('color_secundario', 7)->default('#e8b400');
            $table->string('color_acento', 7)->default('#ffffff');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipo');
    }
};
