<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = 'proyectos';

    protected $fillable = [
        'nombre',
        'cliente',
        'fecha_inicio',
        'fecha_limite',
        'estado',
    ];

    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'fecha_actualizacion';

    public function tareas()
    {
        return $this->hasMany(Tarea::class, 'proyecto_id');
    }
}
