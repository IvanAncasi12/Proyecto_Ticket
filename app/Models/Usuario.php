<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $fillable = [
        'persona_id',
        'usuario',
        'password',
        'debe_cambiar_password',
    ];

    protected $hidden = [
        'password',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }
    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'usuario_roles');
    }

    public function areas()
    {
        return $this->belongsToMany(Area::class, 'encargados_area');
    }

    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class);
    }
}