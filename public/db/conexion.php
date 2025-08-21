<?php
$host = "localhost";
$usuario = "root";
$contrasena = ""; // Pon la contraseña si tu MySQL tiene una
$base_datos = "herbolaria";

// Crear conexión
$conexion = new mysqli($host, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
?>
