<!DOCTYPE html>
<html>
<body>
    <h1>Editar Proyecto</h1>
    <form action="{{ route('proyectos.update', $proyecto['id']) }}" method="POST">
        @csrf
        @method('PUT')
        Nombre: <input type="text" name="nombre" value="{{ $proyecto['nombre'] }}"><br>
        Fecha Inicio: <input type="date" name="fecha_inicio" value="{{ $proyecto['fecha_inicio'] }}"><br>
        Estado: <input type="text" name="estado" value="{{ $proyecto['estado'] }}"><br>
        Responsable: <input type="text" name="responsable" value="{{ $proyecto['responsable'] }}"><br>
        Monto: <input type="number" name="monto" value="{{ $proyecto['monto'] }}"><br>
        <button type="submit">Actualizar</button>
    </form>
</body>
</html>