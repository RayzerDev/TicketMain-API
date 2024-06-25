<?php

use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('clients')->group(function () {
    Route::get('/', [ClientController::class, 'index'])->middleware('auth', 'isGestionnaire');
    Route::get('/{id}', [ClientController::class, 'show'])->where('id', '[0-9]+')->middleware('auth', 'isGestionnaire');
    Route::put('/{id}', [ClientController::class, 'update'])->where('id', '[0-9]+')->middleware('auth', 'isGestionnaire');
});

Route::controller(AuthController::class)->group(function () {
    Route::post('login', 'login')->name('login');
    Route::post('register', 'register')->name('register');
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth');
    Route::get('me', [AuthController::class, 'me'])->middleware('auth');
});
