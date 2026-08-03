<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Inventario;
use Illuminate\Http\Request;
use App\Exports\InventarioExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class InventarioWebController extends Controller
{
    public function index(Request $request)
    {
        // 1. Inicia la consulta base
        $query = Inventario::query(); 

        // 2. Aplica los filtros condicionales
        if ($request->filled('local')) {
            $query->where('local', $request->local);
        }

        if ($request->filled('inventario_activo')) {
            $query->where('inventario_id', $request->inventario_activo);
        }

        if ($request->filled('metro')) {
            $query->where('metro', 'like', '%' . $request->metro . '%');
        }

        // 3. Bloque "Espejo" para SQL Server (Comentado por ahora)
        /*
        $querySqlServer = DB::connection('sqlsrv')->table('inventarios_produccion');
        if ($request->filled('local')) { $querySqlServer->where('local', $request->local); }
        // ... etc
        */

        // 4. Ejecuta la consulta y obtenemos los resultados
        // latest() ordenará por la fecha de creación (created_at) de forma descendente
        $escaneos = $query->latest()->get(); 

        // 5. Retorna la vista con los datos
        return view('inventario.index', compact('escaneos'));
    }

    public function exportarExcel(Request $request)
    {
        // 1. Inicia la consulta base con el modelo correcto
        $query = \App\Models\Inventario::query();

        // 2. Aplica los mismos filtros condicionales del index
        if ($request->filled('local')) {
            $query->where('local', $request->local);
        }

        if ($request->filled('inventario_activo')) {
            $query->where('inventario_id', $request->inventario_activo);
        }

        if ($request->filled('metro')) {
            $query->where('metro', 'like', '%' . $request->metro . '%');
        }

        // 3. Ejecuta la consulta y obtenemos los resultados ordenados igual que en la vista
        $escaneos = $query->latest()->get();

        // 4. Genera y descarga el archivo
        return Excel::download(new InventarioExport($escaneos), 'reporte_inventario.xlsx');
    }

    public function exportarPdf(Request $request)
    {
        // 1. Inicia la consulta base con el modelo
        $query = Inventario::query();

        // 2. Aplica los mismos filtros condicionales del index y del Excel
        if ($request->filled('local')) {
            $query->where('local', $request->local);
        }

        if ($request->filled('inventario_activo')) {
            $query->where('inventario_id', $request->inventario_activo);
        }

        if ($request->filled('metro')) {
            $query->where('metro', 'like', '%' . $request->metro . '%');
        }

        // 3. Ejecuta la consulta
        $escaneos = $query->latest()->get();

        // 4. Carga la vista HTML pasándole los datos
        $pdf = Pdf::loadView('pdf.inventario', compact('escaneos'));

        // 5. Descarga el archivo generado
        return $pdf->download('reporte_inventario.pdf');
    }
}