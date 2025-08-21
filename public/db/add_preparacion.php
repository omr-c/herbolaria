<?php
header('Content-Type: application/json');

require_once 'conexion.php'; // Usa tu archivo de conexión

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

// Recibir datos del formulario
$titulo = $_POST['titulo'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$url_youtube = $_POST['url_youtube'] ?? NULL; // Puede ser nulo

$ruta_imagen_db = ''; // Nombre del archivo de imagen que se guardará en la base de datos

// Manejar la subida de la imagen
if (isset($_FILES['ruta_imagen']) && $_FILES['ruta_imagen']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['ruta_imagen']['tmp_name'];
    $fileName = $_FILES['ruta_imagen']['name'];
    $fileSize = $_FILES['ruta_imagen']['size'];
    $fileType = $_FILES['ruta_imagen']['type'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));

    $allowedfileExtensions = ['jpg', 'gif', 'png', 'jpeg'];
    if (in_array($fileExtension, $allowedfileExtensions)) {
        // Generar un nombre único para el archivo para evitar sobrescrituras
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;

        // Ruta de destino en el servidor (ajusta según tu estructura)
        $uploadFileDir = '../assets/css/images/plantas/'; // De db/ a assets/css/images/plantas/
        $dest_path = $uploadFileDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $ruta_imagen_db = $newFileName; // Solo el nombre del archivo para la BD
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error al mover el archivo subido.']);
            exit();
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Tipo de archivo no permitido. Solo JPG, GIF, PNG, JPEG.']);
        exit();
    }
} else {
    // Si no se subió una imagen o hubo un error (y es obligatorio)
    // Para esta parte de admin, consideraremos la imagen obligatoria para añadir.
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Es necesario subir una imagen para la preparación.']);
    exit();
}


// Preparar la consulta SQL para insertar
$stmt = $conexion->prepare("INSERT INTO preparaciones_plantas (titulo, descripcion, ruta_imagen, url_youtube) VALUES (?, ?, ?, ?)");

if ($stmt === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al preparar la consulta: ' . $conexion->error]);
    exit();
}

$stmt->bind_param("ssss", $titulo, $descripcion, $ruta_imagen_db, $url_youtube);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Preparación agregada con éxito.']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al agregar preparación: ' . $stmt->error]);
}

$stmt->close();
$conexion->close();
?>