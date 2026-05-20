<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    protected $table = 'notificaciones';

    protected $fillable = [
        'usuario_id',
        'ticket_id',
        'titulo',
        'mensaje',
        'leido',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}