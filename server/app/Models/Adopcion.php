<?php
// app/Models/Adopcion.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adopcion extends Model
{
    use HasFactory;

    protected $table = 'adopciones';
    protected $primaryKey = 'id_adopcion';

    protected $fillable = [
        'solicitud_id',
        'fecha_adopcion',
        'condiciones_adopcion',
        'acuerdos_seguimiento',
        'estado_seguimiento',
        'contrato_path',
        'contrato_firmado',
        'realizado_por'
    ];

    protected $casts = [
        'fecha_adopcion' => 'date',
        'contrato_firmado' => 'boolean',
    ];

    // ==================== RELACIONES ====================

    public function solicitud()
    {
        return $this->belongsTo(SolicitudAdopcion::class, 'solicitud_id', 'id_solicitud');
    }

    public function realizadoPor()
    {
        return $this->belongsTo(User::class, 'realizado_por');
    }

    // Relación directa con mascota a través de solicitud
    public function mascota()
    {
        return $this->hasOneThrough(
            Mascota::class,
            SolicitudAdopcion::class,
            'id_solicitud', // FK en solicitudes_adopcion
            'id_mascota', // FK en mascotas
            'solicitud_id', // Local key en adopciones
            'mascota_id' // Local key en solicitudes_adopcion
        );
    }

    // Relación directa con adoptante a través de solicitud
    public function adoptante()
    {
        return $this->hasOneThrough(
            User::class,
            SolicitudAdopcion::class,
            'id_solicitud', // FK en solicitudes_adopcion
            'id', // FK en users
            'solicitud_id', // Local key en adopciones
            'adoptante_id' // Local key en solicitudes_adopcion
        );
    }

    // ==================== SCOPES ====================

    public function scopePendientesSeguimiento($query)
    {
        return $query->where('estado_seguimiento', 'pendiente');
    }

    public function scopeSeguimientoRealizado($query)
    {
        return $query->where('estado_seguimiento', 'realizado');
    }

    public function scopeSeguimientoCancelado($query)
    {
        return $query->where('estado_seguimiento', 'cancelado');
    }

    public function scopeConContratoFirmado($query)
    {
        return $query->where('contrato_firmado', true);
    }

    public function scopeSinContratoFirmado($query)
    {
        return $query->where('contrato_firmado', false);
    }

    public function scopeRealizadasEsteMes($query)
    {
        return $query->whereYear('fecha_adopcion', now()->year)
                    ->whereMonth('fecha_adopcion', now()->month);
    }

    public function scopeRealizadasEsteAnio($query)
    {
        return $query->whereYear('fecha_adopcion', now()->year);
    }

    // ==================== ACCESORES ====================

    public function getTiempoDesdeAdopcionAttribute()
    {
        return $this->fecha_adopcion->diffInDays(now());
    }

    public function getRequiereSeguimientoAttribute()
    {
        return $this->estado_seguimiento === 'pendiente' && 
               $this->fecha_adopcion->diffInDays(now()) <= 30;
    }

    public function getSeguimientoAtrasadoAttribute()
    {
        return $this->estado_seguimiento === 'pendiente' && 
               $this->fecha_adopcion->diffInDays(now()) > 30;
    }

    public function getEstadoSeguimientoFormateadoAttribute()
    {
        $estados = [
            'pendiente' => 'Pendiente',
            'realizado' => 'Realizado',
            'cancelado' => 'Cancelado'
        ];

        return $estados[$this->estado_seguimiento] ?? $this->estado_seguimiento;
    }

    public function getTieneContratoAttribute()
    {
        return !is_null($this->contrato_path);
    }

    public function getEsRecienteAttribute()
    {
        return $this->fecha_adopcion->gt(now()->subDays(7));
    }

    // ==================== MÉTODOS ====================

    /**
     * Marcar seguimiento como realizado
     */
    public function marcarSeguimientoRealizado()
    {
        $this->update(['estado_seguimiento' => 'realizado']);
        return $this;
    }

    /**
     * Marcar seguimiento como cancelado
     */
    public function marcarSeguimientoCancelado()
    {
        $this->update(['estado_seguimiento' => 'cancelado']);
        return $this;
    }

    /**
     * Firmar contrato digitalmente
     */
    public function firmarContrato($rutaContrato = null)
    {
        $updates = ['contrato_firmado' => true];
        
        if ($rutaContrato) {
            $updates['contrato_path'] = $rutaContrato;
        }

        $this->update($updates);
        return $this;
    }

    /**
     * Obtener resumen de la adopción
     */
    public function getResumenAttribute()
    {
        $mascota = $this->mascota;
        $adoptante = $this->adoptante;

        return [
            'id_adopcion' => $this->id_adopcion,
            'fecha' => $this->fecha_adopcion->format('d/m/Y'),
            'mascota' => $mascota ? $mascota->nombre : 'N/A',
            'adoptante' => $adoptante ? $adoptante->nombre_completo : 'N/A',
            'estado_seguimiento' => $this->estado_seguimiento_formateado,
            'contrato_firmado' => $this->contrato_firmado ? 'Sí' : 'No'
        ];
    }
}