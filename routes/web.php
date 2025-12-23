<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\SoporteController;
use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductoAdminController;
use App\Http\Controllers\Admin\VentaAdminController;
use App\Http\Controllers\ClienteController;

// Página de Inicio
Route::get('/', [HomeController::class, 'index'])->name('home');

// Catálogo y Producto
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo');
Route::get('/producto/{id}', [CatalogoController::class, 'show'])->name('producto.show');

// Carrito de Compras (Operaciones)
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Checkout (Proceso de Pago)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/confirmacion/{orden}', [CheckoutController::class, 'success'])->name('checkout.success');

// Soporte
Route::get('/soporte', function () {
    return view('soporte'); // Si es estática, podemos retornar la vista directamente
})->name('soporte');

// RUTAS DE AUTENTICACIÓN
Route::middleware('guest')->group(function () {
    Route::get('/registro', [AutenticacionController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AutenticacionController::class, 'procesarRegistro'])
    ->middleware('throttle:5,1');;

    Route::get('/login', [AutenticacionController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AutenticacionController::class, 'procesarLogin'])
    ->middleware('throttle:5,1');
});

Route::post('/salir', [AutenticacionController::class, 'cerrarSesion'])
    ->middleware('auth')
    ->name('logout');

// GRUPO ADMIN (Protegido)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Productos (CRUD completo)
    Route::resource('productos', ProductoAdminController::class);

    // Ventas (Solo Index, Show y Update)
    Route::resource('ventas', VentaAdminController::class)->only(['index', 'show', 'update']);
});

// GRUPO CLIENTE (Autenticado)
Route::middleware(['auth'])->prefix('mi-cuenta')->name('cliente.')->group(function () {
    Route::get('/', [ClienteController::class, 'dashboard'])->name('dashboard');
    Route::get('/pedidos', [ClienteController::class, 'pedidos'])->name('pedidos');
    Route::get('/wishlist', [ClienteController::class, 'wishlist'])->name('wishlist');
    Route::post('/wishlist/toggle', [ClienteController::class, 'toggleWishlist'])->name('wishlist.toggle');
});
