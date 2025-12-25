<?php
// app/Http/Controllers/ConsultaMedicaController.php

namespace App\Http\Controllers;

use App\Models\ConsultaMedica;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ConsultaMedicaController extends Controller
{
    /**
     * Listar consultas médicas
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = ConsultaMedica::with(['mascota', 'veterinario.persona']);

        // Filtros según rol
        if ($user->isVeterinario()) {
            $query->where('veterinario_id', $user->id);
        }

        if ($request->has('mascota_id')) {
            $query->where('mascota_id', $request->mascota_id);
        }

        if ($request->has('urgente')) {
            $query->where('diagnostico', 'like', '%urgente%');
        }

        $consultas = $query->orderBy('fecha_consulta', 'desc')->paginate(15);

        return response()->json([
            'consultas' => $consultas->items(),
            'pagination' => $consultas
        ]);
    }

    /**
     * Crear consulta médica (solo veterinarios)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mascota_id' => 'required|exists:mascotas,id_mascota',
            'diagnostico' => 'required|string|min:10',
            'tratamiento' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'peso' => 'nullable|numeric|min:0.1',
            'temperatura' => 'nullable|numeric|min:35|max:42',
            'fecha_consulta' => 'required|date',
            'proxima_consulta' => 'nullable|date|after:fecha_consulta',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $consulta = ConsultaMedica::create([
            'mascota_id' => $request->mascota_id,
            'veterinario_id' => $request->user()->id,
            'diagnostico' => $request->diagnostico,
            'tratamiento' => $request->tratamiento,
            'observaciones' => $request->observaciones,
            'peso' => $request->peso,
            'temperatura' => $request->temperatura,
            'fecha_consulta' => $request->fecha_consulta,
            'proxima_consulta' => $request->proxima_consulta,
        ]);

        return response()->json([
            'message' => 'Consulta médica registrada exitosamente',
            'consulta' => $consulta->load(['mascota', 'veterinario.persona'])
        ], 201);
    }

    /**
     * Obtener consultas de una mascota específica
     */
    public function porMascota($mascotaId)
    {
        $consultas = ConsultaMedica::with(['veterinario.persona'])
            ->where('mascota_id', $mascotaId)
            ->orderBy('fecha_consulta', 'desc')
            ->get();

        return response()->json([
            'consultas' => $consultas,
            'total' => $consultas->count()
        ]);
    }

    /**
     * Actualizar consulta médica
     */
    public function update(Request $request, $id)
    {
        $consulta = ConsultaMedica::findOrFail($id);
        
        // Verificar que sea el veterinario que creó la consulta o admin
        if (!$request->user()->isAdmin() && $consulta->veterinario_id !== $request->user()->id) {
            return response()->json(['error' => 'No autorizado para editar esta consulta'], 403);
        }

        $validator = Validator::make($request->all(), [
            'diagnostico' => 'sometimes|string|min:10',
            'tratamiento' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'peso' => 'nullable|numeric|min:0.1',
            'temperatura' => 'nullable|numeric|min:35|max:42',
            'proxima_consulta' => 'nullable|date|after:fecha_consulta',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $consulta->update($request->all());

        return response()->json([
            'message' => 'Consulta médica actualizada exitosamente',
            'consulta' => $consulta->load(['mascota', 'veterinario.persona'])
        ]);
    }

    /**
     * Obtener próximas consultas programadas
     */
    public function proximasConsultas(Request $request)
    {
        $query = ConsultaMedica::with(['mascota', 'veterinario.persona'])
            ->whereNotNull('proxima_consulta')
            ->where('proxima_consulta', '>=', now())
            ->orderBy('proxima_consulta', 'asc');

        if ($request->user()->isVeterinario()) {
            $query->where('veterinario_id', $request->user()->id);
        }

        $consultas = $query->paginate(10);

        return response()->json([
            'consultas' => $consultas->items(),
            'pagination' => $consultas
        ]);
    }
}