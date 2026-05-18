<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Redirect home to dashboard
Route::get('/', function () {
    return redirect()->route('web.items.index');
});

// Force Web Session, Cookie, and CSRF Middleware Handling
Route::middleware(['web'])->group(function () {

    // Auth Pages Form Views
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('web.register.form');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('web.login.form');

    // Auth Form Logic Submissions
    Route::post('/register', [AuthController::class, 'webRegister'])->name('web.register.submit');
    Route::post('/login', [AuthController::class, 'webLogin'])->name('web.login.submit');
    Route::post('/logout', [AuthController::class, 'webLogout'])->name('web.logout');

    // Protected Dashboard Controls
    Route::get('/items', [ItemController::class, 'webIndex'])->name('web.items.index');
    Route::post('/items', [ItemController::class, 'webStore'])->name('web.items.store');
    Route::put('/items/{item}', [ItemController::class, 'webUpdate'])->name('web.items.update');
    Route::delete('/items/{item}', [ItemController::class, 'webDestroy'])->name('web.items.destroy');
});
