<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tareas extends Model
{
    protected $fillable=[
        'titulo',
        'descripcion',
        'hecho',
        'imagen'
    ];
    protected $casts=[
        'hecho'=> 'boolean'
    ];
}
