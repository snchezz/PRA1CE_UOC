<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categorias/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/productos/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito/agregar/{product:slug}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/carrito/{product:id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrito/{product:id}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/carrito', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/seleccionar', [CheckoutController::class, 'selectProcess'])->name('checkout.select');
Route::get('/checkout/registrado', [CheckoutController::class, 'registeredForm'])->name('checkout.registered');
Route::post('/checkout/registrado', [CheckoutController::class, 'registeredStore'])->name('checkout.registered.store');
Route::get('/checkout/invitado', [CheckoutController::class, 'guestForm'])->name('checkout.guest');
Route::post('/checkout/invitado', [CheckoutController::class, 'guestStore'])->name('checkout.guest.store');
Route::get('/checkout/resumen', [CheckoutController::class, 'summary'])->name('checkout.summary');
Route::post('/checkout/confirmar', [CheckoutController::class, 'confirm'])->name('checkout.confirm');
Route::get('/checkout/completado/{order}', [CheckoutController::class, 'completed'])->name('checkout.completed');

Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.store');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/pedidos', [AdminController::class, 'orders'])->name('admin.orders.index');
    Route::get('/admin/pedidos/{order}', [AdminController::class, 'order'])->name('admin.orders.show');
});
