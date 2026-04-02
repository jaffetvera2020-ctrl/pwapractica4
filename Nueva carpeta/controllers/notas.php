<?php
session_start();
include("../config/conexion.php");

$asignatura = $_POST['asignatura_id'];
$estudiante = $_POST['usuario_id'];
$parcial = $_POST['parcial'];
$teoria = $_POST['teoria'];
$practica = $_POST['practica'];

$sql = "INSERT INTO notas (`asignatura_id`, `usuario_id`, `parcial`, `teoria`, `practica`)
VALUES ('$asignatura', '$estudiante', '$parcial', '$teoria', '$practica')";

$conn->query($sql);

header("Location: ../views/docente.php");
?>