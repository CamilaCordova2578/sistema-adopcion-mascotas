<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    /**
     * Reporte de Inventario de Mascotas Disponibles
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function inventarioDisponible()
    {
        try {
            $mascotas = Mascota::select([
                'id_mascota',
                'nombre',
                'tipo', 
                'genero',
                'created_at',
                DB::raw("DATE_PART('day', NOW() - created_at) as tiempo_estancia_dias")
            ])
            ->whereDoesntHave('solicitudesAdopcion', function($query) {
                $query->whereIn('estado', ['aprobada', 'pendiente']);
            })
            ->orderBy('tiempo_estancia_dias', 'desc')
            ->get();

            return response()->json([
                'success' => true,
                'data' => $mascotas,
                'meta' => [
                    'total_mascotas' => $mascotas->count(),
                    'tiempo_promedio_estancia' => $mascotas->avg('tiempo_estancia_dias'),
                    'generado_en' => now()->toDateTimeString()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el reporte: ' . $e->getMessage()
            ], 500);
        }
    }
}