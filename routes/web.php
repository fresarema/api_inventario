<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\InventarioWebController;

Route::get('/', function () {
    return view('welcome');
});

// Ruta para el panel de inventario
Route::get('/panel-inventario', [InventarioWebController::class, 'index'])->name('inventario.index');
// Ruta para exportar excel
Route::get('/panel-inventario/exportar/excel', [\App\Http\Controllers\Web\InventarioWebController::class, 'exportarExcel']);
Route::get('/panel-inventario/exportar/pdf', [InventarioWebController::class, 'exportarPdf'])->name('inventario.exportar.pdf');