<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'persona_id',
        'email', 
        'password',
    ];

    protected $hidden = [
        'password', 
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ==================== RELACIONES PRINCIPALES ====================

    // Relación con Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    // Relación muchos a muchos con Roles
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user')
                    ->withTimestamps();
    }

    // ==================== RELACIONES COMO CUIDADOR ====================

    public function mascotasCuidados()
    {
        return $this->hasMany(Mascota::class, 'cuidador_id');
    }

    public function movimientosRegistrados()
    {
        return $this->hasMany(Movimiento::class, 'registrado_por');
    }

    public function solicitudesRevisadas()
    {
        return $this->hasMany(SolicitudAdopcion::class, 'revisado_por');
    }

    public function adopcionesRealizadas()
    {
        return $this->hasMany(Adopcion::class, 'realizado_por');
    }

    // ==================== RELACIONES COMO VETERINARIO ====================

    public function consultasMedicas()
    {
        return $this->hasMany(ConsultaMedica::class, 'veterinario_id');
    }

    public function vacunasAplicadas()
    {
        return $this->hasMany(Vacuna::class, 'aplicada_por');
    }

    // ==================== RELACIONES COMO ADOPTANTE ====================

    public function solicitudesAdopcion()
    {
        return $this->hasMany(SolicitudAdopcion::class, 'adoptante_id');
    }

    // ==================== MÉTODOS DE ROLES ====================

    public function hasRole($role)
    {
        if (is_string($role)) {
            return $this->roles->contains('name', $role);
        }

        return $role->intersect($this->roles)->count();
    }

    public function hasAnyRole($roles)
    {
        if (is_array($roles)) {
            foreach ($roles as $role) {
                if ($this->hasRole($role)) {
                    return true;
                }
            }
            return false;
        }

        return $this->hasRole($roles);
    }

    // Métodos específicos de rol
    public function isCuidador()
    {
        return $this->hasRole('cuidador');
    }

    public function isVeterinario()
    {
        return $this->hasRole('veterinario');
    }

    public function isAdoptante()
    {
        return $this->hasRole('adoptante');
    }

    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    // Asignar rol
    public function assignRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }

        return $this->roles()->syncWithoutDetaching([$role->id]);
    }

    // Remover rol
    public function removeRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->firstOrFail();
        }

        return $this->roles()->detach($role->id);
    }

    // ==================== ACCESORES ====================

    public function getNombreCompletoAttribute()
    {
        return $this->persona ? $this->persona->nombre_completo : $this->email;
    }

    public function getRolPrincipalAttribute()
    {
        return $this->roles->first()->name ?? 'sin rol';
    }
}