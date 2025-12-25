<?php
// app/Models/ConsultaMedica.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultaMedica extends Model
{
    use HasFactory;

    protected $table = 'consultas_medicas';
    protected $primaryKey = 'id_consulta';

    protected $fillable = [
        'mascota_id',
        'veterinario_id',
        'diagnostico',
        'tratamiento',
        'medicamentos_recetados',
        'observaciones',
        'peso',
        'temperatura',
        'fecha_consulta',
        'proxima_consulta'
    ];

    protected $casts = [
        'fecha_consulta' => 'date',
        'proxima_consulta' => 'date',
        'peso' => 'decimal:2',
        'temperatura' => 'decimal:2',
    ];

    // ==================== RELACIONES ====================

    public function mascota()
    {
        return $this->belongsTo(Mascota::class, 'mascota_id');
    }

    public function veterinario()
    {
        return $this->belongsTo(User::class, 'veterinario_id');
    }

    // ==================== SCOPES ====================

    public function scopeRecientes($query, $dias = 30)
    {
        return $query->where('fecha_consulta', '>=', now()->subDays($dias));
    }

    public function scopePorVeterinario($query, $veterinarioId)
    {
        return $query->where('veterinario_id', $veterinarioId);
    }

    public function scopeConProximaConsulta($query)
    {
        return $query->whereNotNull('proxima_consulta')
                    ->where('proxima_consulta', '>=', now());
    }

    // ==================== ACCESORES ====================

    public function getRequiereSeguimientoAttribute()
    {
        return !empty($this->proxima_consulta) && 
               $this->proxima_consulta->gt(now());
    }

    public function getEsUrgenteAttribute()
    {
        return str_contains(strtolower($this->diagnostico), ['urgente', 'grave', 'emergencia']);
    }

    public function getResumenDiagnosticoAttribute()
    {
        return strlen($this->diagnostico) > 100 
            ? substr($this->diagnostico, 0, 100) . '...' 
            : $this->diagnostico;
    }
}