<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Incluir el archivo de conexión a la base de datos
require_once 'conexion.php'; // La ruta es relativa a este archivo

// Asegúrate de que solo se acepten solicitudes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Método no permitido
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

header('Content-Type: application/json');

// Recoger y sanear los datos del formulario
$nombre = htmlspecialchars($_POST['nombre'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$satisfaccion = (int)($_POST['satisfaccion'] ?? 0); // Aseguramos que sea un entero
$comentario = htmlspecialchars($_POST['comentario'] ?? '');
$interes = htmlspecialchars($_POST['interes'] ?? '');

// Validaciones básicas del lado del servidor
if (empty($nombre) || $satisfaccion < 1 || $satisfaccion > 5) {
    echo json_encode(['success' => false, 'message' => 'El nombre y la satisfacción son obligatorios, y la satisfacción debe ser entre 1 y 5.']);
    exit();
}

// Preparar la consulta SQL para insertar datos
// ¡CAMBIO AQUÍ! Usar $conexion en lugar de $conn
$stmt = $conexion->prepare("INSERT INTO opiniones (nombre, email, satisfaccion, comentario, interes) VALUES (?, ?, ?, ?, ?)");

// Verificar si la preparación de la consulta falló (por ejemplo, nombre de columna incorrecto)
if ($stmt === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al preparar la consulta: ' . $conexion->error]);
    exit();
}

// Vincular los parámetros
$stmt->bind_param("ssiss", $nombre, $email, $satisfaccion, $comentario, $interes);

// Ejecutar la consulta
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Opinión guardada con éxito.']);
} else {
    http_response_code(500); // Error interno del servidor
    // ¡CAMBIO AQUÍ! Usar $stmt->error para errores de ejecución de la consulta
    echo json_encode(['success' => false, 'message' => 'Error al guardar la opinión: ' . $stmt->error]);
}

// Cerrar la sentencia y la conexión
$stmt->close();
// ¡CAMBIO AQUÍ! Usar $conexion en lugar de $conn
$conexion->close();

?>