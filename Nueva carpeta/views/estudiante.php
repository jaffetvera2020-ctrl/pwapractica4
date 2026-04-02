<?php
session_start();
include("../config/conexion.php");

$id = $_SESSION['id'];
$sql = "SELECT * FROM notas WHERE usuario_id='$id'";
$res = $conn->query($sql);
?>
<h2>Mis notas</h2>
<a href="../logout.php">Salir</a>
<table border="1">
<tr><th>Asignatura</th><th>Parcial</th><th>Teoria</th><th>Practica</th></tr>
<?php while($r = $res->fetch_assoc()){ ?>
<tr>
<td><?php echo $r['asignatura_id']; ?></td>
<td><?php echo $r['parcial']; ?></td>
<td><?php echo $r['teoria']; ?></td>
<td><?php echo $r['practica']; ?></td>
</tr>
<?php } ?>
</table>