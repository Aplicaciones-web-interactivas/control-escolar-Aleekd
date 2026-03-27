<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tareas';
    protected $fillable = ['grupo_id', 'titulo', 'descripcion', 'fecha_entrega'];

    
    public function grupo() {
        return $this->belongsTo(Grupo::class);
    }
}