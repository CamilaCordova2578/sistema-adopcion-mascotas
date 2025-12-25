<?php
// app/Models/Mascota.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Mascota extends Model
{
    use HasFactory;

    protected $table = 'mascotas';
    protected $primaryKey = 'id_mascota';

    protected $fillable = [
        'nombre', 'raza', 'genero', 'tipo', 'chip', 'cuidador_id', 'foto'
    ];

    // ==================== RELACIONES PRINCIPALES ====================

    public function cuidador()
    {
        return $this->belongsTo(User::class, 'cuidador_id');
    }

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class, 'mascota_id', 'id_mascota');
    }

    public function consultasMedicas()
    {
        return $this->hasMany(ConsultaMedica::class, 'mascota_id', 'id_mascota');
    }

    public function solicitudesAdopcion()
    {
        return $this->hasMany(SolicitudAdopcion::class, 'mascota_id', 'id_mascota');
    }

    

    // ==================== RELACIONES DERIVADAS ====================

    // CORREGIDO: Especificar la clave primaria correcta
    public function ultimaConsulta()
    {
        return $this->hasOne(ConsultaMedica::class, 'mascota_id', 'id_mascota')
                    ->latestOfMany('id_consulta'); // ← Especificar la columna
    }

    // CORREGIDO: Especificar la clave primaria correcta
    public function ultimoMovimiento()
    {
        return $this->hasOne(Movimiento::class, 'mascota_id', 'id_mascota')
                    ->latestOfMany('id_movimiento'); // ← Especificar la columna
    }

    public function solicitudActiva()
    {
        return $this->hasOne(SolicitudAdopcion::class, 'mascota_id', 'id_mascota')
                    ->where('estado', 'pendiente');
    }

    public function adopcion()
    {
        return $this->hasOneThrough(
            Adopcion::class,
            SolicitudAdopcion::class,
            'mascota_id', // FK en solicitudes_adopcion
            'solicitud_id', // FK en adopciones
            'id_mascota', // PK en mascotas
            'id_solicitud' // PK en solicitudes_adopcion
        )->where('solicitudes_adopcion.estado', 'aprobada');
    }

    // ==================== SCOPES ====================

    public function scopeDisponibles($query)
    {
        return $query->whereDoesntHave('solicitudesAdopcion', function($q) {
            $q->where('estado', 'aprobada');
        });
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorGenero($query, $genero)
    {
        return $query->where('genero', $genero);
    }

    public function scopeConChip($query)
    {
        return $query->whereNotNull('chip');
    }

    public function scopeSinChip($query)
    {
        return $query->whereNull('chip');
    }

    public function scopePorCuidador($query, $cuidadorId)
    {
        return $query->where('cuidador_id', $cuidadorId);
    }


    // En app/Models/Mascota.php, dentro de la sección SCOPES:

    // app/Models/Mascota.php

    public function scopeAdoptables($query)
    {
        // 1. FILTRO DE ADOPCIÓN (Sin cambios)
        $query->whereDoesntHave('solicitudesAdopcion', function($q) {
            $q->whereIn('estado', ['aprobada', 'pendiente']);
        });
        
        // 2. FILTRO DE SALUD (MODIFICADO para usar ILIKE)
        $palabrasProblema = ['grave', 'urgente', 'emergencia', 'critico', 'hospitalizacion', 'tratamiento', 'medicamento', 'seguimiento', 'receta'];
        
        $query->whereDoesntHave('consultasMedicas', function ($q) use ($palabrasProblema) {
            // Obtenemos la consulta más reciente para cada mascota
            $latestConsultas = $q->select(DB::raw('MAX(id_consulta)'))
                ->groupBy('mascota_id');
            
            $q->whereIn('id_consulta', $latestConsultas) 
            ->where(function ($query) use ($palabrasProblema) {
                
                // Aquí usamos ILIKE
                foreach ($palabrasProblema as $palabra) {
                    $query->orWhere('diagnostico', 'ilike', '%' . $palabra . '%');
                }
            });
        });

        return $query;
    }
    // ==================== ACCESORES ====================

    /**
     * Accesor para el campo `foto`.
     * Devuelve siempre una URL absoluta apuntando al servidor donde está el backend.
     * - Si el valor ya es una URL absoluta, se devuelve tal cual.
     * - Si es una ruta relativa almacenada (ej. 'mascotas/archivo.jpg'),
     *   se genera la URL pública y se prefija con `config('app.url')`.
     * - Si no hay valor, devuelve `null`.
     */
    public function getFotoAttribute($value)
    {
        if (!$value) {
            return null;
        }

        // Si el valor almacenado ya es una URL absoluta (ej. 'https://...'), devolverla tal cual
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        // Genera la URL pública a partir de la ruta almacenada (ej: '/storage/mascotas/archivo.jpg')
        $storageUrl = Storage::url($value);

        // Si Storage::url devolviera ya una URL absoluta, devolverla
        if (filter_var($storageUrl, FILTER_VALIDATE_URL)) {
            return $storageUrl;
        }

        // Si es una ruta relativa (comienza con '/'), prefijarla con APP URL
        $appUrl = rtrim(config('app.url') ?? '', '/');
        if ($appUrl) {
            return $appUrl . (strpos($storageUrl, '/') === 0 ? $storageUrl : '/' . $storageUrl);
        }

        // Fallback: devolver la ruta generada por Storage
        return $storageUrl;
    }

    public function getEstadoAdopcionAttribute()
    {
        if ($this->adopcion()->exists()) {
            return 'adoptado';
        }

        if ($this->solicitudesAdopcion()->where('estado', 'pendiente')->exists()) {
            return 'en_proceso';
        }

        return 'disponible';
    }

   public function getEstadoSaludAttribute()
{
    try {
        $ultimaConsulta = $this->ultimaConsulta;
        
        // Si no hay consultas, asumir sano
        if (!$ultimaConsulta || !isset($ultimaConsulta->diagnostico)) {
            return 'sano';
        }

        $diagnostico = strtolower(trim($ultimaConsulta->diagnostico));
        
        // Si el diagnóstico está vacío
        if (empty($diagnostico)) {
            return 'sano';
        }

        // Palabras clave para cada estado
        $palabrasGrave = ['grave', 'urgente', 'emergencia', 'critico', 'hospitalizacion'];
        $palabrasTratamiento = ['tratamiento', 'medicamento', 'seguimiento', 'control', 'receta'];
        
        // Verificar estado grave
        foreach ($palabrasGrave as $palabra) {
            if (str_contains($diagnostico, $palabra)) {
                return 'enfermo';
            }
        }
        
        // Verificar estado en tratamiento
        foreach ($palabrasTratamiento as $palabra) {
            if (str_contains($diagnostico, $palabra)) {
                return 'en_tratamiento';
            }
        }
        
        return 'sano';
        
    } catch (\Exception $e) {
        // En caso de error, retornar estado por defecto
        return 'sano';
    }
}

    

    public function getEsAdoptableAttribute()
    {
        return $this->estado_adopcion === 'disponible' && 
               $this->estado_salud === 'sano';
    }

    public function getTieneSolicitudesPendientesAttribute()
    {
        return $this->solicitudesAdopcion()->where('estado', 'pendiente')->exists();
    }

    public function getTieneChipAttribute()
    {
        return !is_null($this->chip);
    }

    public function getTipoFormateadoAttribute()
    {
        return ucfirst($this->tipo);
    }

    public function getGeneroFormateadoAttribute()
    {
        return ucfirst($this->genero);
    }

    public function getEstadoAdopcionFormateadoAttribute()
    {
        $estados = [
            'disponible' => 'Disponible',
            'en_proceso' => 'En Proceso',
            'adoptado' => 'Adoptado'
        ];

        return $estados[$this->estado_adopcion] ?? $this->estado_adopcion;
    }

    public function getEstadoSaludFormateadoAttribute()
    {
        $estados = [
            'sano' => 'Sano',
            'enfermo' => 'Enfermo',
            'en_tratamiento' => 'En Tratamiento'
        ];

        return $estados[$this->estado_salud] ?? $this->estado_salud;
    }

    // ==================== MUTADORES ====================

    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = ucwords(strtolower($value));
    }

    public function setRazaAttribute($value)
    {
        $this->attributes['raza'] = ucwords(strtolower($value));
    }

    public function setChipAttribute($value)
    {
        $this->attributes['chip'] = $value ? strtoupper($value) : null;
    }
}