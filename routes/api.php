<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Public route: Anyone can try to log in
Route::post('/login', [AuthController::class, 'login']);

// Protected routes: You MUST provide a valid Sanctum token to access these
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/items', [ItemController::class, 'index']);         // View & Search
    Route::post('/items', [ItemController::class, 'store']);        // Add
    Route::put('/items/{item}', [ItemController::class, 'update']);   // Edit
});
