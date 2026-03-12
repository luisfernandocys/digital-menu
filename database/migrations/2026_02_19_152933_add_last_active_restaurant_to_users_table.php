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
        Schema::table('users', function (Blueprint $table) {
        // Usamos unsignedBigInteger para que coincida con el ID de la tabla restaurants
        $table->unsignedBigInteger('last_active_restaurant_id')->nullable()->after('password');
        
        // Opcional: llave foránea para mantener la integridad
        $table->foreign('last_active_restaurant_id')
              ->references('id')->on('restaurants')
              ->onDelete('set null');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
