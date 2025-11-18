<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\UserController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/test-auth', function () {
    return Auth::check() 
        ? 'Usuario autenticado. role_id = ' . Auth::user()->role_id
        : 'NO AUTENTICADO';
});

// 🔐 Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 🏠 Página principal user
Route::get('/', function () {
    $products = Product::all();
    return view('home', compact('products'));
})->name('home');


// 🛒 Carrito
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::get('/carrito/agregando', function () {
    $products = Product::all();
    return view('carrito.agregar', compact('products'));
})->name('carrito.agregando');

Route::get('/catalogo', [ProductController::class, 'catalog'])->name('products.catalog');

Route::get('/carrito/{id}', function ($id) {
    $product = Product::findOrFail($id);
    return view('carrito.show', compact('product'));
})->name('carrito.show');

Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::post('/carrito/checkout', [CarritoController::class, 'checkout'])
    ->name('carrito.checkout')
    ->middleware('auth');

// 🌐 Rutas de órdenes (no admin)
Route::middleware(['auth'])->group(function () {
    Route::get('/orders/{order}/payment', [OrderController::class, 'payment'])->name('orders.payment');
    Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
    Route::get('/orders/{id}/track', [OrderController::class, 'track'])->name('orders.track');
});

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $products = Product::all();
        return view('dashboard', compact('products'));
    })->name('dashboard');

    Route::resource('products', ProductController::class);
    Route::resource('providers', ProviderController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('reports', ReportController::class);
});

// 👤 Perfil usuario
Route::middleware(['auth'])->group(function () {
    Route::get('/perfil', [UserController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [UserController::class, 'update'])->name('profile.update');
});

Route::get('/debug-isadmin', function () {
    return response()->json([
        'class_exists' => class_exists(\App\Http\Middleware\IsAdmin::class),
        'kernel_has_key' => array_key_exists('is_admin', (new \ReflectionClass(\App\Http\Kernel::class))->getDefaultProperties()['routeMiddleware'] ?? []),
    ]);
});