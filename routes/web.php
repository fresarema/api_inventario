<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\InventarioWebController;

Route::get('/', function () {
    return view('welcome');
});

// Ruta para el panel de inventario
Route::get('/panel-inventario', [InventarioWebController::class, 'index'])->name('inventario.index');