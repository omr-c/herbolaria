<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "herbolaria");
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$resultado = $conn->query("SELECT * FROM flowers");
if (!$resultado) {
    die("Error al consultar plantas: " . $conn->error);
}

echo '<table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>';

while ($planta = $resultado->fetch_assoc()) {
    echo "<tr>
            <td>{$planta['nombre']}</td>
            <td><img src='../assets/css/images/plantas/{$planta['imagen']}' width='80'></td>
            <td>
                <a href='editar_planta.php?id={$planta['id']}'>Editar</a> | 
                <a href='eliminar_planta.php?id={$planta['id']}' onclick=\"return confirm('¿Seguro que deseas eliminar esta planta?')\">Eliminar</a>
            </td>
          </tr>";
}

echo '</tbody></table>';

$conn->close();
?>
