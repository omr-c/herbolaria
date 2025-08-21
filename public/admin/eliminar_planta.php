<?php
$conn = new mysqli("localhost", "root", "", "herbolaria");
$id = $_GET['id'];

$res = $conn->query("SELECT imagen FROM flowers WHERE id = $id");
if ($img = $res->fetch_assoc()) {
    $ruta = "../assets/css/images/plantas/" . $img["imagen"];
    if (file_exists($ruta)) unlink($ruta);
}

$conn->query("DELETE FROM flowers WHERE id = $id");
header("Location: admin_ver_plantas.php");
?>
