<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaControlador extends Controller
{
    public function guardar(Request $solicitud, $id_proyecto)
    {
        // Solo para validar que el proyecto exista, por si alguien cambia la URL
        Proyecto::findOrFail($id_proyecto);

        $datos = $solicitud->validate([
            'titulo' => 'required|max:180',
            'descripcion' => 'nullable',
            'prioridad' => 'required|max:20',
            'estado' => 'required|max:30',
        ]);

        $tarea = new Tarea($datos);
        $tarea->proyecto_id = $id_proyecto;
        $tarea->save();

        return redirect()->route('proyectos.detalle', $id_proyecto);
    }

    public function editar($id_tarea)
    {
        $tarea = Tarea::with('proyecto')->findOrFail($id_tarea);

        return view('tareas.formulario', [
            'tarea' => $tarea,
        ]);
    }

    public function actualizar(Request $solicitud, $id_tarea)
    {
        $tarea = Tarea::findOrFail($id_tarea);

        $datos = $solicitud->validate([
            'titulo' => 'required|max:180',
            'descripcion' => 'nullable',
            'prioridad' => 'required|max:20',
            'estado' => 'required|max:30',
        ]);

        $tarea->update($datos);

        return redirect()->route('proyectos.detalle', $tarea->proyecto_id);
    }
}
