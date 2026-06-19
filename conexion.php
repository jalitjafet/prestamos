<?php

$conexion = mysqli_connect(
    "pvb518.h.filess.io",
    "examen_morningbar",
    "0184b05d159bcde97ff5f938f3e5317e8222f491",
    "examen_morningbar",
    3306
);

if(!$conexion){
    die("Error de conexión: " . mysqli_connect_error());
}

?>