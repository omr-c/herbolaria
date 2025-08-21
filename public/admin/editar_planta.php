<?php
$conn = new mysqli("localhost", "root", "", "herbolaria");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Planta</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <h2>Editar Planta</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $id = $_GET["id"];
    $res = $conn->query("SELECT * FROM flowers WHERE id = $id"); // Asegúrate que sea "flowers" o "plantas"
    $planta = $res->fetch_assoc();
    ?>

    <form method="POST" action="editar_planta.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $planta['id'] ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $planta['nombre'] ?>" required>

        <label>Descripción:</label>
        <textarea name="descripcion" required><?= $planta['descripcion'] ?></textarea>

        <label>Parte Empleada:</label>
        <input type="text" name="parte_empleada" value="<?= $planta['parte_empleada'] ?>">

        <label>Usos:</label>
        <input type="text" name="usos" value="<?= $planta['usos'] ?>">

        <label>Preparación:</label>
        <input type="text" name="preparacion" value="<?= $planta['preparacion'] ?>">

        <label>Características:</label>
        <input type="text" name="caracteristicas" value="<?= $planta['caracteristicas'] ?>">

        <label>Temporada:</label>
        <input type="text" name="temporada" value="<?= $planta['temporada'] ?>">

        <label>Imagen actual:</label><br>
        <img src="../assets/css/images/plantas/<?= $planta['imagen'] ?>" width="100"><br><br>

        <label>Cambiar imagen:</label>
        <input type="file" name="imagen"><br><br>

        <button type="submit">Guardar Cambios</button>
    </form>

<?php
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $parte = $_POST["parte_empleada"];
    $usos = $_POST["usos"];
    $preparacion = $_POST["preparacion"];
    $caracteristicas = $_POST["caracteristicas"];
    $temporada = $_POST["temporada"];

    if ($_FILES["imagen"]["error"] == 0) {
        $imagenNombre = basename($_FILES["imagen"]["name"]);
        move_uploaded_file($_FILES["imagen"]["tmp_name"], "../assets/css/images/plantas/" . $imagenNombre);
        $sql = "UPDATE flowers SET nombre='$nombre', descripcion='$descripcion', parte_empleada='$parte',
                usos='$usos', preparacion='$preparacion', caracteristicas='$caracteristicas',
                temporada='$temporada', imagen='$imagenNombre' WHERE id=$id";
    } else {
        $sql = "UPDATE flowers SET nombre='$nombre', descripcion='$descripcion', parte_empleada='$parte',
                usos='$usos', preparacion='$preparacion', caracteristicas='$caracteristicas',
                temporada='$temporada' WHERE id=$id";
    }

    if ($conn->query($sql)) {
        echo "<p>Actualizado correctamente. <a href='admin_ver_plantas.php'>Volver</a></p>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
</body>
</html>
