<?php

$conexion = new mysqli("127.0.0.1:3307","root","","ventas16102025");

if($conexion->connect_error)
{
    die("Error de Conexión: ".$conexion->connect_error);
}

?>