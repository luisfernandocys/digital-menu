<?php
/*

=========================================================
* Argon Dashboard PRO - v1.0.0
=========================================================

* Product Page: https://www.creative-tim.com/product/argon-dashboard-pro-laravel
* Copyright 2018 Creative Tim (https://www.creative-tim.com) & UPDIVISION (https://www.updivision.com)

* Coded by www.creative-tim.com & www.updivision.com

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.

*/

namespace App;

use App\Item;
use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToRestaurant;
use App\Traits\LogsActivity;

class Category extends Model
{
    use LogsActivity;
    use BelongsToRestaurant;
    protected $fillable = [
        'restaurant_id',
        'name',
        'description',
        'start_time',
        'end_time',
        'sort_order',
        'is_active'
    ];

    /**
     * Relación: Una categoría pertenece a un restaurante
     */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Relación existente: Una categoría tiene muchos productos (Items)
     */
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
