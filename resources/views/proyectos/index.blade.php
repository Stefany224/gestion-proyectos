<!DOCTYPE html>
<html>
<head>
    <title>Proyectos - Tech Solutions</title>
</head>
<body>
    <x-uf-del-dia />
    <h1>Listado de Proyectos</h1>

    @if(session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    <a href="{{ route('proyectos.create') }}">+ Agregar Proyecto</a>

    <ul>
        @foreach($proyectos as $p)
            <li>
                {{ $p['nombre'] }} - {{ $p['estado'] }} - {{ $p['responsable'] }}
                (<a href="/proyectos/{{ $p['id'] }}">Ver</a>)
                (<a href="/proyectos/{{ $p['id'] }}/editar">Editar</a>)
                (<a href="/proyectos/{{ $p['id'] }}/eliminar">Eliminar</a>)
            </li>
        @endforeach
    </ul>
</body>
</html>