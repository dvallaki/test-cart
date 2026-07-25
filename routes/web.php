<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/products', [PageController::class, 'products'])->name('products.index');

Route::get('/categories', [PageController::class, 'categories'])->name('categories.index');
Route::get('/category/{category}', [PageController::class, 'category'])->name('category.show');

Route::get('/cart', [PageController::class, 'cart'])->name('cart.index');
Route::get('/account', [PageController::class, 'account'])->name('account.index');

Route::get('/shipping', [PageController::class, 'shipping'])->name('pages.shipping');
Route::get('/returns', [PageController::class, 'returns'])->name('pages.returns');
Route::get('/track-order', [PageController::class, 'trackOrder'])->name('pages.track-order');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/sell-with-us', [PageController::class, 'sellWithUs'])->name('pages.sell-with-us');
Route::get('/careers', [PageController::class, 'careers'])->name('pages.careers');
Route::get('/press', [PageController::class, 'press'])->name('pages.press');
Route::get('/privacy', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/sustainability', [PageController::class, 'sustainability'])->name('pages.sustainability');
