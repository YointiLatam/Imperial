<?php

use App\Http\Controllers\Admin\InicioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\CatalogoController;
use App\Http\Controllers\Public\LibroReclamacionesController;
use App\Http\Controllers\Public\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'inicio'])->name('inicio');
Route::get('/catalogo/{slug}', [CatalogoController::class, 'producto'])->name('catalogo.producto');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::get('/libro-de-reclamaciones', [LibroReclamacionesController::class, 'create'])->name('reclamaciones.create');
// Límite por IP para frenar envíos automáticos.
Route::post('/libro-de-reclamaciones', [LibroReclamacionesController::class, 'store'])->middleware('throttle:5,10')->name('reclamaciones.store');
Route::get('/libro-de-reclamaciones/enviada', [LibroReclamacionesController::class, 'enviada'])->name('reclamaciones.enviada');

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
    Route::view('/reclamaciones', 'admin.reclamaciones')->middleware('administrador')->name('reclamaciones');
    Route::view('/configuracion', 'admin.configuracion')->middleware('administrador')->name('configuracion');
});
