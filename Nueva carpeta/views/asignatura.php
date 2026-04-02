<?php
session_start();
if ($_SESSION['rol'] != 1) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agregar Asignatura</title>
    <link rel="stylesheet" href="../css/estiloslogin.css">
</head>
<body>

<div class="contenedor-login">

    <div class="login-box">
        <h2> Nueva Asignatura</h2>

        <form action="../controllers/asignatura.php" method="POST">

            <div class="input-group">
                <input type="text" name="nombre" required>
                <label>Nombre de la asignatura</label>
            </div>

            <div class="input-group">
                <textarea name="obs" required></textarea>
                <label>Observación</label>
            </div>

            <button type="submit">Guardar</button>
        </form>

        <p class="link">
            <a href="docente.php">⬅ Volver</a>
        </p>
    </div>

</div>

</body>
</html>