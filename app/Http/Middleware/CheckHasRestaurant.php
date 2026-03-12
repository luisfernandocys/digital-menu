<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckHasRestaurant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next)
    {
        // 1. Verificamos si está logueado
        // 2. Verificamos si NO tiene restaurantes
        // 3. Evitamos un bucle infinito permitiendo el acceso a las rutas de 'onboarding'
        if (Auth::check() && Auth::user()->restaurants()->exists() === false && !$request->is('onboarding*')) {
            return redirect()->route('onboarding.create');
        }

        return $next($request);
    }
}
