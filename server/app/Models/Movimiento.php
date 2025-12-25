<?php
// app/Models/Movimiento.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    use HasFactory;

    protected $table = 'movimientos';
    protected $primaryKey = 'id_movimiento';

    protected $fillable = [
        'mascota_id',
        'id_ubicacion', // ← Cambiado de 'ubicacion'
        'observaciones',
        'fecha_movimiento',
        'tipo_movimiento',
        'registrado_por'
    ];

    protected $casts = [
        'fecha_movimiento' => 'datetime',
    ];

    // ==================== RELACIONES ACTUALIZADAS ====================

    public function mascota()
    {
        return $this->belongsTo(Mascota::class, 'mascota_id', 'id_mascota');
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    // NUEVA RELACIÓN: Movimiento pertenece a una Ubicación
    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class, 'id_ubicacion', 'id_ubicacion');
    }

    // ==================== SCOPES ACTUALIZADOS ====================

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo_movimiento', $tipo);
    }

    public function scopeRecientes($query, $dias = 7)
    {
        return $query->where('fecha_movimiento', '>=', now()->subDays($dias));
    }

    public function scopePorUbicacion($query, $ubicacionId)
    {
        return $query->where('id_ubicacion', $ubicacionId);
    }

    public function scopePorMascota($query, $mascotaId)
    {
        return $query->where('mascota_id', $mascotaId);
    }

    public function scopePorRegistrador($query, $userId)
    {
        return $query->where('registrado_por', $userId);
    }

    public function scopeIngresos($query)
    {
        return $query->where('tipo_movimiento', 'ingreso');
    }

    public function scopeTraslados($query)
    {
        return $query->where('tipo_movimiento', 'traslado');
    }

    public function scopeSalidas($query)
    {
        return $query->where('tipo_movimiento', 'salida');
    }

    public function scopePorRangoFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha_movimiento', [$fechaInicio, $fechaFin]);
    }

    // ==================== ACCESORES ACTUALIZADOS ====================

    public function getTipoFormateadoAttribute()
    {
        $tipos = [
            'ingreso' => 'Ingreso',
            'traslado' => 'Traslado',
            'salida' => 'Salida',
            'retorno' => 'Retorno',
            'cuarentena' => 'Cuarentena',
            'adopcion' => 'Para Adopción'
        ];

        return $tipos[$this->tipo_movimiento] ?? ucfirst($this->tipo_movimiento);
    }

    public function getEsRecienteAttribute()
    {
        return $this->fecha_movimiento->gt(now()->subDay());
    }

    public function getEsHoyAttribute()
    {
        return $this->fecha_movimiento->isToday();
    }

    public function getTieneObservacionesAttribute()
    {
        return !empty(trim($this->observaciones));
    }

    public function getEsIngresoAttribute()
    {
        return $this->tipo_movimiento === 'ingreso';
    }

    public function getEsTrasladoAttribute()
    {
        return $this->tipo_movimiento === 'traslado';
    }

    public function getEsSalidaAttribute()
    {
        return $this->tipo_movimiento === 'salida';
    }

    public function getHorasDesdeMovimientoAttribute()
    {
        return $this->fecha_movimiento->diffInHours(now());
    }

    public function getResumenObservacionesAttribute()
    {
        if (empty($this->observaciones)) {
            return 'Sin observaciones';
        }

        return strlen($this->observaciones) > 60 
            ? substr($this->observaciones, 0, 60) . '...' 
            : $this->observaciones;
    }

    // NUEVO ACCESOR: Obtener nombre de la ubicación
    public function getNombreUbicacionAttribute()
    {
        return $this->ubicacion ? $this->ubicacion->nombre_recinto : 'Ubicación no especificada';
    }

    public function getTipoUbicacionAttribute()
    {
        return $this->ubicacion ? $this->ubicacion->tipo_formateado : 'No especificado';
    }

    // ==================== MÉTODOS ACTUALIZADOS ====================

    /**
     * Verificar si el movimiento es válido según reglas de negocio
     */
    public function esMovimientoValido()
    {
        // Verificar que la ubicación destino tenga capacidad
        if ($this->ubicacion && $this->ubicacion->esta_llena && $this->tipo_movimiento !== 'salida') {
            return false;
        }

        // Un animal no puede ser trasladado si está en cuarentena
        if ($this->tipo_movimiento === 'traslado') {
            $movimientosRecientes = $this->mascota->movimientos()
                ->where('tipo_movimiento', 'cuarentena')
                ->where('fecha_movimiento', '>=', now()->subDays(14))
                ->exists();
            
            return !$movimientosRecientes;
        }

        return true;
    }

    /**
     * Obtener el movimiento anterior de la misma mascota
     */
    public function movimientoAnterior()
    {
        return $this->mascota->movimientos()
            ->where('fecha_movimiento', '<', $this->fecha_movimiento)
            ->latest('fecha_movimiento')
            ->first();
    }

    /**
     * Obtener ubicación anterior
     */
    public function getUbicacionAnteriorAttribute()
    {
        $anterior = $this->movimientoAnterior();
        return $anterior ? $anterior->nombre_ubicacion : 'Sin ubicación previa';
    }

    /**
     * Crear un movimiento de retorno automáticamente
     */
    public function crearMovimientoRetorno($observaciones = null)
    {
        if ($this->tipo_movimiento !== 'salida') {
            return null;
        }

        // Obtener la ubicación anterior para el retorno
        $ubicacionAnterior = $this->movimientoAnterior()->id_ubicacion;

        return Movimiento::create([
            'mascota_id' => $this->mascota_id,
            'id_ubicacion' => $ubicacionAnterior,
            'observaciones' => $observaciones ?? "Retorno de: {$this->observaciones}",
            'fecha_movimiento' => now(),
            'tipo_movimiento' => 'retorno',
            'registrado_por' => auth()->id()
        ]);
    }

    /**
     * Obtener resumen del movimiento para reportes
     */
    public function getResumenMovimientoAttribute()
    {
        return [
            'id_movimiento' => $this->id_movimiento,
            'fecha' => $this->fecha_movimiento->format('d/m/Y H:i'),
            'mascota' => $this->mascota->nombre,
            'tipo' => $this->tipo_formateado,
            'ubicacion' => $this->nombre_ubicacion,
            'tipo_ubicacion' => $this->tipo_ubicacion,
            'registrado_por' => $this->registradoPor->nombre_completo,
            'observaciones' => $this->resumen_observaciones,
            'es_reciente' => $this->es_reciente ? 'Sí' : 'No'
        ];
    }

    /**
     * Verificar si este movimiento cambió la ubicación
     */
    public function getCambioUbicacionAttribute()
    {
        $anterior = $this->movimientoAnterior();
        
        if (!$anterior) {
            return true; // Es el primer movimiento
        }

        return $anterior->id_ubicacion !== $this->id_ubicacion;
    }

    /**
     * Actualizar la ocupación de las ubicaciones involucradas
     */
    public function actualizarOcupaciones()
    {
        $movimientoAnterior = $this->movimientoAnterior();
        
        // Decrementar ocupación en ubicación anterior (si existe y no es salida)
        if ($movimientoAnterior && $this->tipo_movimiento !== 'ingreso') {
            $ubicacionAnterior = Ubicacion::find($movimientoAnterior->id_ubicacion);
            if ($ubicacionAnterior) {
                $ubicacionAnterior->decrementarOcupacion();
            }
        }

        // Incrementar ocupación en ubicación actual (si no es salida)
        if ($this->tipo_movimiento !== 'salida') {
            $this->ubicacion->incrementarOcupacion();
        }
    }
}