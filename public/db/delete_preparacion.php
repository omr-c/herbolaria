<?php
header('Content-Type: application/json');

require_once 'conexion.php'; // Usa tu archivo de conexión

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

$id = $_POST['id'] ?? null;

if (empty($id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID de preparación no proporcionado.']);
    exit();
}

// Primero, obtener la ruta de la imagen para eliminar el archivo físico
$image_query = $conexion->prepare("SELECT ruta_imagen FROM preparaciones_plantas WHERE id = ?");
$image_query->bind_param("i", $id);
$image_query->execute();
$image_result = $image_query->get_result();
$image_row = $image_result->fetch_assoc();
$image_query->close();

$image_to_delete = $image_row['ruta_imagen'] ?? null;
$uploadFileDir = '../assets/css/images/plantas/'; // Ruta de la carpeta de imágenes

// Luego, eliminar el registro de la base de datos
$stmt = $conexion->prepare("DELETE FROM preparaciones_plantas WHERE id = ?");

if ($stmt === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al preparar la consulta de eliminación: ' . $conexion->error]);
    exit();
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        // Si el registro se eliminó correctamente, intentar eliminar el archivo de imagen
        if ($image_to_delete && file_exists($uploadFileDir . $image_to_delete)) {
            unlink($uploadFileDir . $image_to_delete);
        }
        echo json_encode(['success' => true, 'message' => 'Preparación eliminada con éxito.']);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Preparación no encontrada.']);
    }
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al eliminar preparación: ' . $stmt->error]);
}

$stmt->close();
$conexion->close();
?>