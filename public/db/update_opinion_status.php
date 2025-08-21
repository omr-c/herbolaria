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
$visible = $input['visible'] ?? null;

if ($id === null || $visible === null) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'ID de opinión o estado de visibilidad no proporcionado.']);
    exit();
}

// Ensure visible is a boolean (or 0/1 for tinyint)
$visible = (int) $visible;

$stmt = $conexion->prepare("UPDATE opiniones SET visible = ? WHERE id = ?");
if ($stmt === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al preparar la consulta: ' . $conexion->error]);
    exit();
}

$stmt->bind_param("ii", $visible, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Estado de opinión actualizado.']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al actualizar el estado: ' . $stmt->error]);
}

$stmt->close();
$conexion->close();
?>