<?php
include("../config/conexion.php");

$nombres = $_POST['nombres'];
$email = $_POST['email'];
$rol = $_POST['rol'];
$contrasena = $_POST['contrasena'];

$sql = "INSERT INTO usuarios (`nombre`, `email`, `rol`, `contrasena`,`fecha_creacion`, `hora_creacion`)
VALUES ('$nombres', '$email', '$rol', '$contrasena', NOW(), CURTIME());";

if ($conn->query($sql)) {
    echo "Registro exitoso <a href='../views/login.php'>Login</a>";
} else {
    echo "Error";
}
?>