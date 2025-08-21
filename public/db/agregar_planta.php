<?php
// Incluir el archivo de conexión a la base de datos
require_once 'conexion.php'; // La ruta es relativa a este archivo

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método no permitido.");
}

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$parte = $_POST['parte_empleada'];
$usos = $_POST['usos'];
$preparacion = $_POST['preparacion'];
$caracteristicas = $_POST['caracteristicas'];
$temporada = $_POST['temporada'];

$imagenNombreDb = ""; // Nombre del archivo de imagen que se guardará en la base de datos

// Manejar la subida de la imagen
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['imagen']['tmp_name'];
    $fileName = $_FILES['imagen']['name'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));

    $allowedfileExtensions = ['jpg', 'gif', 'png', 'jpeg'];
    if (in_array($fileExtension, $allowedfileExtensions)) {
        // Generar un nombre único para el archivo para evitar sobrescrituras
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;

        // Ruta de destino en el servidor. Desde 'db/' sube a 'herbolaria/' y luego baja a 'assets/css/images/plantas/'
        $uploadFileDir = '../assets/css/images/plantas/';
        $dest_path = $uploadFileDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $imagenNombreDb = $newFileName; // Solo el nombre del archivo para la BD
        } else {
            echo "Error al mover el archivo subido.";
            exit();
        }
    } else {
        echo "Tipo de archivo no permitido. Solo JPG, GIF, PNG, JPEG.";
        exit();
    }
}

// Preparar la consulta SQL para insertar datos
// Usar $conexion de conexion.php
$stmt = $conexion->prepare("INSERT INTO flowers (nombre, descripcion, parte_empleada, usos, preparacion, caracteristicas, temporada, imagen) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conexion->error);
}

// Vincular los parámetros
$stmt->bind_param("ssssssss", $nombre, $descripcion, $parte, $usos, $preparacion, $caracteristicas, $temporada, $imagenNombreDb);

// Ejecutar la consulta
if ($stmt->execute()) {
    echo "Planta guardada correctamente.";
} else {
    echo "Error: " . $stmt->error;
}

// Cerrar la sentencia y la conexión
$stmt->close();
$conexion->close();
?>