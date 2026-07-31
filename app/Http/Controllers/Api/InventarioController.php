<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    // Simula el inicio de sesión y devuelve las sucursales
    public function login(Request $request) 
    {
        return response()->json([
            'status' => 'success', 
            'token' => 'mock-token-12345',
            'sucursales' => ['Mulchen', 'Los Angeles', 'Concepcion']
        ]);
    }

    // Simula la búsqueda de un producto en SQL Server
    public function buscarProducto($sku) 
    {
        return response()->json([
            'status' => 'success', 
            'data' => [
                'sku' => $sku,
                'nombre' => 'PRODUCTO DESDE LARAVEL',
                'formato' => 'Caja'
            ]
        ]);
    }

    // Recibe el array de productos escaneados y simula guardarlos
    public function sincronizarMetro(Request $request) 
    {
        // $request->all() contendrá la lista de productos enviada desde Flutter
        $cantidadRegistros = count($request->all());

        return response()->json([
            'status' => 'success', 
            'message' => 'Toma de inventario guardada correctamente',
            'registros_procesados' => $cantidadRegistros
        ]);
    }
}