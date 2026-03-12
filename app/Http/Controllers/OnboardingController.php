<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class OnboardingController extends Controller
{
    /**
     * Muestra el formulario de creación del primer restaurante.
     */
    public function create()
    {
        return view('onboarding.create');
    }

    /**
     * Almacena el restaurante y procesa el logo de forma ligera.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB antes de procesar
        ]);

        // Generamos el slug base
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;

        // Verificamos si ya existe en la base de datos
        while (Restaurant::where('slug', $slug)->exists()) {
            // Si existe, le añadimos un número al final: "la-parrilla-1", "la-parrilla-2"...
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $restaurant = new Restaurant();
        $restaurant->user_id = auth()->id();
        $restaurant->name = $request->name;
        $restaurant->slug = $slug;
        $restaurant->currency = 'MXN'; // Moneda por defecto definida en la fase de BD
        $restaurant->is_active = true;

        // Procesamiento de imagen ligera
        if ($request->hasFile('logo')) {
            $image = $request->file('logo');
            $filename = time() . '.webp'; // Convertimos a WebP para mayor ligereza
            $path = 'restaurants/logos/' . $filename;

            // Redimensionar y optimizar
            $img = Image::make($image->getRealPath())
                ->resize(400, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('webp', 80); // Calidad al 80%

            Storage::disk('public')->put($path, $img);
            $restaurant->logo = $path;
        }

        $restaurant->save();
        // 1. "Encendemos" el contexto para el Middleware y Global Scopes
        session(['active_restaurant_id' => $restaurant->id]);

        // 2. Guardamos en el perfil del usuario cuál es su restaurante activo
        auth()->user()->update([
            'last_active_restaurant_id' => $restaurant->id
        ]);

        return redirect()->route('home')->withStatus('¡Restaurante configurado con éxito!');
    }
}
