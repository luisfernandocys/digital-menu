<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var \App\Models\User $user */
       $user = Auth::user();

        // 1. Si no está logueado, al login (esto suele manejarlo 'auth', pero por seguridad)
        if (!$user) {
            return redirect()->route('login');
        }

        // 2. Si es SUPER ADMIN (Role 1), tiene pase VIP a todo
        if ($user->role_id == 1) {
            return $next($request);
        }

        // 3. Si es ASESOR (Role 2) y NO es Pro...
        if (!$user->isPro()) {
            // Aquí puedes decidir: ¿Lo mandas a pagar o solo le das un aviso?
            // Por ahora, vamos a mandarlo a una ruta de "precios" que crearemos luego
            return redirect()->route('pricing')->with('upgrade', 'Esta función es exclusiva para usuarios Pro.');
        }

        return $next($request);
    }
}
