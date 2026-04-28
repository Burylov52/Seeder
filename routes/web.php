<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', function () {
        return view('register');
    })->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', function () {
        return view('login');
    })->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard/categories', [CategoryController::class, 'index'])->name('admin.dashboard.categories');
    Route::delete('/admin/dashboard/categories', [CategoryController::class, 'destroy'])->name('admin.destroy.categories');
    Route::post('/admin/dashboard/categories', [CategoryController::class, 'store'])->name('admin.store.categories');

    Route::post('/admin/posts', [PostController::class, 'store'])->name('admin.posts.store');
    Route::delete('/admin/posts/{post}', [PostController::class, 'destroy'])->name('admin.posts.destroy');
});