<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'CreaTech')</title>
    <link rel="stylesheet" href="{{ asset('estilos.css') }}">
</head>
<body>
    <header class="encabezado">
        <div class="contenedor">
            <div class="encabezado__fila">
                <div>
                    <div class="encabezado__titulo">CreaTech</div>
                    <div class="encabezado__subtitulo">Gestión de proyectos (interno)</div>
                </div>
                <nav class="encabezado__menu">
                    <a class="enlace" href="{{ route('proyectos.lista') }}">Proyectos</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="contenedor contenido">
        @if (session('mensaje'))
            <div class="aviso">{{ session('mensaje') }}</div>
        @endif

        @if ($errors->any())
            <div class="aviso aviso--error">
                <div class="aviso__titulo">Revisa esto:</div>
                <ul class="aviso__lista">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="pie">
        <div class="contenedor">
            <div class="pie__texto"></div>
        </div>
    </footer>
</body>
</html>
