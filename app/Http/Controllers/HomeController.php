<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Category;
use App\Item;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Obtenemos el restaurante activo de la sesión
        $restaurant = \App\Models\Restaurant::find(session('active_restaurant_id'));

        // Si no hay sesión (fallback), usamos el primero
        if (!$restaurant) {
            $restaurant = auth()->user()->restaurants->first();
            session(['active_restaurant_id' => $restaurant->id]);
        }

        // Al usar el modelo directamente, el Trait 'BelongsToRestaurant' 
        // filtra automáticamente por el ID de la sesión.
        $categoriesCount = Category::count();
        $itemsCount = Item::count();

        return view('pages.dashboard', compact('restaurant', 'categoriesCount', 'itemsCount'));
    }
}
