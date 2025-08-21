<?php
$conn = new mysqli("localhost", "root", "", "herbolaria");

if ($_SERVER["REQUEST_METHOD"] === "GET") {
  $id = $_GET['id'];
  $res = $conn->query("SELECT * FROM proyectos WHERE id = $id");
  $p = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Editar Proyecto</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <h2>Editar Proyecto</h2>
  <form method="POST" action="editar_proyecto.php">
    <input type="hidden" name="id" value="<?= $p['id'] ?>">
    <input type="text" name="titulo" value="<?= $p['titulo'] ?>" required>
    <textarea name="descripcion" required><?= $p['descripcion'] ?></textarea>
    <input type="text" name="enlace" value="<?= $p['enlace'] ?>" required>
    <button type="submit">Guardar Cambios</button>
  </form>
</body>
</html>

<?php
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
  $id = $_POST['id'];
  $titulo = $_POST['titulo'];
  $descripcion = $_POST['descripcion'];
  $enlace = $_POST['enlace'];

  $conn->query("UPDATE proyectos SET titulo='$titulo', descripcion='$descripcion', enlace='$enlace' WHERE id=$id");
  header("Location: ver_proyectos.php");
}
?>
