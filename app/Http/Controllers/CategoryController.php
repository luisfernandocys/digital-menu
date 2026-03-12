<?php

namespace App\Http\Controllers;

use App\User;
use App\Category;
use Illuminate\Http\Request;
use App\Http\Requests\CategoryRequest;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Category::class);
    }

    /**
     * Muestra las categorías del restaurante (Multi-tenant).
     */
    public function index()
    {
        // NO necesitas buscar el restaurant_id manualmente. 
        // El Global Scope de 'BelongsToRestaurant' ya inyecta el WHERE restaurant_id = session(...)

        $categories = Category::withCount('items')
            ->orderBy('name', 'asc')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        $user = auth()->user();

        // $restaurant = $user->restaurants->first();
        $restaurantId = session('active_restaurant_id');


        // Candado del Plan Free: Máximo3 categorías
        if (! $user->subscribed('premium') && Category::where('restaurant_id', $restaurantId)->count() >= 3) {
            return redirect()->route('category.index')
                ->with('warning', __('Límite de 5 categorías alcanzado. ¡Mejora a Premium para crear más!'));
        }
        // CORRECCIÓN: Carpeta 'categories'
        return view('categories.create');
    }

    public function store(CategoryRequest $request)
    {
        $user = auth()->user();
        // $restaurant = $user->restaurants->first();
        $restaurantId = session('active_restaurant_id');

        // Candado del Plan Free: Máximo 3 categorías
        if (! $user->subscribed('premium') && Category::where('restaurant_id', $restaurantId)->count() >= 3) {
            return redirect()->route('category.index')
                ->withStatus(__('Has alcanzado el límite de 5 categorías de tu plan gratuito. ¡Mejora a Premium para crear más!'));
        }
        // El Trait 'BelongsToRestaurant' se encargará de poner el restaurant_id solo
        Category::create($request->all());

        return redirect()->route('category.index')->withStatus(__('Categoría creada.'));
    }

    public function edit(Category $category)
    {
        // CORRECCIÓN: Carpeta 'categories'
        return view('categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->all());

        return redirect()->route('category.index')
            ->withStatus(__('Categoría actualizada exitosamente.'));
    }

    public function destroy(Category $category)
    {
        if ($category->items()->exists()) {
            return redirect()->route('category.index')
                ->withErrors(__('No puedes borrar esta categoría porque tiene platillos asociados.'));
        }

        $category->delete();

        return redirect()->route('category.index')
            ->withStatus(__('Categoría eliminada.'));
    }

    public function toggleActive(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);

        return response()->json(['is_active' => $category->is_active]);
    }
}
