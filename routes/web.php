<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', [HelloController::class, 'index'])->name('hello.page');
Route::get('/about', [HelloController::class, 'about'])->name('about.page');
Route::get('/products', [ProductController::class, 'index'])->name('products.page');
//เปิดหน้า form create
Route::get('/products/create', [ProductController::class, 'create']);
//บันทึกข้อมูล
Route::post('/products', [ProductController::class, 'store']);
