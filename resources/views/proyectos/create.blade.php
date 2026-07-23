<!DOCTYPE html>
<html>
<body>
    <h1>Agregar Proyecto</h1>
    <form action="{{ route('proyectos.store') }}" method="POST">
        @csrf
        Nombre: <input type="text" name="nombre"><br>
        Fecha Inicio: <input type="date" name="fecha_inicio"><br>
        Estado: <input type="text" name="estado"><br>
        Responsable: <input type="text" name="responsable"><br>
        Monto: <input type="number" name="monto"><br>
        <button type="submit">Guardar</button>
    </form>
</body>
</html>