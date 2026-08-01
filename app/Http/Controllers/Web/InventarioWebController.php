<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inventario; // Importamos el modelo

class InventarioWebController extends Controller
{
    public function index()
    {
        // Traemos todos los registros, ordenados por los más recientes primero
        $escaneos = Inventario::orderBy('created_at', 'desc')->get();

        // Retornamos la vista y le pasamos los datos
        return view('inventario.index', compact('escaneos'));
    }
}