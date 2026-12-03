<?php

use App\Http\Controllers\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $catalog = json_decode(file_get_contents(resource_path('data/catalog.json')), true, 512, JSON_THROW_ON_ERROR);

    return view('landing', ['catalog' => $catalog]);
});

Route::middleware('guest')->group(function (): void {
    Route::get('/ingresar', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/ingresar', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});
Route::post('/salir', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

// Administrative modules currently render their preview interfaces.
Route::view('/admin', 'admin')->middleware('auth')->name('admin.preview');

Route::view('/admin/mi-perfil', 'profile')->middleware('auth')->name('admin.profile.preview');

Route::view('/admin/usuarios', 'users')->middleware('auth')->name('admin.users.preview');

Route::view('/admin/productos', 'products')->middleware('auth')->name('admin.products.preview');

Route::get('/producto', function () {
    $catalog = json_decode(file_get_contents(resource_path('data/catalog.json')), true, 512, JSON_THROW_ON_ERROR);

    return view('public.producto', ['catalogProducts' => array_merge($catalog['products'], $catalog['newProducts'])]);
})->name('product.detail.preview');
