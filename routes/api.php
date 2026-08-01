<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InventarioController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/auth/login', [InventarioController::class, 'login']);
Route::get('/inventario/producto/{sku}', [InventarioController::class, 'buscarProducto']);
Route::post('/inventario/sincronizar', [InventarioController::class, 'sincronizarMetro']);
// Endpoint para recibir la sincronización masiva desde Flutter
Route::post('/sincronizar-inventario', [InventarioController::class, 'sincronizarmetro']);