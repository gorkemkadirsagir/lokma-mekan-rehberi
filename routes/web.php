<?php

use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RestaurantController::class, 'index'])->name('restaurants.index');
Route::get('/mekan/{restaurant}', [RestaurantController::class, 'show'])->name('restaurants.show');
Route::post('/mekan/{restaurant}/yorum', [RestaurantController::class, 'review'])->name('reviews.store');
