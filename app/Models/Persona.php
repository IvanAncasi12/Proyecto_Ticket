<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $fillable = [
        'ci',
        'nombres',
        'apellidos',
        'cargo',
        'correo_institucional',
        'carrera_unidad',
        'celular',
    ];

    public function usuario()
    {
        return $this->hasOne(Usuario::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}