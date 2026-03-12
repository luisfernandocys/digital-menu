<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\User;

class AdminClientController extends Controller
{
    public function index()
    {
        $clients = User::with(['restaurants', 'subscriptions'])
            ->withCount([
                'restaurants as total_restaurants',
                'restaurants as total_items' => fn($q) => $q->join('items', 'items.restaurant_id', '=', 'restaurants.id'),
                'restaurants as total_categories' => fn($q) => $q->join('categories', 'categories.restaurant_id', '=', 'restaurants.id'),
            ])
            ->get()
            ->map(function ($user) {
                $user->is_subscribed        = $user->subscribed('premium');
                $user->subscription_status  = $user->subscription('premium')?->stripe_status;
                $user->premium_subscription = $user->subscriptions->where('type', 'premium')->first();
                return $user;
            });

        return view('admin.clients.index', compact('clients'));
    }
}
