<?php
header('Content-Type: application/json');

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "herbolaria");

if ($conexion->connect_error) {
    echo json_encode(["error" => "Error de conexión: " . $conexion->connect_error]);
    exit;
}

// Consulta a la tabla 'flowers'
$sql = "SELECT * FROM flowers";
$resultado = $conexion->query($sql);

$plantas = [];

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $plantas[] = $fila;
    }
}

echo json_encode($plantas);
$conexion->close();
?>
