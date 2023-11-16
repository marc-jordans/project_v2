<?php

use App\Http\Controllers\admin\AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DetailsController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Route to visit store page
Route::get('/store', [ProductController::class, 'index'])->name('store.index');

// Route to visit details page
Route::get('/details/{id}', [DetailsController::class, 'index'])->name('store.show');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    // Route to load cart page
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    // Route to add to cart from the details page
    Route::put('/cart', [CartController::class, 'store'])->name('cart.store');

    // Route to remove from cart
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
});

// Rules to ensure that a user is authenticated and an admin

Route::prefix('admin')->middleware(['auth', 'isAdmin'])->name('admin.')->group(function () {
    Route::resource('products', AdminProductController::class);
});
