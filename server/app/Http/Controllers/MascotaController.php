<?php
// app/Http/Controllers/MascotaController.php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class MascotaController extends Controller
{
    // ==================== MÉTODOS PÚBLICOS ====================

    /**
     * Listar mascotas disponibles para adopción (público)
     */
    public function indexDisponibles(Request $request)
    {
        // Cargar las relaciones necesarias, incluyendo las solicitudes de adopción para el JSON.
        $query = Mascota::with(['cuidador.persona', 'ultimaConsulta', 'solicitudesAdopcion'])
                        ->adoptables();

        if ($request->has('tipo')) {
            $query->porTipo($request->tipo);
        }

        if ($request->has('genero')) {
            $query->porGenero($request->genero);
        }

        if ($request->has('chip')) {
            $request->chip ? $query->conChip() : $query->sinChip();
        }

        $mascotas = $query->paginate(10);

        return response()->json([
            'mascotas' => $mascotas->items(),
            'pagination' => [
                'total' => $mascotas->total(),
                'per_page' => $mascotas->perPage(),
                'current_page' => $mascotas->currentPage(),
                'last_page' => $mascotas->lastPage(),
            ]
        ]);
    }

    /**
     * Mostrar detalles completos de una mascota (para cuidadores/admin)
     */
    public function show($id)
    {
        $mascota = Mascota::with([
            'cuidador.persona',
            'solicitudesAdopcion.adoptante.persona',
            'movimientos.ubicacion',
            'consultasMedicas.veterinario.persona'
        ])->findOrFail($id);

        $ultimoMovimiento = $mascota->movimientos()
                                    ->orderBy('fecha_movimiento', 'desc')
                                    ->first();

        $ubicacionActual = null;
        if ($ultimoMovimiento) {
            $ubicacionActual = [
                'id_ubicacion' => $ultimoMovimiento->id_ubicacion,
                'nombre' => $ultimoMovimiento->ubicacion->nombre ?? null,
                'fecha_movimiento' => $ultimoMovimiento->fecha_movimiento,
                'tipo_movimiento' => $ultimoMovimiento->tipo_movimiento
            ];
        }

        return response()->json([
            'mascota' => $mascota,
            'estado_adopcion' => $mascota->estado_adopcion,
            'estado_salud' => $mascota->estado_salud,
            'ubicacion_actual' => $ubicacionActual
        ]);
    }

    /**
     * Mostrar detalles de una mascota para adoptantes (información limitada y segura)
     */
    public function showForAdoptante($id)
    {
        $mascota = Mascota::with([
            'cuidador.persona',
            'ultimaConsulta',
            'movimientos.ubicacion' => function($query) {
                $query->select('id_ubicacion', 'nombre_recinto', 'tipo_ubicacion');
            }
        ])->findOrFail($id);

        // Obtener el último movimiento para ubicación actual
        $ultimoMovimiento = $mascota->movimientos()
                                    ->with('ubicacion')
                                    ->orderBy('fecha_movimiento', 'desc')
                                    ->first();

        // Construir información de ubicación actual simplificada
        $ubicacionActual = null;
        if ($ultimoMovimiento && $ultimoMovimiento->ubicacion) {
            $ubicacionActual = [
                'nombre' => $ultimoMovimiento->ubicacion->nombre_recinto,
                'tipo' => $ultimoMovimiento->ubicacion->tipo_recinto,
                'fecha_ingreso' => $ultimoMovimiento->fecha_movimiento
            ];
        }

        // Información básica de salud (sin detalles médicos sensibles)
        $infoSalud = $this->getInfoSaludParaAdoptante($mascota);

        return response()->json([
            'mascota' => [
                'id_mascota' => $mascota->id_mascota,
                'nombre' => $mascota->nombre,
                'raza' => $mascota->raza,
                'genero' => $mascota->genero,
                'tipo' => $mascota->tipo,
                'chip' => $mascota->chip,
                'foto' => $mascota->foto,
                'edad_estimada' => $mascota->edad_estimada,
                'descripcion' => $mascota->descripcion,
                'caracter' => $mascota->caracter,
                'fecha_ingreso' => $mascota->created_at,
            ],
            'cuidador' => [
                'nombre' => $mascota->cuidador->persona->nombre ?? 'No especificado',
                'telefono' => $mascota->cuidador->persona->telefono ?? 'No disponible',
                'email' => $mascota->cuidador->email ?? 'No disponible'
            ],
            'ubicacion_actual' => $ubicacionActual,
            'estado_adopcion' => $mascota->estado_adopcion,
            'info_salud' => $infoSalud,
            'es_adoptable' => $mascota->estado_adopcion === 'disponible' && 
                             $infoSalud['estado'] !== 'necesita_cuidado_especial'
        ]);
    }

    /**
     * Obtener información de salud resumida y segura para adoptante
     */
    private function getInfoSaludParaAdoptante($mascota)
    {
        $ultimaConsulta = $mascota->ultimaConsulta;

        if (!$ultimaConsulta) {
            return [
                'estado' => 'sano',
                'resumen' => 'Sin historial médico reciente',
                'vacunado' => $this->checkVacunacion($mascota),
                'desparasitado' => $this->checkDesparasitacion($mascota),
                'esterilizado' => $this->checkEsterilizacion($mascota),
                'ultima_consulta' => null,
                'recomendaciones' => $this->getRecomendacionesSalud('sano')
            ];
        }

        $estado = $this->determinarEstadoSalud($ultimaConsulta->diagnostico);
        
        return [
            'estado' => $estado,
            'resumen' => $this->getResumenSalud($estado),
            'vacunado' => $this->checkVacunacion($mascota, $ultimaConsulta),
            'desparasitado' => $this->checkDesparasitacion($mascota, $ultimaConsulta),
            'esterilizado' => $this->checkEsterilizacion($mascota, $ultimaConsulta),
            'ultima_consulta' => $ultimaConsulta->fecha_consulta,
            'proxima_consulta' => $ultimaConsulta->proxima_consulta,
            'recomendaciones' => $this->getRecomendacionesSalud($estado),
            'peso_actual' => $ultimaConsulta->peso,
            'temperatura_actual' => $ultimaConsulta->temperatura
        ];
    }

    /**
     * Determinar estado de salud basado en diagnóstico (sin exponer detalles)
     */
    private function determinarEstadoSalud($diagnostico)
    {
        if (!$diagnostico) {
            return 'sano';
        }

        $diagnosticoLower = strtolower($diagnostico);
        
        $palabrasGrave = ['grave', 'urgente', 'emergencia', 'critico', 'critico', 'hospitalizacion'];
        $palabrasTratamiento = ['tratamiento', 'medicamento', 'seguimiento', 'control', 'receta', 'terapia'];

        foreach ($palabrasGrave as $palabra) {
            if (str_contains($diagnosticoLower, $palabra)) {
                return 'necesita_cuidado_especial';
            }
        }

        foreach ($palabrasTratamiento as $palabra) {
            if (str_contains($diagnosticoLower, $palabra)) {
                return 'en_tratamiento';
            }
        }

        return 'sano';
    }

    /**
     * Verificar estado de vacunación (mejorable con tabla de vacunas)
     */
    private function checkVacunacion($mascota, $ultimaConsulta = null)
    {
        // Lógica temporal - puedes mejorarla con una tabla de vacunas
        if ($ultimaConsulta) {
            $tratamiento = strtolower($ultimaConsulta->tratamiento ?? '');
            $diagnostico = strtolower($ultimaConsulta->diagnostico ?? '');
            
            $palabrasVacuna = ['vacuna', 'vacunación', 'vacunar', 'inmunización'];
            
            foreach ($palabrasVacuna as $palabra) {
                if (str_contains($tratamiento, $palabra) || str_contains($diagnostico, $palabra)) {
                    return true;
                }
            }
        }
        
        // Si no hay información, asumir no vacunado
        return false;
    }

    /**
     * Verificar estado de desparasitación
     */
    private function checkDesparasitacion($mascota, $ultimaConsulta = null)
    {
        if ($ultimaConsulta) {
            $tratamiento = strtolower($ultimaConsulta->tratamiento ?? '');
            $diagnostico = strtolower($ultimaConsulta->diagnostico ?? '');
            
            $palabrasDesparasitacion = ['desparasitar', 'desparasitación', 'antiparasitario', 'parásito'];
            
            foreach ($palabrasDesparasitacion as $palabra) {
                if (str_contains($tratamiento, $palabra) || str_contains($diagnostico, $palabra)) {
                    return true;
                }
            }
        }
        
        return false;
    }

    /**
     * Verificar estado de esterilización
     */
    private function checkEsterilizacion($mascota, $ultimaConsulta = null)
    {
        if ($ultimaConsulta) {
            $tratamiento = strtolower($ultimaConsulta->tratamiento ?? '');
            $diagnostico = strtolower($ultimaConsulta->diagnostico ?? '');
            
            $palabrasEsterilizacion = [
                'esterilizar', 'esterilización', 'castrar', 'castración',
                'ovariohisterectomía', 'orquiectomía', 'spay', 'neuter'
            ];
            
            foreach ($palabrasEsterilizacion as $palabra) {
                if (str_contains($tratamiento, $palabra) || str_contains($diagnostico, $palabra)) {
                    return true;
                }
            }
        }
        
        return false;
    }

    /**
     * Generar resumen de salud amigable para adoptante
     */
    private function getResumenSalud($estado)
    {
        $resumenes = [
            'sano' => 'Saludable y en buenas condiciones',
            'en_tratamiento' => 'En tratamiento médico rutinario - requiere seguimiento',
            'necesita_cuidado_especial' => 'Requiere atención y cuidados médicos especiales'
        ];
        
        return $resumenes[$estado] ?? 'Estado de salud en evaluación';
    }

    /**
     * Generar recomendaciones según estado de salud
     */
    private function getRecomendacionesSalud($estado)
    {
        $recomendaciones = [
            'sano' => [
                'Visita veterinaria anual para controles',
                'Alimentación balanceada y de calidad',
                'Ejercicio regular y actividad física',
                'Cuidado dental periódico'
            ],
            'en_tratamiento' => [
                'Seguir estrictamente el tratamiento indicado',
                'Controles veterinarios según programación',
                'Observar comportamiento y evolución',
                'Reportar cualquier cambio al veterinario'
            ],
            'necesita_cuidado_especial' => [
                'Atención veterinaria frecuente y especializada',
                'Administración puntual de medicamentos',
                'Ambiente tranquilo, seguro y sin estrés',
                'Alimentación específica según condición médica'
            ]
        ];
        
        return $recomendaciones[$estado] ?? [
            'Consulta regular con veterinario',
            'Observar comportamiento y alimentación',
            'Proporcionar ambiente adecuado'
        ];
    }

    // ==================== MÉTODOS PROTEGIDOS ====================

    /**
     * Listar todas las mascotas (solo personal autorizado)
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Mascota::with(['cuidador.persona', 'ultimaConsulta', 'solicitudActiva']);

        if ($user->isCuidador()) {
            $query->where('cuidador_id', $user->id);
        }

        if ($request->has('estado_adopcion')) {
            $query->whereHas('solicitudesAdopcion', function($q) use ($request) {
                $q->where('estado', $request->estado_adopcion);
            });
        }

        if ($request->has('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        $mascotas = $query->paginate(15);

        return response()->json([
            'mascotas' => $mascotas->items(),
            'pagination' => $mascotas
        ]);
    }

    
public function store(Request $request)
{
    // 1. VALIDACIÓN
    $validator = Validator::make($request->all(), [
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048', // 2MB máximo
        'nombre' => 'required|string|max:100',
        'raza' => 'required|string|max:100',
        'genero' => 'required|in:macho,hembra',
        'tipo' => 'required|in:perro,gato,ave,otro',
        'chip' => 'nullable|string|max:15|unique:mascotas,chip',
        'id_ubicacion' => 'required|exists:ubicaciones,id_ubicacion',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    // 2. MANEJO Y GUARDADO DEL ARCHIVO
    $fotoPath = null; 

    // Solo si el archivo es detectado (CLAVE: debe ser 'foto' en minúsculas)
    if ($request->hasFile('foto')) {
        // Almacena la imagen y obtiene la RUTA RELATIVA (ej: 'mascotas/hash.jpg')
        $fotoPath = $request->file('foto')->store('mascotas', 'public');
    }
    
    // 3. CREACIÓN DE LA MASCOTA
    // Obtenemos todos los datos y asignamos la foto/cuidador
    $data = $request->except(['foto', 'id_ubicacion']);
    $data['foto'] = $fotoPath; // Asigna la ruta relativa o null
    $data['cuidador_id'] = $request->user()->id; // Asigna el ID del usuario autenticado

    $mascota = Mascota::create($data);

    // 4. CREAR MOVIMIENTO DE INGRESO AUTOMÁTICO
    $mascota->movimientos()->create([
        'id_ubicacion' => $request->id_ubicacion,
        'observaciones' => 'Ingreso inicial del sistema',
        'fecha_movimiento' => now(),
        'tipo_movimiento' => 'ingreso',
        'registrado_por' => $request->user()->id,
    ]);

    // 5. RESPUESTA (El Accessor en el modelo convertirá 'foto' a la URL completa para el JSON)
    return response()->json([
        'message' => 'Mascota registrada exitosamente',
        'mascota' => $mascota->load(['cuidador.persona'])
    ], 201);
}



/**
 * Actualizar mascota (solo su cuidador o admin)
 */
public function update(Request $request, $id)
{
    $mascota = Mascota::findOrFail($id);

    if (!$request->user()->isAdmin() && $mascota->cuidador_id !== $request->user()->id) {
        return response()->json(['error' => 'No autorizado para editar esta mascota'], 403);
    }

    $validator = Validator::make($request->all(), [
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'nombre' => 'sometimes|string|max:100',
        'raza' => 'sometimes|string|max:100',
        'genero' => 'sometimes|in:macho,hembra',
        'tipo' => 'sometimes|in:perro,gato,ave,otro',
        'chip' => 'sometimes|nullable|string|max:15|unique:mascotas,chip,' . $id . ',id_mascota',
        'id_ubicacion' => 'sometimes|exists:ubicaciones,id_ubicacion',
        'remove_foto' => 'sometimes|boolean',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $data = $request->except('remove_foto');

    // Remover imagen
    if ($request->boolean('remove_foto')) {

        if ($mascota->foto) {
            $oldFotoPath = str_replace('/storage/', '', $mascota->foto);
            Storage::disk('public')->delete($oldFotoPath);
        }

        $data['foto'] = null;
    }

    // Subir imagen nueva
    elseif ($request->hasFile('foto')) {

        if ($mascota->foto) {
            $oldFotoPath = str_replace('/storage/', '', $mascota->foto);
            Storage::disk('public')->delete($oldFotoPath);
        }

        $fotoPath = $request->file('foto')->store('mascotas', 'public');
        $data['foto'] = Storage::url($fotoPath);
    }

    // Si no envía nada sobre foto, no tocar ese campo
    else {
        unset($data['foto']);
    }

    $mascota->update($data);

    return response()->json([
        'message' => 'Mascota actualizada exitosamente',
        'mascota' => $mascota->load(['cuidador.persona'])
    ]);
}

    
    /**
     * Eliminar mascota (solo admin o el cuidador propietario)
     */
    public function destroy(Request $request, $id)
    {
        $mascota = Mascota::findOrFail($id);

        // Solo admin o el cuidador propietario pueden eliminar
        if (!$request->user()->isAdmin() && $mascota->cuidador_id !== $request->user()->id) {
            return response()->json(['error' => 'No autorizado para eliminar esta mascota'], 403);
        }

        // No se puede eliminar si tiene solicitudes pendientes
        if ($mascota->solicitudesAdopcion()->where('estado', 'pendiente')->exists()) {
            return response()->json([
                'error' => 'No se puede eliminar mascota con solicitudes pendientes'
            ], 422);
        }

        $mascota->delete();

        return response()->json([
            'message' => 'Mascota eliminada exitosamente'
        ]);
    }

    /**
     * Obtener historial completo de una mascota (para cuidadores/admin)
     */
    public function historial($id)
    {
        $mascota = Mascota::with([
            'consultasMedicas.veterinario.persona',
            'movimientos.registradoPor.persona',
            'solicitudesAdopcion.adoptante.persona',
        ])->findOrFail($id);

        return response()->json([
            'mascota' => $mascota,
            'historial' => [
                'consultas' => $mascota->consultasMedicas,
                'movimientos' => $mascota->movimientos,
                'solicitudes' => $mascota->solicitudesAdopcion,
            ]
        ]);
    }
}