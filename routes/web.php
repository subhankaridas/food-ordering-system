<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\CartController;

Route::get('/', [FoodController::class,'index']);

Route::get('/add-to-cart/{id}', [CartController::class,'add']);

Route::get('/cart', [CartController::class,'viewCart']);