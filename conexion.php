<?php
$conexion = new mysqli("localhost", "root", "", "sofi_spotify");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>