<?php

namespace App\Http\Controllers;

use App\Category;
use App\Item;
use Illuminate\Http\Request;

class SortController extends Controller
{
    /**
     * Muestra la pantalla de ordenamiento drag & drop.
     */
    public function index()
    {
        // $restaurantId = auth()->user()->restaurants->first()->id;
        $restaurantId = session('active_restaurant_id');

        // Categorías con sus items, ya ordenados por sort_order
        $categories = Category::where('restaurant_id', $restaurantId)
            ->with(['items' => function ($q) {
                $q->orderBy('sort_order')->orderBy('id');
            }])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('sort.index', compact('categories'));
    }

    /**
     * Guarda el nuevo orden de categorías.
     * Recibe: { "ids": [3, 1, 4, 2] }
     */
    public function categories(Request $request)
    {
        $request->validate(['ids' => 'required|array']);

        // $restaurantId = auth()->user()->restaurants->first()->id;
        $restaurantId = session('active_restaurant_id');

        foreach ($request->ids as $position => $id) {
            Category::where('id', $id)
                ->where('restaurant_id', $restaurantId) // seguridad: solo las del dueño
                ->update(['sort_order' => $position + 1]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Guarda el nuevo orden de items dentro de una categoría.
     * Recibe: { "ids": [5, 2, 8], "category_id": 3 }
     */
    public function items(Request $request)
    {
        $request->validate([
            'ids'         => 'required|array',
            'category_id' => 'required|integer',
        ]);

        // $restaurantId = auth()->user()->restaurants->first()->id;
        $restaurantId = session('active_restaurant_id');

        // Verificar que la categoría le pertenece al usuario
        $category = Category::where('id', $request->category_id)
            ->where('restaurant_id', $restaurantId)
            ->firstOrFail();

        foreach ($request->ids as $position => $id) {
            Item::where('id', $id)
                ->where('category_id', $category->id)   // seguridad: solo items de esta categoría
                ->where('restaurant_id', $restaurantId)  // seguridad: solo del restaurante activo
                ->update(['sort_order' => $position + 1]);
        }

        return response()->json(['success' => true]);
    }
}
