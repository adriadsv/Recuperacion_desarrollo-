@extends('plantillas.base')

@section('titulo', 'Proyectos | CreaTech')

@section('contenido')
    <div class="fila">
        <h1 class="titulo_pagina">Proyectos</h1>
        <a class="boton" href="{{ route('proyectos.nuevo') }}">Nuevo proyecto</a>
    </div>

    @if ($lista_proyectos->count() === 0)
        <div class="tarjeta">
            <div class="tarjeta__cuerpo">
                Todavía no hay proyectos. Crea uno para empezar.
            </div>
        </div>
    @endif

    <div class="rejilla">
        @foreach ($lista_proyectos as $proyecto)
            <div class="tarjeta">
                <div class="tarjeta__cuerpo">
                    <div class="tarjeta__encabezado">
                        <div>
                            <div class="tarjeta__titulo">{{ $proyecto->nombre }}</div>
                            <div class="tarjeta__sub">Cliente: {{ $proyecto->cliente }}</div>
                        </div>
                        <div class="etiqueta">{{ $proyecto->estado }}</div>
                    </div>

                    <div class="tarjeta__detalle">
                        <div><span class="texto_gris">Inicio:</span> {{ $proyecto->fecha_inicio ?? '—' }}</div>
                        <div><span class="texto_gris">Límite:</span> {{ $proyecto->fecha_limite ?? '—' }}</div>
                    </div>

                    <div class="tarjeta__acciones">
                        <a class="boton boton--secundario" href="{{ route('proyectos.detalle', $proyecto->id) }}">Ver tareas</a>
                        <a class="enlace" href="{{ route('proyectos.editar', $proyecto->id) }}">Editar</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
