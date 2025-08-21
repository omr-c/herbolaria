<?php
// Ya no se requiere verificación de sesión si no hay login
// session_start();
// if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
//     http_response_code(401); // Unauthorized
//     echo json_encode(['success' => false, 'message' => 'Acceso no autorizado.']);
//     exit();
// }

require_once 'conexion.php'; // <--- RUTA RELATIVA A ESTE ARCHIVO
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? null;

if ($id === null) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'ID de opinión no proporcionado.']);
    exit();
}

$stmt = $conexion->prepare("DELETE FROM opiniones WHERE id = ?");
if ($stmt === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al preparar la consulta: ' . $conexion->error]);
    exit();
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Opinión eliminada con éxito.']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al eliminar la opinión: ' . $stmt->error]);
}

$stmt->close();
$conexion->close();
?>