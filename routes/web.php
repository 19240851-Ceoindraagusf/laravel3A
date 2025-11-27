<?php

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
use App\Http\Controllers\ProductController;

// Untuk edit (form update)
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');

// Untuk update (submit form)
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/products',\App\Http\Controllers\ProductController::class);
