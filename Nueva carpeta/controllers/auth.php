<?php
session_start();
include("../config/conexion.php");

$email = $_POST['email'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if ($contrasena == $user['contrasena']) {
        $_SESSION['id'] = $user['id'];
        $_SESSION['rol'] = $user['rol'];

        if ($user['rol'] == 1) {
            header("Location: ../views/docente.php");
        } else {
            header("Location: ../views/estudiante.php");
        }
    } else {
        echo "Contraseña incorrecta";
    }
} else {
    echo "Usuario no encontrado";
}
?>