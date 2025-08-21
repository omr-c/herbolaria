<?php
$conn = new mysqli("localhost", "root", "", "herbolaria");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$res = $conn->query("SELECT * FROM proyectos");
$proyectos = [];

while ($fila = $res->fetch_assoc()) {
    $proyectos[] = $fila;
}

echo json_encode($proyectos);
$conn->close();
?>
