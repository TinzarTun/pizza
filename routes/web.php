<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/login', function () {
    return redirect()->route('page.login');
})->name('login');

// User routes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
     'user',
])->group(function () {

    Route::get('/my/profile', function () {
        return view('profile');
    })->name('my.profile');

});

// Admin routes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'admin',
])->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Categories
    Route::group(['prefix'=> 'categories'], function () {
        Route::get('/create', [CategoryController::class, 'getCreate'])->name('categories.create');
        Route::post('/create', [CategoryController::class, 'postCreate'])->name('categories.store');
        Route::get('/list', [CategoryController::class,'getList'])->name('categories.list');
        Route::get('/delete/{id}', [CategoryController::class, 'getDelete'])->name('categories.delete');
        Route::get('/edit/{id}', [CategoryController::class, 'getEdit'])->name('categories.edit');
        Route::post('/edit/{id}', [CategoryController::class, 'postEdit'])->name('categories.update');
    });

});

// Login/Register pages
Route::group(['prefix'=> 'page'], function () {
    Route::get('/register', [AuthController::class, 'getRegister'])->name('page.register');
    Route::get('/login', [AuthController::class, 'getLogin'])->name('page.login');
});
