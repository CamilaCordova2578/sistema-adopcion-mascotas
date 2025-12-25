<?php
// app/Models/SolicitudAdopcion.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudAdopcion extends Model
{
    use HasFactory;

    protected $table = 'solicitudes_adopcion';
    protected $primaryKey = 'id_solicitud';

    protected $fillable = [
        'adoptante_id',
        'mascota_id',
        'motivo_adopcion',
        'estado',
        'fecha_solicitud',
        'experiencia_mascotas',
        'vivienda',
        'otros_animales'
    ];

    protected $casts = [
        'fecha_solicitud' => 'date',
        'otros_animales' => 'boolean',
    ];

    // ==================== RELACIONES ====================

    public function adoptante()
    {
        return $this->belongsTo(User::class, 'adoptante_id');
    }

    public function mascota()
    {
        return $this->belongsTo(Mascota::class, 'mascota_id', 'id_mascota');
    }

    public function adopcion()
    {
        return $this->hasOne(Adopcion::class, 'solicitud_id', 'id_solicitud');
    }

    // ==================== SCOPES ====================

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeAprobadas($query)
    {
        return $query->where('estado', 'aprobada');
    }

    public function scopeRechazadas($query)
    {
        return $query->where('estado', 'rechazada');
    }

    public function scopePorAdoptante($query, $userId)
    {
        return $query->where('adoptante_id', $userId);
    }

    public function scopePorMascota($query, $mascotaId)
    {
        return $query->where('mascota_id', $mascotaId);
    }

    public function scopeRecientes($query, $dias = 30)
    {
        return $query->where('fecha_solicitud', '>=', now()->subDays($dias));
    }

    public function scopeConExperiencia($query)
    {
        return $query->whereNotNull('experiencia_mascotas')
                    ->where('experiencia_mascotas', '!=', '');
    }

    public function scopeConViviendaAdecuada($query)
    {
        return $query->whereIn('vivienda', ['casa', 'casa_con_patio', 'departamento_amplio']);
    }

    // ==================== ACCESORES ====================

    public function getPuedeSerAprobadaAttribute()
    {
        return $this->estado === 'pendiente' && 
               $this->mascota->estado_adopcion === 'disponible';
    }

    public function getPuedeSerRechazadaAttribute()
    {
        return $this->estado === 'pendiente';
    }

    public function getTiempoPendienteAttribute()
    {
        return $this->fecha_solicitud->diffInDays(now());
    }

    public function getEsRecienteAttribute()
    {
        return $this->fecha_solicitud->gt(now()->subDays(3));
    }

    public function getEstadoFormateadoAttribute()
    {
        $estados = [
            'pendiente' => 'Pendiente',
            'aprobada' => 'Aprobada',
            'rechazada' => 'Rechazada'
        ];

        return $estados[$this->estado] ?? $this->estado;
    }

    public function getViviendaFormateadaAttribute()
    {
        $viviendas = [
            'casa' => 'Casa',
            'casa_con_patio' => 'Casa con Patio',
            'departamento' => 'Departamento',
            'departamento_amplio' => 'Departamento Amplio',
            'otro' => 'Otro'
        ];

        return $viviendas[$this->vivienda] ?? $this->vivienda;
    }

    public function getTieneExperienciaAttribute()
    {
        return !empty(trim($this->experiencia_mascotas));
    }

    public function getResumenMotivoAttribute()
    {
        return strlen($this->motivo_adopcion) > 100 
            ? substr($this->motivo_adopcion, 0, 100) . '...' 
            : $this->motivo_adopcion;
    }

    // ==================== MÉTODOS ====================

    /**
     * Aprobar la solicitud de adopción
     */
    public function aprobar()
    {
        $this->update(['estado' => 'aprobada']);
        
        // Actualizar estado de la mascota
        $this->mascota; // Esto activará el accesor que calcula el estado
        
        return $this;
    }

    /**
     * Rechazar la solicitud de adopción
     */
    public function rechazar()
    {
        $this->update(['estado' => 'rechazada']);
        return $this;
    }

    /**
     * Verificar si la solicitud puede crear una adopción
     */
    public function puedeCrearAdopcion()
    {
        return $this->estado === 'aprobada' && !$this->adopcion;
    }

    /**
     * Crear registro de adopción a partir de esta solicitud aprobada
     */
    public function crearAdopcion($datosAdopcion = [])
    {
        if (!$this->puedeCrearAdopcion()) {
            return null;
        }

        return Adopcion::create(array_merge([
            'solicitud_id' => $this->id_solicitud,
            'fecha_adopcion' => now(),
            'realizado_por' => auth()->id(),
        ], $datosAdopcion));
    }

    /**
     * Obtener información del perfil del adoptante
     */
    public function getPerfilAdoptanteAttribute()
    {
        return [
            'experiencia' => $this->tiene_experiencia ? 'Con experiencia' : 'Sin experiencia',
            'vivienda' => $this->vivienda_formateada,
            'otros_animales' => $this->otros_animales ? 'Sí' : 'No',
            'motivo' => $this->resumen_motivo
        ];
    }

    /**
     * Validar si el adoptante es apto según criterios básicos
     */
    public function getEsAdoptanteAptoAttribute()
    {
        // Criterios básicos de aptitud
        $criterios = [
            'tiene_experiencia' => $this->tiene_experiencia,
            'vivienda_adecuada' => in_array($this->vivienda, ['casa', 'casa_con_patio', 'departamento_amplio']),
            'motivo_valido' => !empty(trim($this->motivo_adopcion))
        ];

        return count(array_filter($criterios)) >= 2; // Al menos 2 de 3 criterios
    }
}