<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaTicket extends Model
{
    protected $table = 'categorias_ticket';

    protected $fillable = [
        'area_id',
        'nombre',
        'descripcion',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}