<?php
// app/Http/Controllers/MovimientoController.php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Mascota;
use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MovimientoController extends Controller
{
    /**
     * Listar movimientos
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Movimiento::with([
            'mascota', 
            'registradoPor.persona',
            'ubicacion.encargado.persona' // ← Incluir ubicación con encargado
        ]);

        // Filtros según rol
        if ($user->isCuidador()) {
            $query->where('registrado_por', $user->id)
                  ->orWhereHas('mascota', function($q) use ($user) {
                      $q->where('cuidador_id', $user->id);
                  });
        }

        // Filtros adicionales
        if ($request->has('tipo_movimiento')) {
            $query->where('tipo_movimiento', $request->tipo_movimiento);
        }

        if ($request->has('mascota_id')) {
            $query->where('mascota_id', $request->mascota_id);
        }

        if ($request->has('id_ubicacion')) {
            $query->where('id_ubicacion', $request->id_ubicacion);
        }

        $movimientos = $query->orderBy('fecha_movimiento', 'desc')->paginate(15);

        return response()->json([
            'movimientos' => $movimientos->items(),
            'pagination' => $movimientos
        ]);
    }

    /**
     * Registrar movimiento (solo cuidadores)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mascota_id' => 'required|exists:mascotas,id_mascota',
            'id_ubicacion' => 'required|exists:ubicaciones,id_ubicacion', // ← Cambiado
            'observaciones' => 'nullable|string',
            'tipo_movimiento' => 'required|in:ingreso,traslado,salida,retorno,cuarentena,adopcion',
            'fecha_movimiento' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verificar que la ubicación tenga capacidad disponible
        $ubicacion = Ubicacion::find($request->id_ubicacion);
        if ($ubicacion && $ubicacion->esta_llena && $request->tipo_movimiento !== 'salida') {
            return response()->json([
                'error' => 'La ubicación seleccionada está llena'
            ], 422);
        }

        $movimiento = Movimiento::create([
            'mascota_id' => $request->mascota_id,
            'id_ubicacion' => $request->id_ubicacion, // ← Cambiado
            'observaciones' => $request->observaciones,
            'tipo_movimiento' => $request->tipo_movimiento,
            'fecha_movimiento' => $request->fecha_movimiento,
            'registrado_por' => $request->user()->id,
        ]);

        // Validar movimiento según reglas de negocio
        if (!$movimiento->esMovimientoValido()) {
            $movimiento->delete();
            return response()->json([
                'error' => 'Movimiento no válido según las reglas del sistema'
            ], 422);
        }

        // Actualizar ocupaciones de ubicaciones
        $movimiento->actualizarOcupaciones();

        return response()->json([
            'message' => 'Movimiento registrado exitosamente',
            'movimiento' => $movimiento->load([
                'mascota', 
                'registradoPor.persona',
                'ubicacion.encargado.persona'
            ])
        ], 201);
    }

    /**
     * Obtener movimientos de una mascota específica
     */
    public function porMascota($mascotaId)
    {
        $movimientos = Movimiento::with([
            'registradoPor.persona',
            'ubicacion.encargado.persona'
        ])
        ->where('mascota_id', $mascotaId)
        ->orderBy('fecha_movimiento', 'desc')
        ->get();

        $ubicacionActual = $movimientos->first() ? $movimientos->first()->nombre_ubicacion : 'Sin ubicación';

        return response()->json([
            'movimientos' => $movimientos,
            'ubicacion_actual' => $ubicacionActual
        ]);
    }

    /**
     * Obtener movimientos de una ubicación específica
     */
    public function porUbicacion($ubicacionId)
    {
        $movimientos = Movimiento::with([
            'mascota',
            'registradoPor.persona'
        ])
        ->where('id_ubicacion', $ubicacionId)
        ->orderBy('fecha_movimiento', 'desc')
        ->paginate(15);

        return response()->json([
            'movimientos' => $movimientos->items(),
            'pagination' => $movimientos
        ]);
    }

    /**
     * Crear movimiento de retorno automático
     */
    public function crearRetorno(Request $request, $movimientoId)
    {
        $movimientoOriginal = Movimiento::findOrFail($movimientoId);
        
        if ($movimientoOriginal->tipo_movimiento !== 'salida') {
            return response()->json([
                'error' => 'Solo se puede crear retorno para movimientos de salida'
            ], 422);
        }

        $retorno = $movimientoOriginal->crearMovimientoRetorno($request->observaciones);

        if (!$retorno) {
            return response()->json([
                'error' => 'No se pudo crear el movimiento de retorno'
            ], 422);
        }

        // Actualizar ocupaciones
        $retorno->actualizarOcupaciones();

        return response()->json([
            'message' => 'Movimiento de retorno creado exitosamente',
            'movimiento' => $retorno->load([
                'mascota', 
                'registradoPor.persona',
                'ubicacion.encargado.persona'
            ])
        ], 201);
    }
}