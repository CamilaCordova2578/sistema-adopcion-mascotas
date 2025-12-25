<?php
// app/Http/Controllers/SolicitudAdopcionController.php

namespace App\Http\Controllers;

use App\Models\SolicitudAdopcion;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SolicitudAdopcionController extends Controller
{
    /**
     * Listar solicitudes (según rol)
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = SolicitudAdopcion::with([
            'mascota',
            'adoptante.persona',
            'adopcion'
        ]);

        // Filtros según rol
        if ($user->isAdoptante()) {
            $query->where('adoptante_id', $user->id);
        } elseif ($user->isCuidador()) {
            $query->whereHas('mascota', function($q) use ($user) {
                $q->where('cuidador_id', $user->id);
            });
        }

        // Filtros adicionales
        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('mascota_id')) {
            $query->where('mascota_id', $request->mascota_id);
        }

        $solicitudes = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json([
            'solicitudes' => $solicitudes->items(),
            'pagination' => $solicitudes
        ]);
    }

    /**
     * Crear solicitud de adopción (solo adoptantes)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mascota_id' => 'required|exists:mascotas,id_mascota',
            'motivo_adopcion' => 'required|string|min:10',
            'experiencia_mascotas' => 'nullable|string',
            'vivienda' => 'required|in:casa,departamento,otro',
            'otros_animales' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $mascota = Mascota::findOrFail($request->mascota_id);

        // Verificar que la mascota esté disponible
        if (!$mascota->es_adoptable) {
            return response()->json([
                'error' => 'Esta mascota no está disponible para adopción'
            ], 422);
        }

        // Verificar que no tenga solicitudes pendientes para esta mascota
        $solicitudExistente = SolicitudAdopcion::where('adoptante_id', $request->user()->id)
            ->where('mascota_id', $request->mascota_id)
            ->where('estado', 'pendiente')
            ->exists();

        if ($solicitudExistente) {
            return response()->json([
                'error' => 'Ya tienes una solicitud pendiente para esta mascota'
            ], 422);
        }

        $solicitud = SolicitudAdopcion::create([
            'adoptante_id' => $request->user()->id,
            'mascota_id' => $request->mascota_id,
            'motivo_adopcion' => $request->motivo_adopcion,
            'experiencia_mascotas' => $request->experiencia_mascotas,
            'vivienda' => $request->vivienda,
            'otros_animales' => $request->otros_animales ?? false,
            'fecha_solicitud' => now(),
        ]);

        return response()->json([
            'message' => 'Solicitud de adopción enviada exitosamente',
            'solicitud' => $solicitud->load(['mascota', 'adoptante.persona'])
        ], 201);
    }

    /**
     * Aprobar solicitud (cuidadores y admin)
     */
    public function aprobar(Request $request, $id)
    {
        $solicitud = SolicitudAdopcion::with(['mascota'])->findOrFail($id);
        
        // Verificar permisos
        $user = $request->user();
        if (!$user->isAdmin() && $solicitud->mascota->cuidador_id !== $user->id) {
            return response()->json(['error' => 'No autorizado para aprobar esta solicitud'], 403);
        }

        if (!$solicitud->puede_ser_aprobada) {
            return response()->json([
                'error' => 'Esta solicitud no puede ser aprobada'
            ], 422);
        }

        $solicitud->aprobar();

        return response()->json([
            'message' => 'Solicitud aprobada exitosamente',
            'solicitud' => $solicitud->load(['mascota', 'adoptante.persona'])
        ]);
    }

    /**
     * Rechazar solicitud (cuidadores y admin)
     */
    public function rechazar(Request $request, $id)
    {
        $solicitud = SolicitudAdopcion::with(['mascota'])->findOrFail($id);
        
        // Verificar permisos
        $user = $request->user();
        if (!$user->isAdmin() && $solicitud->mascota->cuidador_id !== $user->id) {
            return response()->json(['error' => 'No autorizado para rechazar esta solicitud'], 403);
        }

        if (!$solicitud->puede_ser_rechazada) {
            return response()->json([
                'error' => 'Esta solicitud no puede ser rechazada'
            ], 422);
        }

        $solicitud->rechazar();

        return response()->json([
            'message' => 'Solicitud rechazada exitosamente',
            'solicitud' => $solicitud->load(['mascota', 'adoptante.persona'])
        ]);
    }

    /**
     * Mostrar detalles de solicitud
     */
    public function show($id)
    {
        $solicitud = SolicitudAdopcion::with([
            'mascota',
            'adoptante.persona',
            'adopcion'
        ])->findOrFail($id);

        return response()->json([
            'solicitud' => $solicitud,
            'perfil_adoptante' => $solicitud->perfil_adoptante,
            'es_adoptante_apto' => $solicitud->es_adoptante_apto
        ]);
    }
}