<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Define el nivel de cuenta: 'free' o 'pro'
            $table->string('plan_type')->default('free')->after('role_id');
            
            // Estado de la cuenta (por si necesitas banear o suspender por falta de pago)
            $table->boolean('is_active')->default(true)->after('plan_type');
            
            // Para controlar cuándo se registró o cuándo termina un periodo
            $table->timestamp('subscription_ends_at')->nullable()->after('is_active');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['plan_type', 'is_active', 'subscription_ends_at']);
        });
    }
};
