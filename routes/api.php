<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\EvenementController;
use Illuminate\Support\Facades\Route;


Route::prefix('clients')->group(function () {
    Route::get('/', [ClientController::class, 'index'])
        ->middleware('auth', 'isGestionnaire')
        ->name("clients.index");
    Route::get('/{id}', [ClientController::class, 'show'])
        ->where('id', '[0-9]+')
        ->middleware('auth', 'isGestionnaire')
        ->name("clients.show");
    Route::put('/{id}', [ClientController::class, 'update'])
        ->where('id', '[0-9]+')
        ->middleware('auth', 'isGestionnaire');
});

Route::controller(AuthController::class)->group(function () {
    Route::post('login', 'login')->name('login');
    Route::post('register', 'register')->name('register');
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth');
    Route::get('me', [AuthController::class, 'me'])->middleware('auth');
    Route::put('me', [AuthController::class, 'update'])->middleware('auth');
});

Route::prefix('evenements')->group(function () {
    Route::get('/', [EvenementController::class, 'index'])->name('evenements.index');
    Route::get('/lieux', [EvenementController::class, 'indexLieux'])->name('evenements.lieux');
    Route::get('/artistes', [EvenementController::class, 'indexArtistes'])->name('evenements.indexArtistes');
    Route::get('/{id}', [EvenementController::class, 'details'])->name('evenements.details');
    Route::get('/prix/{id}', [EvenementController::class, 'indexPrix'])->name('evenements.indexPrix');
    Route::post('/', [EvenementController::class, 'store'])->name('evenements.store');
    Route::put('/{id}', [EvenementController::class, 'update'])->name('evenements.update');
    Route::put('/prix/{id}', [EvenementController::class, 'updatePrix'])->name('evenements.updatePrix');
    Route::put('{id}/artistes', [EvenementController::class, 'updateArtistes'])->name('evenements.updateArtistes');
    Route::delete('/{id}', [EvenementController::class, 'destroy'])->name('evenements.destroy');
});
