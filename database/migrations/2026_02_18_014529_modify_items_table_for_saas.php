<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::table('items', function (Blueprint $table) {
        // FK al restaurante (Indispensable para filtrar rápido en la API)
        $table->foreignId('restaurant_id')->after('id')->constrained()->onDelete('cascade');
        
        // El precio: Argon no lo trae por defecto
        $table->decimal('price', 10, 2)->after('name')->default(0);
        
        // Control de stock (Agotado)
        $table->boolean('is_available')->default(true)->after('status');
        
        // Para destacar platillos en el menú (Recomendaciones)
        $table->boolean('is_featured')->default(false)->after('is_available');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('items', function (Blueprint $table) {
        $table->dropForeign(['restaurant_id']);
        $table->dropColumn(['restaurant_id', 'price', 'is_available', 'is_featured']);
    });
    }
};
