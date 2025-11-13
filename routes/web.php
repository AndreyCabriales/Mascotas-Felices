<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProviderController;
use App\Models\Product;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Ruta home (asegúrate que exista y tenga el nombre 'home')
Route::get('/', function () {
    $products = Product::all(); // obtiene todos los productos
    return view('home', compact('products')); // pasa productos a la vista
})->name('home');

Route::get('/carrito', function(){
    $products = Product::all();
    return view('carrito.index', compact('products'));
})->name('carrito.index');


Route::get('/carrito/agregar', function(){
    $products = Product::all();
    return view('carrito.agregar', compact('products'));
})->name('carrito.agregar');

Route::get('/carrito', function(){
    $product = Product::all();
    return view('carrito.show', compact('product'));
})->name('carrito.show');

Route::resource('products', ProductController::class);
Route::resource('users', AuthController::class);
Route::resource('providers', ProviderController::class);
Route::resource('orders', OrderController::class);
Route::resource('reports', ReportController::class);