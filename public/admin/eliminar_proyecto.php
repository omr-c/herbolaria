<?php
$conn = new mysqli("localhost", "root", "", "herbolaria");
$id = $_GET['id'];
$conn->query("DELETE FROM proyectos WHERE id=$id");
$conn->close();
header("Location: ver_proyectos.php");
?>
