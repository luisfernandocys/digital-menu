<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * Inicia el proceso de suscripción redirigiendo a Stripe Checkout.
     */
    public function checkout(Request $request)
    {
        // 'premium' es el apodo que le damos a la suscripción en nuestra DB
        // Usamos el ID que guardamos en el .env
        return $request->user()
            ->newSubscription('premium', env('STRIPE_PREMIUM_PRICE_ID'))
            ->checkout([
                'success_url' => route('checkout.success'),
                'cancel_url' => route('home') . '?checkout=cancelled',
            ]);
    }
}
