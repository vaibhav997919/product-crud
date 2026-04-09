<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Redirect root to products list
Route::get('/', function () {
    return redirect()->route('products.index');
});

// Resource route — registers all 7 RESTful routes automatically
Route::resource('products', ProductController::class);
