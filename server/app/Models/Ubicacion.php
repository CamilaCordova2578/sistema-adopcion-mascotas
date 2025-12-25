<?php
// app/Models/Ubicacion.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    use HasFactory;

    protected $table = 'ubicaciones';
    protected $primaryKey = 'id_ubicacion';

    protected $fillable = [
        'nombre_recinto',
        'tipo_ubicacion',
        'capacidad',
        'ocupacion_actual',
        'disponible',
        'descripcion',
        'encargado_id'
    ];

    protected $casts = [
        'disponible' => 'boolean',
        'capacidad' => 'integer',
        'ocupacion_actual' => 'integer',
    ];

    // ==================== RELACIONES ====================

    // Relación con el encargado (User)
    public function encargado()
    {
        return $this->belongsTo(User::class, 'encargado_id');
    }

    // Relación con mascotas actualmente en esta ubicación
    public function mascotas()
    {
        return $this->hasMany(Mascota::class, 'ubicacion_actual_id');
    }

    // Relación con movimientos que referencian esta ubicación
    public function movimientos()
    {
        return $this->hasMany(Movimiento::class, 'id_ubicacion');
    }

    // ==================== SCOPES ====================

    public function scopeDisponibles($query)
    {
        return $query->where('disponible', true)
                    ->whereRaw('ocupacion_actual < capacidad');
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo_ubicacion', $tipo);
    }

    public function scopeConCapacidad($query)
    {
        return $query->whereRaw('ocupacion_actual < capacidad');
    }

    public function scopePorEncargado($query, $encargadoId)
    {
        return $query->where('encargado_id', $encargadoId);
    }

    // ==================== ACCESORES ====================

    public function getCapacidadDisponibleAttribute()
    {
        return $this->capacidad - $this->ocupacion_actual;
    }

    public function getEstaLlenaAttribute()
    {
        return $this->ocupacion_actual >= $this->capacidad;
    }

    public function getTieneEspacioAttribute()
    {
        return $this->ocupacion_actual < $this->capacidad;
    }

    public function getPorcentajeOcupacionAttribute()
    {
        if ($this->capacidad == 0) return 0;
        return round(($this->ocupacion_actual / $this->capacidad) * 100, 2);
    }

    public function getTipoFormateadoAttribute()
    {
        $tipos = [
            'cuarentena' => 'Cuarentena',
            'adopcion' => 'Área de Adopción',
            'enfermeria' => 'Enfermería',
            'socializacion' => 'Socialización',
            'ejercicio' => 'Área de Ejercicio',
            'descanso' => 'Área de Descanso',
            'otro' => 'Otro'
        ];

        return $tipos[$this->tipo_ubicacion] ?? $this->tipo_ubicacion;
    }

    public function getEstadoAttribute()
    {
        if (!$this->disponible) {
            return 'no_disponible';
        }

        if ($this->esta_llena) {
            return 'llena';
        }

        if ($this->ocupacion_actual > 0) {
            return 'parcialmente_ocupada';
        }

        return 'disponible';
    }

    public function getEstadoFormateadoAttribute()
    {
        $estados = [
            'no_disponible' => 'No Disponible',
            'llena' => 'Llena',
            'parcialmente_ocupada' => 'Parcialmente Ocupada',
            'disponible' => 'Disponible'
        ];

        return $estados[$this->estado] ?? $this->estado;
    }

    // ==================== MÉTODOS ====================

    /**
     * Incrementar la ocupación
     */
    public function incrementarOcupacion()
    {
        if ($this->tiene_espacio) {
            $this->increment('ocupacion_actual');
            $this->actualizarDisponibilidad();
            return true;
        }
        return false;
    }

    /**
     * Decrementar la ocupación
     */
    public function decrementarOcupacion()
    {
        if ($this->ocupacion_actual > 0) {
            $this->decrement('ocupacion_actual');
            $this->actualizarDisponibilidad();
            return true;
        }
        return false;
    }

    /**
     * Actualizar disponibilidad automáticamente
     */
    public function actualizarDisponibilidad()
    {
        $this->update([
            'disponible' => $this->tiene_espacio
        ]);
    }

    /**
     * Obtener estadísticas de la ubicación
     */
    public function getEstadisticasAttribute()
    {
        return [
            'id_ubicacion' => $this->id_ubicacion,
            'nombre_recinto' => $this->nombre_recinto,
            'tipo' => $this->tipo_formateado,
            'capacidad_total' => $this->capacidad,
            'ocupacion_actual' => $this->ocupacion_actual,
            'capacidad_disponible' => $this->capacidad_disponible,
            'porcentaje_ocupacion' => $this->porcentaje_ocupacion,
            'estado' => $this->estado_formateado,
            'encargado' => $this->encargado->nombre_completo ?? 'Sin encargado'
        ];
    }
}