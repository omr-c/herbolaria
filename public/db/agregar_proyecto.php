<?php
$conn = new mysqli("localhost", "root", "", "herbolaria");

$titulo = $_POST['titulo'];
$descripcion = $_POST['descripcion'];
$enlace = $_POST['enlace'];

$sql = "INSERT INTO proyectos (titulo, descripcion, enlace) VALUES ('$titulo', '$descripcion', '$enlace')";
$conn->query($sql);

$conn->close();
header("Location: ../admin/ver_proyectos.php");
?>
