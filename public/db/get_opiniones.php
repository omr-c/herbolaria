<?php
// Incluir el archivo de conexión a la base de datos
require_once 'conexion.php'; // La ruta es relativa a este archivo

// Asegúrate de que solo se acepten solicitudes GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Método no permitido
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

header('Content-Type: application/json');

$opiniones = [];

// Consulta para obtener SOLO las opiniones visibles, ordenadas por fecha descendente
$sql = "SELECT id, nombre, email, satisfaccion, comentario, interes, fecha_envio FROM opiniones WHERE visible = TRUE ORDER BY fecha_envio DESC"; // <--- CAMBIO AQUÍ
// Usar $conexion en lugar de $conn
$result = $conexion->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Formatear la fecha a un formato más simple si se desea
        $row['fecha_envio'] = date('Y-m-d', strtotime($row['fecha_envio']));
        $opiniones[] = $row;
    }
    $result->free(); // Liberar el conjunto de resultados
} else {
    // Si hay un error en la consulta
    http_response_code(500);
    // Usar $conexion en lugar de $conn
    echo json_encode(['success' => false, 'message' => 'Error al obtener las opiniones: ' . $conexion->error]);
    exit();
}

// Cerrar la conexión
// Usar $conexion en lugar de $conn
$conexion->close();

echo json_encode($opiniones);
?>