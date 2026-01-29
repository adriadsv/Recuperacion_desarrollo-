@extends('plantillas.base')

@section('titulo', 'Detalle del proyecto | CreaTech')

@section('contenido')
    <div class="fila">
        <div>
            <h1 class="titulo_pagina">{{ $proyecto->nombre }}</h1>
            <div class="texto_gris">Cliente: {{ $proyecto->cliente }} | Estado: <b>{{ $proyecto->estado }}</b></div>
            <div class="texto_gris">Inicio: {{ $proyecto->fecha_inicio ?? '—' }} | Límite: {{ $proyecto->fecha_limite ?? '—' }}</div>
        </div>
        <div class="grupo_acciones">
            <a class="boton boton--secundario" href="{{ route('proyectos.editar', $proyecto->id) }}">Editar proyecto</a>
            <a class="enlace" href="{{ route('proyectos.lista') }}">Volver</a>
        </div>
    </div>

    <h2 class="subtitulo">Tareas</h2>

    @if ($lista_tareas->count() === 0)
        <div class="tarjeta">
            <div class="tarjeta__cuerpo">No hay tareas todavía (típico). Abajo puedes agregar la primera.</div>
        </div>
    @endif

    <div class="rejilla">
        @foreach ($lista_tareas as $tarea)
            <div class="tarjeta">
                <div class="tarjeta__cuerpo">
                    <div class="tarjeta__encabezado">
                        <div>
                            <div class="tarjeta__titulo">{{ $tarea->titulo }}</div>
                            <div class="tarjeta__sub">
                                Prioridad: {{ $tarea->prioridad }} | Estado: <b>{{ $tarea->estado }}</b>
                            </div>
                        </div>
                    </div>

                    @if ($tarea->descripcion)
                        <div class="tarjeta__descripcion">{{ $tarea->descripcion }}</div>
                    @endif

                    <div class="tarjeta__acciones">
                        <a class="boton boton--secundario" href="{{ route('tareas.editar', $tarea->id) }}">Editar</a>
                        <div class="texto_gris peque">Creada: {{ $tarea->fecha_creacion }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <h2 class="subtitulo">Agregar tarea</h2>

    <div class="tarjeta">
        <div class="tarjeta__cuerpo">
            <form method="post" action="{{ route('tareas.guardar', $proyecto->id) }}">
                @csrf

                <div class="campo">
                    <label class="etiqueta_campo" for="titulo">Título</label>
                    <input class="entrada" id="titulo" name="titulo" value="{{ old('titulo') }}">
                </div>

                <div class="campo">
                    <label class="etiqueta_campo" for="descripcion">Descripción</label>
                    <textarea class="entrada" id="descripcion" name="descripcion" rows="3">{{ old('descripcion') }}</textarea>
                </div>

                <div class="fila_dos">
                    <div class="campo">
                        <label class="etiqueta_campo" for="prioridad">Prioridad</label>
                        @php
                            $prioridad_actual = old('prioridad', 'media');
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
                            $estado_actual = old('estado', 'pendiente');
                        @endphp
                        <select class="entrada" id="estado" name="estado">
                            <option value="pendiente" {{ $estado_actual === 'pendiente' ? 'selected' : '' }}>pendiente</option>
                            <option value="en_progreso" {{ $estado_actual === 'en_progreso' ? 'selected' : '' }}>en_progreso</option>
                            <option value="completo" {{ $estado_actual === 'completo' ? 'selected' : '' }}>completo</option>
                        </select>
                    </div>
                </div>

                <div class="acciones_formulario">
                    <button class="boton" type="submit">Agregar</button>
                </div>
            </form>
        </div>
    </div>
@endsection
