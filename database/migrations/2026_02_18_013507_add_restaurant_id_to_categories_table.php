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
       Schema::table('categories', function (Blueprint $table) {
        // FK al restaurante (la clave del multi-tenancy)
        $table->foreignId('restaurant_id')->after('id')->constrained()->onDelete('cascade');
        
        // Lógica de horarios (Dayparting)
        $table->time('start_time')->nullable()->after('description'); // Ej: 08:00:00
        $table->time('end_time')->nullable()->after('start_time');    // Ej: 12:00:00
        
        // Orden y Estado
        $table->integer('sort_order')->default(0)->after('end_time');
        $table->boolean('is_active')->default(true)->after('sort_order');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            //
        });
    }
};
