<?php
$conexion = new mysqli("db", "root", "root", "usuarios_db");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>