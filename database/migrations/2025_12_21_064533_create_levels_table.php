<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            
            // DATOS DEL NIVEL ACADÉMICO
            $table->string('name');         // Ej: "Cinturón Blanco", "Inglés Básico"
            $table->integer('sequence_order')->default(1); // Para ordenarlos (1, 2, 3...)
            $table->string('color', 7)->default('#11CDEF'); // Color para el calendario/lista
            $table->text('description')->nullable(); // Opcional
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('levels');
    }
};