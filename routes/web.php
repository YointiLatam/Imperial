<?php

use App\Http\Controllers\Admin\InicioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\CatalogoController;
use App\Http\Controllers\Public\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'inicio'])->name('inicio');
Route::get('/catalogo/{slug}', [CatalogoController::class, 'producto'])->name('catalogo.producto');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Panel. Las rutas solo de administrador van además con ->middleware('administrador').
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', InicioController::class)->name('inicio');
    Route::view('/perfil', 'admin.perfil')->name('perfil');
    Route::view('/marcas', 'admin.marcas')->name('marcas');
    Route::view('/productos', 'admin.productos')->name('productos');
    Route::view('/usuarios', 'admin.usuarios')->middleware('administrador')->name('usuarios');
    Route::view('/carrusel', 'admin.carrusel')->middleware('administrador')->name('carrusel');
    Route::view('/configuracion', 'admin.configuracion')->middleware('administrador')->name('configuracion');
});
