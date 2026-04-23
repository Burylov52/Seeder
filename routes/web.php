<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])->name('home');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/admin/dashboard/categories', [CategoryController::class, 'index'])->name('admin.dashboard.categories');
Route::delete('/admin/dashboard/categories', [CategoryController::class, 'destroy'])->name('admin.destroy.categories');
Route::post('/admin/dashboard/categories', [CategoryController::class, 'store'])->name('admin.store.categories');