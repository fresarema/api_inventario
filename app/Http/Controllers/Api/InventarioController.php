<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // Log para debuggear a futuro :)
use App\Models\Inventario;
// use Illuminate\Support\Facades\DB; // Descomentar cuando haya VPN para SQL Server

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

    // Recibe el array masivo de productos escaneados y prepara el código espejo
    public function sincronizarMetro(Request $request) 
    {
        Log::info('Datos recibidos desde Flutter:', $request->all());
        // 1. Valida la estructura del JSON (asume una llave 'escaneos')
        $request->validate([
            'escaneos' => 'required|array',
        ]);

        $escaneos = $request->input('escaneos');
        $cantidadRegistros = count($escaneos);

        // Deja un registro en el log de Laravel para monitorear las peticiones de la app
        Log::info("Iniciando sincronización masiva de metro", ['total_registros' => $cantidadRegistros]);

        try {
            // =====================================================================
            // GUARDADO EN BASE DE DATOS LOCAL (Para demo de la práctica)
            // =====================================================================
            foreach ($escaneos as $item) {
                Inventario::create([
                    'sku'      => $item['sku'],
                    'cantidad' => $item['cantidad'],
                    'metro'    => $item['metro'] ?? 'Sin Metro',
                    'fecha'    => $item['hora'] ?? now(),
                ]);
            }

            // =====================================================================
            // INICIO CÓDIGO ESPEJO - SQL SERVER
            // =====================================================================
            // NOTA: Descomentar y ajustar este bloque cuando se habilite la VPN
            /*
            DB::connection('sqlsrv')->beginTransaction();

            foreach ($escaneos as $item) {
                // Ajustar los nombres de la tabla y columnas según la base de datos real
                DB::connection('sqlsrv')->table('TablaInventario')->insert([
                    'CodigoProducto' => $item['sku'],
                    'CantidadFisica' => $item['cantidad'],
                    'CodigoMetro'    => $item['metro'] ?? 'Sin Metro',
                    'FechaEscaneo'   => $item['hora'] ?? now(),
                    'Sincronizado'   => true
                ]);
            }

            DB::connection('sqlsrv')->commit();
            */
            // =====================================================================
            // FIN CÓDIGO ESPEJO
            // =====================================================================

            return response()->json([
                'status' => 'success', 
                'message' => 'Toma de inventario guardada correctamente (Simulado)',
                'registros_procesados' => $cantidadRegistros
            ], 200);

        } catch (\Exception $e) {
            // Rollback en caso de que un registro falle cuando la BD esté conectada
            /*
            DB::connection('sqlsrv')->rollBack();
            */
            
            Log::error("Error en sincronización de metro: " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Ocurrió un error al intentar sincronizar los datos.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}