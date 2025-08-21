<?php
header('Content-Type: application/json');

// La ruta a 'conexion.php' es relativa a este archivo.
// Si este archivo (get_preparaciones.php) y 'conexion.php' están en la misma carpeta 'db/',
// entonces la ruta es solo 'conexion.php'.
require_once 'conexion.php';

// Asegúrate de que solo se acepten solicitudes GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Método no permitido
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

$preparaciones = [];

// Consulta para obtener todas las preparaciones, ordenadas por fecha de creación descendente
$sql = "SELECT id, titulo, descripcion, ruta_imagen, url_youtube FROM preparaciones_plantas ORDER BY fecha_creacion DESC";
$result = $conexion->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $preparaciones[] = $row;
    }
    $result->free(); // Liberar el conjunto de resultados
} else {
    // Si hay un error en la consulta
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al obtener las preparaciones: ' . $conexion->error]);
    exit();
}

// Cerrar la conexión
$conexion->close();

echo json_encode($preparaciones);
?>