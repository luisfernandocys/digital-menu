<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\HomeController; // Asegúrate de importarlo
use App\Http\Controllers\MenuController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Admin\AdminClientController;
use Symfony\Component\HttpFoundation\Request;



Route::get('/', function () {
    return redirect('login');
});

Auth::routes(['register' => true]);

// --- AUTENTICACIÓN GOOGLE ---
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
Route::post('stripe/webhook', '\Laravel\Cashier\Http\Controllers\WebhookController@handleWebhook');
// --- GRUPO 1: SOLO AUTH (Acceso al sistema y creación de negocios) ---
Route::middleware(['auth'])->group(function () {
    Route::get('home', 'HomeController@index')->name('home')->middleware('has.restaurant');

    // Onboarding (Primer restaurante)
    Route::get('onboarding/create', [OnboardingController::class, 'create'])->name('onboarding.create');
    Route::post('onboarding/store', [OnboardingController::class, 'store'])->name('onboarding.store');

    // Gestión de Restaurantes (CREAR y CAMBIAR deben estar fuera de 'has.restaurant')
    // Esto permite que el botón "Agregar Nuevo" de tu sidebar funcione siempre.
    Route::resource('restaurant', RestaurantController::class)->only(['create', 'store', 'index']);
    Route::get('restaurant/switch/{id}', [RestaurantController::class, 'switch'])->name('restaurant.switch');

    // Perfil (Generalmente no depende de tener un restaurante activo)
    Route::get('profile', ['as' => 'profile.edit', 'uses' => 'ProfileController@edit']);
    Route::put('profile', ['as' => 'profile.update', 'uses' => 'ProfileController@update']);
    Route::put('profile/password', ['as' => 'profile.password', 'uses' => 'ProfileController@password']);

    // --- STRIPE CASHIER ---
    Route::get('subscribe', [SubscriptionController::class, 'checkout'])->name('checkout.premium');

    Route::get('/billing-portal', function (Request $request) {
        // Genera la URL mágica de Stripe y redirige al usuario
        return $request->user()->redirectToBillingPortal(route('home'));
    })->middleware(['auth'])->name('billing.portal');


    Route::get('/checkout-success', function () {
        return view('auth.checkout-success'); // O la carpeta donde guardes tus vistas
    })->middleware(['auth'])->name('checkout.success');



    Route::get('/qr/{slug}', [MenuController::class, 'generateQr']);
});

// --- ADMIN ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('clients', [AdminClientController::class, 'index'])->name('clients.index');
});

// --- GRUPO 2: AUTH + HAS.RESTAURANT (Gestión del Menú y SaaS) ---
Route::middleware(['auth', 'has.restaurant'])->group(function () {



    // Gestión del Menú (Categorías, Items, Tags)
    // El Global Scope blindará que solo vean lo del restaurante activo en sesión.
    Route::resource('category', 'CategoryController', ['except' => ['show']]);
    Route::patch('category/{category}/toggle', 'CategoryController@toggleActive')->name('category.toggle');
    Route::resource('tag', 'TagController', ['except' => ['show']]);
    Route::resource('item', 'ItemController', ['except' => ['show']]);

    // Configuración del Restaurante Actual (Editar/Actualizar el negocio ya seleccionado)
    Route::resource('restaurant', RestaurantController::class)->only(['edit', 'update', 'destroy']);

    // Administración Pro
    Route::resource('role', 'RoleController', ['except' => ['show']]);
    Route::resource('user', 'UserController', ['except' => ['show']]);
    Route::resource('levels', 'LevelController');

    // --- ORDENAMIENTO DRAG & DROP ---
    Route::get('sort',             'SortController@index')->name('sort.index');
    Route::post('sort/categories', 'SortController@categories')->name('sort.categories');
    Route::post('sort/items',      'SortController@items')->name('sort.items');

    Route::get('/pricing', function () {
        return "Precios para " . auth()->user()->restaurants->where('id', session('active_restaurant_id'))->first()->name;
    })->name('pricing');
});
