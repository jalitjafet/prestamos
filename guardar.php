<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$matricula = $_POST['matricula'];
$equipo = $_POST['equipo'];
$categoria = $_POST['categoria'];
$fecha_prestamo = $_POST['fecha_prestamo'];
$fecha_devolucion = $_POST['fecha_devolucion'];
$observaciones = $_POST['observaciones'];

$sql = "INSERT INTO prestamos
(nombre_solicitante,matricula,equipo_prestado,categoria,
fecha_prestamo,fecha_devolucion,observaciones)

VALUES
('$nombre','$matricula','$equipo','$categoria',
'$fecha_prestamo','$fecha_devolucion','$observaciones')";

mysqli_query($conexion,$sql);

header("Location:index.php");
?>