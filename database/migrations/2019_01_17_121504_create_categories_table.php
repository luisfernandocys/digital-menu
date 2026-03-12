<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->unique();
            $table->string('color')->nullable()->default(null);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
        // Primero hay que soltar la llave foránea, luego la columna
        $table->dropForeign(['restaurant_id']); 
        $table->dropColumn('restaurant_id');
        $table->dropColumn(['start_time', 'end_time', 'sort_order', 'is_active']);
    });
    }
}
