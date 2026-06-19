<?php
include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM prestamos WHERE id='$id'";
$resultado = mysqli_query($conexion,$sql);
$fila = mysqli_fetch_array($resultado);
?>

<form action="actualizar.php" method="POST">

<input type="hidden" name="id"
value="<?= $fila['id'] ?>">

<select name="estado">

<option>Prestado</option>
<option>Devuelto</option>
<option>Retrasado</option>

</select>

<button>
Actualizar
</button>

</form>