<?php
$conexion = new mysqli("localhost", "root", "", "galeria_db");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

session_start(); // 💡 Iniciamos sesión para manejar el login
?>
