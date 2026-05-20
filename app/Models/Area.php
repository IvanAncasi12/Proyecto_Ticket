<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function categorias()
    {
        return $this->hasMany(CategoriaTicket::class);
    }

    public function encargados()
    {
        return $this->belongsToMany(Usuario::class, 'encargados_area');
    }
}