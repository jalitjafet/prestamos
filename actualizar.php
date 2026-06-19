<?php

include("conexion.php");

$id = $_POST['id'];
$estado = $_POST['estado'];

$sql = "UPDATE prestamos
SET estado='$estado'
WHERE id='$id'";

mysqli_query($conexion,$sql);

header("Location:index.php");
?>