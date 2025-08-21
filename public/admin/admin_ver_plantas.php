<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Plantas</title>
    <link rel="stylesheet" href="../assets/css/admin.css">

</head>
<body>
    <h2>Plantas Registradas</h2>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $conn = new mysqli("localhost", "root", "", "herbolaria");

            if ($conn->connect_error) {
                die("Conexión fallida: " . $conn->connect_error);
            }

            $resultado = $conn->query("SELECT * FROM flowers");

            while ($planta = $resultado->fetch_assoc()) {
                echo "<tr>
                        <td>{$planta['nombre']}</td>
                        <td><img src='../assets/css/images/plantas/{$planta['imagen']}' alt='{$planta['nombre']}'></td>
                        <td>
                            <a href='editar_planta.php?id={$planta['id']}'>Editar</a> | 
                            <a href='eliminar_planta.php?id={$planta['id']}' onclick=\"return confirm('¿Seguro que deseas eliminar esta planta?')\">Eliminar</a>
                        </td>
                      </tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
</body>
</html>
