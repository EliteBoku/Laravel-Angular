<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model {
    protected $fillable = [
        'titulo',
        'descripcion',
        'estado',
        'prioridad'
    ];

    protected $attributes = [
        'estado' => 'abierto',
        'prioridad' => 'media',
    ];
}