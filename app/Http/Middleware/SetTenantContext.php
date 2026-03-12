<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class SetTenantContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. Solo actuamos si el usuario está logueado
        if (auth()->check()) {
            $user = auth()->user();
            
            // 2. Si no hay un restaurante activo en la sesión, buscamos el "mejor postor"
            if (!Session::has('active_restaurant_id')) {
                
                // Prioridad 1: El último que usó (guardado en DB)
                // Prioridad 2: El primer restaurante que encontremos de su propiedad
                $restaurantId = $user->last_active_restaurant_id ?? 
                                $user->restaurants()->first()?->id;

                if ($restaurantId) {
                    $this->setSessionContext($restaurantId);
                }
            }

            // 3. Verificación de seguridad: 
            // Si intenta acceder a un restaurante que no es suyo, abortamos
            if (Session::has('active_restaurant_id')) {
                if (!$user->restaurants()->where('restaurants.id', Session::get('active_restaurant_id'))->exists()) {
                    Session::forget('active_restaurant_id');
                    return redirect()->route('home')->withErrors('No tienes acceso a este restaurante.');
                }
            }
        }

        return $next($request);
    }

    private function setSessionContext($id)
    {
        Session::put('active_restaurant_id', $id);
        
        // Actualizamos la DB para que en el siguiente login ya sepa a dónde ir
        auth()->user()->update(['last_active_restaurant_id' => $id]);
    }
}
