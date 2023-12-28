<?php

use App\Http\Controllers\admin\AdminDiscountController;
use App\Http\Controllers\admin\AdminProductController;
use App\Http\Controllers\admin\AdminProductDiscountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CheckoutPaymentController;
use App\Http\Controllers\CheckoutSuccessController;
use App\Http\Controllers\DetailsController;
use App\Http\Controllers\OrderController;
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

// Route::get('/', function () {
//     return view('welcome');
// });

// Route to visit store page
Route::get('/store', [ProductController::class, 'index'])->name('store.index');

// Route to visit details page
Route::get('/details/{id}', [DetailsController::class, 'index'])->name('store.show');

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    // ------------Cart-------------------------------------------------------------------------
    // Route to load cart page
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    // Route to add to cart from the details page
    Route::put('/cart', [CartController::class, 'store'])->name('cart.store');

    // Route to remove from cart
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    // ----------------Checkout------------------------------------------------------------------

    // Route to view checkout page
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

    // Route to test checkout functionality
    Route::get('/checkout/payment/{payment}/1', [CheckoutPaymentController::class, 'index'])->name('checkout.testing');

    // Route for checkout functionality with stripe
    Route::post('/checkout/payment/{payment}', [CheckoutPaymentController::class, 'index'])->name('checkout.stripe');

    // Route for payment success
    Route::get('/checkout/success/{id}', [CheckoutSuccessController::class, 'index'])->name('checkout.success');

    Route::post('/checkout/points', [CheckoutController::class, 'points'])->name('checkout.points');

    Route::get('/order-history', [OrderController::class, 'index'])->name('orders');

    Route::get('/order-history/{id}', [OrderController::class, 'show'])->name('orders.show');
});

Route::view('home/testing', 'template_pages/homepage');
// Route::view('store/testing', 'template_pages/storepage');
// Route::view('details/testing', 'template_pages/detailspage');
// Route::view('about/testing', 'template_pages/aboutpage');
// Route::view('checkout/testing', 'template_pages/checkoutpage');

// Rules to ensure that a user is authenticated and an admin

Route::prefix('admin')->middleware(['auth', 'isAdmin'])->name('admin.')->group(function () {
    // Routes to manage products
    Route::resource('products', AdminProductController::class);
    // Routes to manage discounts
    Route::resource('discounts', AdminDiscountController::class);
    // Routes to assign discounts to products
    Route::resource('product-discounts', AdminProductDiscountController::class);
});
