<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UniverseController;
use App\Http\Controllers\SuperheroController;
use App\Http\Controllers\SuperpowerController;

// Esta es la ruta que te está dando el error 404
Route::get('/universes', [UniverseController::class, 'index']);

Route::get('/superheroes', [SuperheroController::class, 'index']);
Route::get('/superpowers', [SuperpowerController::class, 'index']);

Route::get('/', function () {
    return redirect('/universes');
});