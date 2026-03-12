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

use App\Tag;
use App\Category;
use Illuminate\Database\Eloquent\Model;
use App\Models\Restaurant;
use App\Traits\LogsActivity;
use App\Traits\BelongsToRestaurant;

class Item extends Model
{

    use LogsActivity;
    use BelongsToRestaurant;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'restaurant_id', // <--- Nuevo
        'category_id',
        'name',
        'description',
        'picture',
        'price',         // <--- Nuevo
        'is_available',  // <--- Nuevo
        'is_featured',   // <--- Nuevo
        'status',
        'date',
        'show_on_homepage',
        'options',
        'sort_order'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'options' => 'array',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the tags of the item
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Get the path to the picture
     *
     * @return string
     */
    public function path()
    {
        return "/storage/{$this->picture}";
    }
}
