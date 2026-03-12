<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str; // Necesario para generar password aleatorio
use Exception;
use App\Mail\WelcomeMail;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // 1. Buscamos por google_id o por email para evitar duplicados
            $user = User::where('google_id', $googleUser->id)
                ->orWhere('email', $googleUser->email)
                ->first();

            if ($user) {
                // Si el usuario existe pero no tenía vinculado el google_id (registro manual previo)
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->id,
                        'avatar'    => $googleUser->avatar,
                    ]);
                }
                // Si el usuario ya tiene un restaurante preferido, lo activamos en la sesión
                if ($user->last_active_restaurant_id) {
                    session(['active_restaurant_id' => $user->last_active_restaurant_id]);
                }
                Auth::login($user);
                return redirect('/home')->with('status', '¡Bienvenido de nuevo, ' . $user->name . '!');
            } else {
                // 2. Creación de Asesor Nuevo con valores base de tu SaaS
                $user = User::create([
                    'name'           => $googleUser->name,
                    'email'          => $googleUser->email,
                    'google_id'      => $googleUser->id,
                    'avatar'         => $googleUser->avatar,
                    'role_id'        => 2,       // Forzamos Rol Asesor
                    'plan_type'      => 'free',    // Iniciamos siempre en Free
                    'payment_status' => 'none',    // Estado inicial de pago
                    'is_active'      => true,
                    'password'       => Hash::make(Str::random(24)), // Password seguro por si lo requiere la DB
                ]);
                try {
                    \Mail::to($user->email)->bcc('flylancerweb@gmail.com')->send(new \App\Mail\WelcomeMail($user));
                    \Log::channel('sistema')->info('Email enviado OK');
                } catch (\Exception $e) {
                    \Log::channel('sistema')->error('Error al enviar email de bienvenida Google: ' . $e->getMessage());
                }
                Auth::login($user);

                // Ahora $user NUNCA será nulo aquí, sea que vino de la DB o del Create
                if ($user->wasRecentlyCreated) {
                    return redirect()->route('onboarding.create')->with('status', '¡Bienvenido! Crea tu primer restaurante.');
                }
            }



            // Redirección confirmada a home
            return redirect('/home')->with('status', '¡Bienvenido, ' . $user->name . '!');;
        } catch (Exception $e) {
            // Loguear el error puede ayudarte a debugear en Neon después
            // dd([
            //     'mensaje' => $e->getMessage(),
            //     'linea' => $e->getLine(),
            //     'archivo' => $e->getFile(),
            //     'usuario_variable' => $user ?? 'es nulo'
            // ]);
            return redirect('login')->with('error', 'Error al autenticar con Google: ' . $e->getMessage());
        }
    }
}
