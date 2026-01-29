@extends('plantillas.base')

@section('titulo', ($modo === 'editar' ? 'Editar proyecto' : 'Nuevo proyecto').' | CreaTech')

@section('contenido')
    <div class="fila">
        <h1 class="titulo_pagina">{{ $modo === 'editar' ? 'Editar proyecto' : 'Nuevo proyecto' }}</h1>
        <a class="enlace" href="{{ route('proyectos.lista') }}">Volver</a>
    </div>

    <div class="tarjeta">
        <div class="tarjeta__cuerpo">
            <form method="post" action="{{ $modo === 'editar' ? route('proyectos.actualizar', $proyecto->id) : route('proyectos.guardar') }}">
                @csrf
                @if ($modo === 'editar')
                    @method('put')
                @endif

                <div class="campo">
                    <label class="etiqueta_campo" for="nombre">Nombre</label>
                    <input class="entrada" id="nombre" name="nombre" value="{{ old('nombre', $proyecto->nombre) }}">
                </div>

                <div class="campo">
                    <label class="etiqueta_campo" for="cliente">Cliente</label>
                    <input class="entrada" id="cliente" name="cliente" value="{{ old('cliente', $proyecto->cliente) }}">
                </div>

                <div class="fila_dos">
                    <div class="campo">
                        <label class="etiqueta_campo" for="fecha_inicio">Fecha de inicio</label>
                        <input class="entrada" type="date" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio', $proyecto->fecha_inicio) }}">
                    </div>

                    <div class="campo">
                        <label class="etiqueta_campo" for="fecha_limite">Fecha límite</label>
                        <input class="entrada" type="date" id="fecha_limite" name="fecha_limite" value="{{ old('fecha_limite', $proyecto->fecha_limite) }}">
                    </div>
                </div>

                <div class="campo">
                    <label class="etiqueta_campo" for="estado">Estado</label>
                    <select class="entrada" id="estado" name="estado">
                        @php
                            $estado_actual = old('estado', $proyecto->estado ?: 'pendiente');
                        @endphp
                        <option value="pendiente" {{ $estado_actual === 'pendiente' ? 'selected' : '' }}>pendiente</option>
                        <option value="en_progreso" {{ $estado_actual === 'en_progreso' ? 'selected' : '' }}>en_progreso</option>
                        <option value="completo" {{ $estado_actual === 'completo' ? 'selected' : '' }}>completo</option>
                    </select>
                </div>

                <div class="acciones_formulario">
                    <button class="boton" type="submit">Guardar</button>
                    <a class="boton boton--secundario" href="{{ route('proyectos.lista') }}">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
