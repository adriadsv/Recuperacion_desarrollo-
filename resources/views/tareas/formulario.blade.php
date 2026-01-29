@extends('plantillas.base')

@section('titulo', 'Editar tarea | CreaTech')

@section('contenido')
    <div class="fila">
        <div>
            <h1 class="titulo_pagina">Editar tarea</h1>
            <div class="texto_gris">Proyecto: {{ $tarea->proyecto->nombre ?? '—' }}</div>
        </div>
        <a class="enlace" href="{{ route('proyectos.detalle', $tarea->proyecto_id) }}">Volver</a>
    </div>

    <div class="tarjeta">
        <div class="tarjeta__cuerpo">
            <form method="post" action="{{ route('tareas.actualizar', $tarea->id) }}">
                @csrf
                @method('put')

                <div class="campo">
                    <label class="etiqueta_campo" for="titulo">Título</label>
                    <input class="entrada" id="titulo" name="titulo" value="{{ old('titulo', $tarea->titulo) }}">
                </div>

                <div class="campo">
                    <label class="etiqueta_campo" for="descripcion">Descripción</label>
                    <textarea class="entrada" id="descripcion" name="descripcion" rows="4">{{ old('descripcion', $tarea->descripcion) }}</textarea>
                </div>

                <div class="fila_dos">
                    <div class="campo">
                        <label class="etiqueta_campo" for="prioridad">Prioridad</label>
                        @php
                            $prioridad_actual = old('prioridad', $tarea->prioridad ?: 'media');
                        @endphp
                        <select class="entrada" id="prioridad" name="prioridad">
                            <option value="baja" {{ $prioridad_actual === 'baja' ? 'selected' : '' }}>baja</option>
                            <option value="media" {{ $prioridad_actual === 'media' ? 'selected' : '' }}>media</option>
                            <option value="alta" {{ $prioridad_actual === 'alta' ? 'selected' : '' }}>alta</option>
                        </select>
                    </div>

                    <div class="campo">
                        <label class="etiqueta_campo" for="estado">Estado</label>
                        @php
                            $estado_actual = old('estado', $tarea->estado ?: 'pendiente');
                        @endphp
                        <select class="entrada" id="estado" name="estado">
                            <option value="pendiente" {{ $estado_actual === 'pendiente' ? 'selected' : '' }}>pendiente</option>
                            <option value="en_progreso" {{ $estado_actual === 'en_progreso' ? 'selected' : '' }}>en_progreso</option>
                            <option value="completo" {{ $estado_actual === 'completo' ? 'selected' : '' }}>completo</option>
                        </select>
                    </div>
                </div>

                <div class="acciones_formulario">
                    <button class="boton" type="submit">Guardar cambios</button>
                    <a class="boton boton--secundario" href="{{ route('proyectos.detalle', $tarea->proyecto_id) }}">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
