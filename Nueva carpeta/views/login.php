<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../css/estiloslogin.css">
</head>
<body>

<div class="contenedor-login">

    <div class="login-box">
        <h2> Iniciar Sesión</h2>

        <form action="../controllers/auth.php" method="POST">
            <div class="input-group">
                <input type="email" name="email" required placeholder="Email">
                
            </div>

            <div class="input-group">
                <input type="password" name="contrasena" required placeholder="contraseña">
                
            </div>

            <button type="submit">Ingresar</button>
        </form>

        <p class="link">
          
            <a href="registro.php">Regístrate</a>
        </p>
    </div>

</div>

</body>
</html>