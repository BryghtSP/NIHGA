<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BelajarController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SalesItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/master', [BelajarController::class, 'index'])->name('belajar.index');
Route::get('/book', [BookController::class, 'index'])->name('index');
Route::get('/book/create', [BookController::class, 'create'])->name('create');
Route::post('/book/store', [BookController::class, 'store'])->name('store');
Route::delete('/book/{id}', [BookController::class, 'destroy'])->name('delete');
Route::get('/book/{id}', [BookController::class, 'edit'])->name('edit');
Route::put('/book/update/{id}', [BookController::class, 'update'])->name('update');

// Route::resource('categories', CategoryController::class);
// Route::delete('/categories/{id}', CategoryController::class, 'destroy')->name('categories.destroy');
Route::get('/category', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/category/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/category/store', [CategoryController::class, 'store'])->name('categories.store');
Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('categories.delete');


Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('products/create', [ProductController::class, 'create'])->name('products.create');




Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
Route::get('/sales/create', [SalesController::class, 'create'])->name('sales.create');
Route::post('/sales/store', [SalesItemController::class, 'store'])->name('sales-detail.store');