<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\JsonResponse;

class PublicMenuController extends Controller
{
    /**
     * Devuelve el menú público de un restaurante por su slug.
     * Ruta: GET /api/menu/{slug}
     * Pública — sin autenticación. Protegida por throttle + CORS.
     */
    public function show(string $slug): JsonResponse
    {
        // 1. Buscar restaurante activo por slug
        $restaurant = Restaurant::where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (! $restaurant) {
            return response()->json([
                'success' => false,
                'message' => 'Menú no disponible o restaurante no encontrado.',
            ], 404);
        }

        // 2. Cargar categorías activas con sus items (incluyendo los no disponibles)
        //    Las categorías se ordenan por sort_order, los items por nombre
        $categories = $restaurant->categories()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->with([
                'items' => function ($query) {
                    // $query->orderByRaw('is_featured DESC') // Destacados primero
                    $query->orderBy('sort_order');
                },
                'items.tags:id,name,color', // Solo los campos necesarios de tags
            ])
            ->get();

        // 3. Transformar la respuesta — exponemos solo lo necesario
        $data = [
            'success'    => true,
            'restaurant' => [
                'name'        => $restaurant->name,
                'slug'        => $restaurant->slug,
                'description' => $restaurant->description,
                'address'     => $restaurant->address,
                'phone'       => $restaurant->phone,
                'currency'    => $restaurant->currency,
                'facebook'    => $restaurant->facebook,
                'instagram'    => $restaurant->instagram,
                'tiktok'    => $restaurant->tiktok,
                'logo'        => $restaurant->logo
                    ? asset('storage/' . $restaurant->logo)
                    : null,
                'banner'      => $restaurant->banner
                    ? asset('storage/' . $restaurant->banner)
                    : null,
                // Settings para que React pueda aplicar tema/colores
                // Ej: { "theme": "dark", "primary_color": "#FF5733" }
                'settings'    => $restaurant->settings ?? (object)[],
            ],
            'categories' => $categories->map(function ($category) {
                return [
                    'id'          => $category->id,
                    'name'        => $category->name,
                    'description' => $category->description,
                    // Horarios de disponibilidad de la categoría
                    'start_time'  => $category->start_time,
                    'end_time'    => $category->end_time,
                    'items'       => $category->items->map(function ($item) {
                        return [
                            'id'           => $item->id,
                            'name'         => $item->name,
                            'description'  => $item->description,
                            'price'        => (float) $item->price,
                            'picture'      => $item->picture
                                ? asset('storage/' . $item->picture)
                                : null,
                            // React puede mostrar el item en gris/tachado si es false
                            'is_available' => (bool) $item->is_available,
                            'is_featured'  => (bool) $item->is_featured,
                            'tags'         => $item->tags->map(fn($tag) => [
                                'name'  => $tag->name,
                                'color' => $tag->color,
                            ]),
                        ];
                    }),
                ];
            }),
        ];

        // 4. Cache-Control: el browser puede cachear 2 min, CDN hasta 5 min
        //    Reduce carga en el servidor para menús muy visitados
        $restaurant->increment('qr_scans');
        // \Log::channel('sistema')->info('QR scan producción: ' . $restaurant->slug . ' - Total: ' . $restaurant->qr_scans);
        // dd($restaurant->qr_scans);
        return response()
            ->json($data)
            // ->header('Cache-Control', 'public, max-age=120, s-maxage=300');
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }
}
