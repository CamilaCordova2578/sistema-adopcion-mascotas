<?php
// app/Http/Controllers/UbicacionController.php

namespace App\Http\Controllers;

use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UbicacionController extends Controller
{
    /**
     * Listar todas las ubicaciones
     */
    public function index(Request $request)
    {
        $query = Ubicacion::with(['encargado.persona', 'mascotas']);

        // Filtros
        if ($request->has('tipo_ubicacion')) {
            $query->where('tipo_ubicacion', $request->tipo_ubicacion);
        }

        if ($request->has('disponible')) {
            $query->where('disponible', $request->boolean('disponible'));
        }

        if ($request->has('encargado_id')) {
            $query->where('encargado_id', $request->encargado_id);
        }

        $ubicaciones = $query->orderBy('nombre_recinto')->paginate(15);

        return response()->json([
            'ubicaciones' => $ubicaciones->items(),
            'pagination' => $ubicaciones,
            'estadisticas' => [
                'total' => $ubicaciones->total(),
                'disponibles' => Ubicacion::disponibles()->count(),
                'llenas' => Ubicacion::whereRaw('ocupacion_actual >= capacidad')->count()
            ]
        ]);
    }

    /**
     * Crear nueva ubicación (solo admin y encargados)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre_recinto' => 'required|string|max:200',
            'tipo_ubicacion' => 'required|in:cuarentena,adopcion,enfermeria,socializacion,ejercicio,descanso,otro',
            'capacidad' => 'required|integer|min:1',
            'descripcion' => 'nullable|string',
            'encargado_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $ubicacion = Ubicacion::create([
            'nombre_recinto' => $request->nombre_recinto,
            'tipo_ubicacion' => $request->tipo_ubicacion,
            'capacidad' => $request->capacidad,
            'ocupacion_actual' => 0,
            'disponible' => true,
            'descripcion' => $request->descripcion,
            'encargado_id' => $request->encargado_id,
        ]);

        return response()->json([
            'message' => 'Ubicación creada exitosamente',
            'ubicacion' => $ubicacion->load(['encargado.persona'])
        ], 201);
    }

    /**
     * Mostrar detalles de una ubicación
     */
    public function show($id)
    {
        $ubicacion = Ubicacion::with([
            'encargado.persona',
            'mascotas.cuidador.persona',
            'movimientos.mascota'
        ])->findOrFail($id);

        return response()->json([
            'ubicacion' => $ubicacion,
            'estadisticas' => $ubicacion->estadisticas,
            'mascotas_actuales' => $ubicacion->mascotas,
            'movimientos_recientes' => $ubicacion->movimientos()->latest()->limit(10)->get()
        ]);
    }

    /**
     * Actualizar ubicación
     */
    public function update(Request $request, $id)
    {
        $ubicacion = Ubicacion::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nombre_recinto' => 'sometimes|string|max:200',
            'tipo_ubicacion' => 'sometimes|in:cuarentena,adopcion,enfermeria,socializacion,ejercicio,descanso,otro',
            'capacidad' => 'sometimes|integer|min:1',
            'descripcion' => 'nullable|string',
            'disponible' => 'sometimes|boolean',
            'encargado_id' => 'sometimes|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Validar que la capacidad no sea menor que la ocupación actual
        if ($request->has('capacidad') && $request->capacidad < $ubicacion->ocupacion_actual) {
            return response()->json([
                'error' => 'La capacidad no puede ser menor que la ocupación actual'
            ], 422);
        }

        $ubicacion->update($request->all());

        return response()->json([
            'message' => 'Ubicación actualizada exitosamente',
            'ubicacion' => $ubicacion->load(['encargado.persona'])
        ]);
    }

    /**
     * Eliminar ubicación (solo si está vacía)
     */
    public function destroy($id)
    {
        $ubicacion = Ubicacion::findOrFail($id);

        if ($ubicacion->ocupacion_actual > 0) {
            return response()->json([
                'error' => 'No se puede eliminar una ubicación con mascotas'
            ], 422);
        }

        $ubicacion->delete();

        return response()->json([
            'message' => 'Ubicación eliminada exitosamente'
        ]);
    }

    /**
     * Listar ubicaciones disponibles
     */
    public function disponibles(Request $request)
    {
        $query = Ubicacion::with(['encargado.persona'])
                    ->disponibles()
                    ->orderBy('nombre_recinto');

        if ($request->has('tipo_ubicacion')) {
            $query->where('tipo_ubicacion', $request->tipo_ubicacion);
        }

        $ubicaciones = $query->get();

        return response()->json([
            'ubicaciones' => $ubicaciones,
            'total' => $ubicaciones->count()
        ]);
    }

    /**
     * Obtener estadísticas generales de ubicaciones
     */
    public function estadisticas()
    {
        $totalUbicaciones = Ubicacion::count();
        $ubicacionesDisponibles = Ubicacion::disponibles()->count();
        $totalCapacidad = Ubicacion::sum('capacidad');
        $totalOcupacion = Ubicacion::sum('ocupacion_actual');

        $porTipo = Ubicacion::selectRaw('tipo_ubicacion, COUNT(*) as total, SUM(capacidad) as capacidad_total, SUM(ocupacion_actual) as ocupacion_total')
            ->groupBy('tipo_ubicacion')
            ->get();

        return response()->json([
            'estadisticas_generales' => [
                'total_ubicaciones' => $totalUbicaciones,
                'ubicaciones_disponibles' => $ubicacionesDisponibles,
                'capacidad_total' => $totalCapacidad,
                'ocupacion_total' => $totalOcupacion,
                'porcentaje_ocupacion_general' => $totalCapacidad > 0 ? round(($totalOcupacion / $totalCapacidad) * 100, 2) : 0
            ],
            'por_tipo' => $porTipo
        ]);
    }
}