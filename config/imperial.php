<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Superadministrador inicial
    |--------------------------------------------------------------------------
    |
    | Lo crea SuperadminSeeder. Las credenciales vienen del .env para no
    | guardar contraseñas en el repositorio. Los demás datos (DNI, teléfono)
    | se completan luego desde "Mi perfil".
    |
    */

    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Caché de la configuración del sitio
    |--------------------------------------------------------------------------
    |
    | Store donde se guarda la tabla settings. No debe ser "database": se
    | seguiría consultando la BD en cada petición.
    |
    */

    'settings_cache_store' => env('SETTINGS_CACHE_STORE', 'file'),

];
