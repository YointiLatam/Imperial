<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Administrador inicial
    |--------------------------------------------------------------------------
    |
    | Lo crea AdministradorSeeder. Las credenciales vienen del .env para no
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

    /*
    |--------------------------------------------------------------------------
    | Imágenes subidas
    |--------------------------------------------------------------------------
    |
    | Las fotos de productos y los logos se reducen a este lado máximo (en
    | píxeles) y se guardan como WebP. Ver App\Support\OptimizadorImagenes.
    |
    */

    'imagenes' => [
        'producto' => 1200,
        'logo' => 600,
        // Fotos del carrusel del inicio: ocupan toda la pantalla.
        'carrusel' => 1920,
        'calidad' => 80,
    ],

    /*
    |--------------------------------------------------------------------------
    | Repuestos por sistema (inicio)
    |--------------------------------------------------------------------------
    |
    | Paneles de la sección "Repuestos por sistema". Cada uno agrupa uno o más
    | sistemas de la BD ("sistemas", por nombre exacto) y lista las marcas que
    | trabajamos con lo que suministra cada una (null = solo el nombre).
    |
    | "imagen" es opcional (ruta en public/, ideal 700×700). Sin ella se usa la
    | foto de un producto de esos sistemas y, si no hay, una imagen genérica.
    | "enfoque" (opcional) es el object-position de la foto: qué parte se ve con
    | la tarjeta cerrada, que es angosta (p. ej. '30% center' para la pieza de la
    | izquierda). Por defecto, el centro.
    | El botón "Ver repuestos" aparece solo si el sistema tiene productos.
    |
    */

    'sistemas_destacados' => [
        [
            'titulo' => 'Frenos',
            'sistemas' => ['Frenos'],
            'imagen' => '/images/sistemas/frenos.webp',
            'enfoque' => 'center',
            'marcas' => [
                'WABCO' => 'Compresoras, secadores de aire, válvulas de pedal de freno, válvulas relé y válvulas de 4 vías',
                'Knorr Bremse' => 'Compresoras y moduladores de aire',
                'Yumak' => 'Compresoras de aire',
                'Quinelato' => 'Kit de reparo de moduladores, compresoras y válvulas',
            ],
        ],
        [
            'titulo' => 'Suspensión y dirección',
            'sistemas' => ['Suspensión', 'Dirección'],
            'imagen' => '/images/sistemas/suspension.webp',
            'enfoque' => 'center',
            'marcas' => [
                'SABO' => 'Bolsas de aire',
                'SEM' => 'Amortiguadores de cabina y de suspensión',
                'R&G Automotives' => 'Soporte de muelle, soporte de motor delantero y posterior, barra larga y barra en V',
            ],
        ],
        [
            'titulo' => 'Refrigeración',
            'sistemas' => ['Refrigeración'],
            'imagen' => '/images/sistemas/refrigeracion.webp',
            'enfoque' => 'center',
            'marcas' => [
                'BEHR' => 'Radiadores e intercooler',
                'Modine' => 'Enfriadores de caja y de motor',
            ],
        ],
        [
            'titulo' => 'Transmisión',
            'sistemas' => ['Transmisión'],
            'imagen' => '/images/sistemas/transmision.webp',
            'enfoque' => '42% center',
            'marcas' => [
                'Euroricambi' => 'Engranajes, sincronizadores y piñones',
            ],
        ],
        [
            'titulo' => 'Embrague',
            'sistemas' => ['Embrague'],
            'imagen' => '/images/sistemas/embrague.webp',
            'enfoque' => '68% center',
            'marcas' => [
                'Kongsberg' => 'Servo de embrague y reparos de servo de embrague',
                'Valeo' => 'Servo de embrague y kit de embrague',
            ],
        ],
        [
            'titulo' => 'Filtración',
            'sistemas' => ['Filtración'],
            'imagen' => '/images/sistemas/filtracion.webp',
            'enfoque' => '30% center',
            'marcas' => [
                'Donaldson' => 'Filtros de aire y combustible, separadores de líquidos, filtros de caja y corona, y filtros de urea',
            ],
        ],
        [
            'titulo' => 'Cubos y ruedas',
            'sistemas' => ['Ruedas'],
            'imagen' => '/images/sistemas/ruedas.webp',
            'enfoque' => '38% center',
            'marcas' => [
                'FAG' => 'Rodamientos de rueda',
                'KACO' => 'Retenes de rueda',
            ],
        ],
    ],

];
