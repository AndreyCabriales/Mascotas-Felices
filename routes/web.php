<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CarritoController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// 🔐 Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Reemplazar la ruta GET por POST para agregar al carrito:
Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');

// Checkout: crea la orden desde la sesión (requiere auth)
Route::post('/carrito/checkout', [CarritoController::class, 'checkout'])
    ->name('carrito.checkout')
    ->middleware('auth');

Route::get('/catalogo', [ProductController::class, 'catalog'])->name('products.catalog');

// 🏠 Página principal user
Route::get('/', function () {
    $products = Product::all();
    return view('home', compact('products'));
})->name('home');

// 🏠 Página principal admin
Route::get('/dashboard', function () {
    $products = Product::all();
    return view('dashboard', compact('products'));
})->name('dashboard');

// 🛒 Carrito
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');

Route::get('/carrito/agregando', function () {
    $products = Product::all();
    return view('carrito.agregar', compact('products'));
})->name('carrito.agregando');



Route::get('/carrito/{id}', function ($id) {
    $product = Product::findOrFail($id);
    return view('carrito.show', compact('product'));
})->name('carrito.show');

Route::get('/orders/{id}/track', [OrderController::class, 'track']);
// Rutas adicionales para pagos
Route::get('/orders/{order}/payment', [OrderController::class, 'payment'])
    ->name('orders.payment')
    ->middleware('auth');

Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])
    ->name('orders.pay')
    ->middleware('auth');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
// CRUD principales
Route::resource('products', ProductController::class);
Route::resource('users', AuthController::class);
Route::resource('providers', ProviderController::class);
Route::resource('orders', OrderController::class);
Route::resource('reports', ReportController::class);
});

