<?php
// app/Models/Persona.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;

    protected $table = 'personas';
    protected $primaryKey = 'id_persona';

    protected $fillable = [
        'nombre', 
        'paterno', 
        'materno', 
        'ci', 
        'telefono', 
        'direccion'
    ];

    // Relación uno a uno con User
    public function user()
    {
        return $this->hasOne(User::class, 'persona_id');
    }

    // Accesor para nombre completo
    public function getNombreCompletoAttribute()
    {
        return trim("{$this->nombre} {$this->paterno} {$this->materno}");
    }

    // Accesor para iniciales
    public function getInicialesAttribute()
    {
        return strtoupper(
            substr($this->nombre, 0, 1) . 
            substr($this->paterno, 0, 1) . 
            substr($this->materno, 0, 1)
        );
    }
}