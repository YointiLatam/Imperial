<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\CatalogoDemoController;
use Illuminate\Support\Facades\Route;

// Catálogo de demostración hasta conectar los productos reales (B8 y B9).
Route::get('/', [CatalogoDemoController::class, 'inicio'])->name('inicio');
Route::get('/catalogo/{slug}', [CatalogoDemoController::class, 'producto'])->name('catalogo.producto');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Panel. Las rutas solo de administrador van además con ->middleware('administrador').
// Productos todavía es una vista con datos de demostración.
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.inicio')->name('inicio');
    Route::view('/perfil', 'admin.perfil')->name('perfil');
    Route::view('/marcas', 'admin.marcas')->name('marcas');
    Route::view('/productos', 'admin.productos')->name('productos');
    Route::view('/usuarios', 'admin.usuarios')->middleware('administrador')->name('usuarios');
});
