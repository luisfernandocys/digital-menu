<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RestaurantController extends Controller
{
    /**
     * Muestra la lista de todos los restaurantes del usuario.
     */
    public function index()
    {
        $restaurants = auth()->user()->restaurants;
        return view('restaurants.index', compact('restaurants'));
    }

    /**
     * Muestra el formulario para crear un nuevo restaurante.
     */
    public function create()
    {
        $user = auth()->user();

        // Candado Free: máximo 1
        if (! $user->subscribed('premium') && $user->restaurants()->count() >= 1) {
            return redirect()->route('home')
                ->with('warning', __('Has alcanzado el límite de tu plan gratuito. ¡Mejora a Premium para agregar más restaurantes!'));
        }

        // Candado Premium: máximo 3
        if ($user->subscribed('premium') && $user->restaurants()->count() >= 3) {
            return redirect()->route('home')
                ->with('warning', __('Has alcanzado el límite de 3 restaurantes del plan Premium.'));
        }
        return view('restaurants.create');
    }

    /**
     * Guarda un nuevo restaurante y lo activa automáticamente.
     */
    public function store(Request $request)
    {

        $user = auth()->user();

        // Free: máximo 1
        if (! $user->subscribed('premium') && $user->restaurants()->count() >= 1) {
            return redirect()->route('home')
                ->with('warning', __('Has alcanzado el límite de 1 restaurante de tu plan gratuito. ¡Mejora tu plan para crear más!'));
        }

        // Premium: máximo 3
        if ($user->subscribed('premium') && $user->restaurants()->count() >= 3) {
            return redirect()->route('home')
                ->with('warning', __('Has alcanzado el límite de 3 restaurantes del plan Premium.'));
        }

        // 1. Validaciones robustas
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Generación de Slug Único (Tu lógica de colisiones)
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;

        while (Restaurant::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        // 3. Creación del objeto
        $restaurant = new Restaurant();
        $restaurant->user_id = auth()->id();
        $restaurant->name = $request->name;
        $restaurant->description = $request->description;
        $restaurant->slug = $slug;
        $restaurant->currency = 'MXN';
        $restaurant->is_active = true;

        // 4. Procesamiento de Logo (WebP y Optimización)
        if ($request->hasFile('logo')) {
            $image = $request->file('logo');
            $filename = time() . '.webp';
            $path = 'restaurants/logos/' . $filename;

            $img = Image::make($image->getRealPath())
                ->resize(400, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('webp', 80);

            Storage::disk('public')->put($path, $img);
            $restaurant->logo = $path;
        }

        $restaurant->save();

        // 5. Activación de contexto automática
        // Reutilizamos el método switch que ya actualiza Sesión y User DB
        return $this->switch($restaurant->id);
    }

    /**
     * La "magia" del Switcher: Cambia el restaurante en la sesión.
     */
    public function switch($id)
    {
        // Verificamos que el restaurante realmente pertenezca al usuario logueado
        // Esto es seguridad básica para evitar que alguien salte a un ID ajeno
        $restaurant = auth()->user()->restaurants()->findOrFail($id);

        // 1. Guardamos en sesión para que el Global Scope sepa qué filtrar
        Session::put('active_restaurant_id', $restaurant->id);

        // 2. Actualizamos la "memoria" en la tabla users
        auth()->user()->update([
            'last_active_restaurant_id' => $restaurant->id
        ]);

        return redirect()->route('home')->withStatus(__("Gestionando ahora: {$restaurant->name}"));
    }

    /**
     * Muestra el formulario de edición (opcional por ahora).
     */
    public function edit(Restaurant $restaurant)
    {
        abort_if($restaurant->user_id !== auth()->id(), 403);
        // Gracias a que usaremos Policies más tarde, esto estará blindado
        return view('restaurants.edit', compact('restaurant'));
    }

    /**
     * Actualiza los datos del restaurante.
     */
    public function update(Request $request, Restaurant $restaurant)
    {
        abort_if($restaurant->user_id !== auth()->id(), 403);
        // 1. Validación estricta
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 2. Actualizamos datos básicos (El slug NO se toca aquí)
        $restaurant->name = $request->name;
        $restaurant->description = $request->description;

        $restaurant->address     = $request->address;
        $restaurant->phone       = $request->phone;
        // 3. Redes sociales — limpiamos el @ si el usuario lo escribe
        $restaurant->instagram = $request->instagram ? ltrim($request->instagram, '@') : null;
        $restaurant->facebook  = $request->facebook  ? ltrim($request->facebook,  '@') : null;
        $restaurant->tiktok    = $request->tiktok    ? ltrim($request->tiktok,    '@') : null;
        if ($request->has('settings.template')) {
            $restaurant->settings = array_merge(
                $restaurant->settings ?? [],
                ['template' => $request->input('settings.template')]
            );
        }

        // 3. Gestión del Logo
        if ($request->hasFile('logo')) {
            // Borramos el logo anterior físicamente si existe para no llenar el disco
            if ($restaurant->logo && Storage::disk('public')->exists($restaurant->logo)) {
                Storage::disk('public')->delete($restaurant->logo);
            }

            // Procesamos el nuevo (optimizado a WebP)
            $image = $request->file('logo');
            $filename = time() . '.webp';
            $path = 'restaurants/logos/' . $filename;

            // Redimensionamos y optimizamos con Intervention Image
            $img = Image::make($image->getRealPath())
                ->resize(400, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('webp', 80);

            // Guardamos el archivo en el storage public
            Storage::disk('public')->put($path, $img);

            // Guardamos la ruta en la base de datos
            $restaurant->logo = $path;
        }


        $restaurant->save();

        // 4. Redirección con mensaje de éxito para Argon
        return redirect()->route('home')->withStatus(__('Restaurante actualizado exitosamente.'));
    }
}
