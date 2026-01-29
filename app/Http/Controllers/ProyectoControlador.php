<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;

class ProyectoControlador extends Controller
{
    public function listar()
    {
        $lista_proyectos = Proyecto::orderBy('fecha_creacion', 'desc')->get();

        return view('proyectos.lista', compact('lista_proyectos'));
    }

    public function nuevo()
    {
        $proyecto = new Proyecto();

        $modo = 'crear';

        return view('proyectos.formulario', compact('proyecto', 'modo'));
    }

    public function guardar(Request $solicitud)
    {
        $datos = $solicitud->validate([
            'nombre' => 'required|max:150',
            'cliente' => 'required|max:150',
            'fecha_inicio' => 'nullable|date',
            'fecha_limite' => 'nullable|date',
            'estado' => 'required|max:30',
        ]);

        $proyecto = Proyecto::create($datos);

        return redirect()->route('proyectos.detalle', $proyecto->id);
    }

    public function detalle($id_proyecto)
    {
        $proyecto = Proyecto::findOrFail($id_proyecto);

        // Esto lo hice así porque se me hace más fácil verlo separado
        $lista_tareas = $proyecto->tareas()->orderBy('fecha_creacion', 'desc')->get();

        return view('proyectos.detalle', compact('proyecto', 'lista_tareas'));
    }

    public function editar($id_proyecto)
    {
        $proyecto = Proyecto::findOrFail($id_proyecto);
        $modo = 'editar';

        return view('proyectos.formulario', compact('proyecto', 'modo'));
    }

    public function actualizar(Request $solicitud, $id_proyecto)
    {
        $proyecto = Proyecto::findOrFail($id_proyecto);

        $datos = $solicitud->validate([
            'nombre' => 'required|max:150',
            'cliente' => 'required|max:150',
            'fecha_inicio' => 'nullable|date',
            'fecha_limite' => 'nullable|date',
            'estado' => 'required|max:30',
        ]);

        $proyecto->update($datos);

        return redirect()->route('proyectos.detalle', $proyecto->id);
    }
}
