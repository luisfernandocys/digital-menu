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
       Schema::create('restaurants', function (Blueprint $table) {
        $table->id();
        // Relación con el dueño (User)
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        // Datos del negocio
        $table->string('name');
        $table->string('slug')->unique(); // IMPORTANTE: Para la URL del QR (ej: restaurante-fer)
        $table->text('description')->nullable();
        $table->string('address')->nullable();
        $table->string('phone')->nullable();
        
        // Branding
        $table->string('logo')->nullable();
        $table->string('banner')->nullable();
        
        // Configuración SaaS
        $table->json('settings')->nullable(); // Guardaremos: { 'theme': 'dark', 'color': '#FF5733' }
        $table->boolean('is_active')->default(true);

        //moneda
        $table->string('currency', 3)->default('MXN')->after('slug'); // ISO code como MXN, USD, EUR
        
        $table->timestamps();
        $table->softDeletes(); // Buena práctica que ya traen tus otros modelos
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
