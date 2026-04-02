<?php
session_start();
include("../config/conexion.php");

$nombre = $_POST['nombre'];
$obs = $_POST['obs'];


$sql = "INSERT INTO asignaturas (`nombre`, `obs`, `fecha_creacion`, `hora_creacion`)
VALUES ('$nombre', '$obs', NOW(), CURTIME())";

if ($conn->query($sql)) {
    header("Location: ../views/docente.php");
} else {
    echo "Error: " . $conn->error;
}
?>