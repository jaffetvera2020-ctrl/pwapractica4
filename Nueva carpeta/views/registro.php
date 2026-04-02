<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
<div class="container">
    <h2>Registro</h2>
    <form action="../controllers/registro.php" method="POST">
        <input type="text" name="nombres" placeholder="Nombres" required>
        <input type="email" name="email" placeholder="Email" required>
        <select name="rol" required>
            <option value="">Seleccione Rol</option>
            <option value="1">Docente</option>
            <option value="2">Estudiante</option>
        </select>
        <input type="password" name="contrasena" placeholder="Contraseña" required>
        <button type="submit">Registrarse</button>
        <a href="login.php" class="btn"> Inicia secion</a>

    </form>
</div>
</body>
</html>