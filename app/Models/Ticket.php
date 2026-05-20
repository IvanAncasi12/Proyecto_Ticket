<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'numero_ticket',
        'persona_id',
        'categoria_ticket_id',
        'descripcion',
        'estado',
        'archivado',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function categoria()
    {
        return $this->belongsTo(CategoriaTicket::class, 'categoria_ticket_id');
    }
}