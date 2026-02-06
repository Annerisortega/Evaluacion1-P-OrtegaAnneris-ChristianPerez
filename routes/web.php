<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\SuscripcionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/clientes/crear', [ClienteController::class, 'create']);
Route::post('/clientes/guardar', [ClienteController::class, 'store']);
Route::resource('suscripcion', SuscripcionController::class);
