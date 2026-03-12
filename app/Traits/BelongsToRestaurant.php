<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToRestaurant
{
    /**
     * El "boot" del trait se ejecuta automáticamente al iniciar el modelo.
     * Laravel reconoce el patrón boot[NombreDelTrait].
     */
    public static function bootBelongsToRestaurant()
    {
        // 1. FILTRO GLOBAL (Lectura):
        // Cada vez que hagas un Item::all() o Category::get(),
        // Laravel le pegará el WHERE restaurant_id automáticamente.
        static::addGlobalScope('restaurant_filter', function (Builder $builder) {
            if (session()->has('active_restaurant_id')) {
                $builder->where('restaurant_id', session('active_restaurant_id'));
            }
        });

        // 2. ASIGNACIÓN AUTOMÁTICA (Escritura):
        // Antes de guardar un nuevo registro, el sistema le pone el ID 
        // del restaurante activo sin que lo pases en el $request.
        static::creating(function ($model) {
            if (session()->has('active_restaurant_id')) {
                $model->restaurant_id = session('active_restaurant_id');
            }
        });
    }
}