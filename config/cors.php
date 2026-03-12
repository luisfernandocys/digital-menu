<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS)
    |--------------------------------------------------------------------------
    |
    | Solo el frontend React en menu.tudominio.com puede consumir la API.
    | Cambia 'allowed_origins' por tu dominio real en producción.
    |
    | En desarrollo local, agrega también: 'http://localhost:5173'
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['GET'],   // Solo GET — el menú es de solo lectura

    'allowed_origins' => [
        // --- PRODUCCIÓN ---
        'https://menu.tudominio.com',   // <-- Cambia esto por tu dominio real

        // --- DESARROLLO LOCAL ---
        'http://localhost:5173',       // Vite dev server
        'http://localhost:3000',        // Create React App (si usas CRA)
        'http://localhost:8000',        // Create React App (si usas CRA)'
        'http://127.0.0.1:8000',
        'http://192.168.0.54:5173',
        'https://menus-digitales-front.vercel.app',
        'https://digitalmenu.mx',
        'https://www.digitalmenu.mx',
        'http://127.0.0.1:5173',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Content-Type', 'Accept'],

    'exposed_headers' => [],

    'max_age' => 3600,  // El browser recuerda el preflight 1 hora

    'supports_credentials' => false,  // No necesitamos cookies — es API pública
    'X-Frame-Options' => 'ALLOWALL',

];
