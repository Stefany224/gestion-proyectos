<!DOCTYPE html>
<html>
<body>
    <h1>¿Eliminar este proyecto?</h1>
    <p>{{ $proyecto['nombre'] }}</p>
    <form action="{{ route('proyectos.destroy', $proyecto['id']) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Sí, eliminar</button>
    </form>
</body>
</html>