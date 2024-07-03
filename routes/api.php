<?php

use App\Http\Controllers\Api\ArtisteController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\ReservationController;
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


// Reservations routes

Route::prefix('reservations')->group(function () {
    Route::get('/client/{id}', [ReservationController::class, 'indexClient'])
        ->middleware('auth', 'isActif')->where('id', '[0-9]+');
    Route::get('/event/{id}', [ReservationController::class, 'indexEvent'])
        ->middleware('auth', 'isGestionnaire')->where('id', '[0-9]+');
    Route::post('/', [ReservationController::class, 'store'])
        ->middleware('auth','isActif')->middleware('auth','isGestionnaire');
    Route::put('/{id_reservation}', [ReservationController::class, 'update'])->where('id_reservation', '[0-9]+')
        ->middleware('auth','isActif')->middleware('auth','isGestionnaire');
    Route::put('/{id_reservation}/status', [ReservationController::class, 'changeStatus'])
        ->middleware('auth', 'isActif')->where('reservation', '[0-9]+');
    Route::get('/stats/{id_event}', [ReservationController::class, 'stats'])
        ->middleware('auth','isGestionnaire')->where('id_event', '[0-9]+');
    Route::get('/generate-qr-code/{id_reservation}', [ReservationController::class, 'generateQrCode'])
        ->middleware('auth','isActif')->where('id_reservation', '[0-9]+');
    Route::post('/verify-qr-code', [ReservationController::class, 'verifyQrCode'])
        ->middleware('auth','isGestionnaire');
});


// Artistes routes

Route::prefix('artistes')->group(function () {
    Route::get('/', [ArtisteController::class, 'index'])->name('artistes.index')
        ->middleware('auth', 'isGestionnaire');
    Route::get('/{id}', [ArtisteController::class, 'show'])->where('id', '[0-9]+')->name('artistes.show')
        ->middleware('auth', 'isGestionnaire');
    Route::post('/', [ArtisteController::class, 'store'])->name('artistes.store')
        ->middleware('auth', 'isGestionnaire');
    Route::put('/{id}', [ArtisteController::class, 'update'])->where('id', '[0-9]+')->name('artistes.update')
        ->middleware('auth', 'isGestionnaire');
    Route::delete('/{id}', [ArtisteController::class, 'destroy'])->where('id', '[0-9]+')->name('artistes.destroy')
        ->middleware('auth', 'isGestionnaire');
});
