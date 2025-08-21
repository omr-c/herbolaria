<?php
header('Content-Type: application/json');

require_once 'conexion.php'; // Usa tu archivo de conexión

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

$id = $_POST['id'] ?? null;
$titulo = $_POST['titulo'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$url_youtube = $_POST['url_youtube'] ?? NULL;

if (empty($id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID de preparación no proporcionado.']);
    exit();
}

$set_clauses = [];
$bind_params = [];
$bind_types = '';

// Obtener la ruta de imagen actual para posible eliminación si se sube una nueva
$current_image_query = $conexion->prepare("SELECT ruta_imagen FROM preparaciones_plantas WHERE id = ?");
$current_image_query->bind_param("i", $id);
$current_image_query->execute();
$current_image_result = $current_image_query->get_result();
$current_image_row = $current_image_result->fetch_assoc();
$old_image_name = $current_image_row['ruta_imagen'] ?? null;
$current_image_query->close();


// Manejar la subida de nueva imagen
if (isset($_FILES['ruta_imagen']) && $_FILES['ruta_imagen']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['ruta_imagen']['tmp_name'];
    $fileName = $_FILES['ruta_imagen']['name'];
    $fileSize = $_FILES['ruta_imagen']['size'];
    $fileType = $_FILES['ruta_imagen']['type'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));

    $allowedfileExtensions = ['jpg', 'gif', 'png', 'jpeg'];
    if (in_array($fileExtension, $allowedfileExtensions)) {
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $uploadFileDir = '../assets/css/images/plantas/';
        $dest_path = $uploadFileDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            // Eliminar la imagen antigua si existe y es diferente a la nueva
            if ($old_image_name && file_exists($uploadFileDir . $old_image_name)) {
                unlink($uploadFileDir . $old_image_name);
            }
            $set_clauses[] = "ruta_imagen = ?";
            $bind_types .= "s";
            $bind_params[] = $newFileName;
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al mover el nuevo archivo subido.']);
            exit();
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Tipo de archivo no permitido. Solo JPG, GIF, PNG, JPEG.']);
        exit();
    }
}


// Añadir los campos a actualizar
$set_clauses[] = "titulo = ?";
$bind_types .= "s";
$bind_params[] = $titulo;

$set_clauses[] = "descripcion = ?";
$bind_types .= "s";
$bind_params[] = $descripcion;

$set_clauses[] = "url_youtube = ?";
$bind_types .= "s";
$bind_params[] = $url_youtube;


$sql = "UPDATE preparaciones_plantas SET " . implode(", ", $set_clauses) . " WHERE id = ?";

$stmt = $conexion->prepare($sql);

if ($stmt === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al preparar la consulta: ' . $conexion->error]);
    exit();
}

// Añadir el ID al final de los parámetros
$bind_types .= "i";
$bind_params[] = $id;

// Usar call_user_func_array para bindear dinámicamente
call_user_func_array([$stmt, 'bind_param'], array_merge([$bind_types], $bind_params));


if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Preparación actualizada con éxito.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No se realizaron cambios o la preparación no fue encontrada.']);
    }
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al actualizar preparación: ' . $stmt->error]);
}

$stmt->close();
$conexion->close();
?>