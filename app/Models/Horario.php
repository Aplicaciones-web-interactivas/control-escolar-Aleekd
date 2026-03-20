<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $table = 'horarios';

    protected $keyType = 'int';    
    
    
    protected $fillable = ['id', 'materia_id', 'usuario_id', 'hora_inicio', 'hora_fin', 'dias'];
}