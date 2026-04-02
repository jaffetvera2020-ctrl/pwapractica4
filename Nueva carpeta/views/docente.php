<!DOCTYPE html>
<html>
<head>
    <title>Panel Docente</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<div class="container">

    <h2> Panel Docente</h2>

    <a href="../logout.php" class="btn-salir">Cerrar sesión</a>

    <div class="card">
        <h3>Ingresar Nota</h3>

        <form action="../controllers/notas.php" method="POST">
            <input type="number" name="usuario_id" placeholder="ID Estudiante" required>
            <input type="number" name="asignatura_id" placeholder="ID Asignatura" required>
            <input type="number" name="parcial" placeholder="Parcial" required>
            <input type="number" step="0.1" name="teoria" placeholder="Teoría" required>
            <input type="number" step="0.1" name="practica" placeholder="Práctica" required>

            <button type="submit">Guardar Nota</button>
        </form>
    </div>

    <div class="acciones">
        <a href="asignatura.php" class="btn"> Crear Asignatura</a>
        
    </div>

</div>

</body>
</html>