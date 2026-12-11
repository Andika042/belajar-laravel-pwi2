<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'=> 'Andika Setia Pambudi',
        'kelas'=> 'D4SM 48-02',
        'nim' => '707082400081',
    ]);
});

Route::view('/contact', 'pages.contact');

Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
// store:
Route::post('/product', [ProductController::class, 'store']);

// show:
Route::get('/product/{id}', [ProductController::class, 'show']);

// edit:
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
// update:
Route::put('/product/{id}', [ProductController::class, 'update']);

// destroy:
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// membuat routing menggunakan resource controller untuk kategori produk
Route::resource('/category', CategoryController::class);
