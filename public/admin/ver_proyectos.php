<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ver Proyectos</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <h2>Proyectos Registrados</h2>

  <table>
    <tr>
      <th>Título</th>
      <th>Descripción</th>
      <th>Enlace</th>
      <th>Acciones</th>
    </tr>
    <?php
    $conn = new mysqli("localhost", "root", "", "herbolaria");
    $res = $conn->query("SELECT * FROM proyectos");

    while ($p = $res->fetch_assoc()) {
      echo "<tr>
              <td>{$p['titulo']}</td>
              <td>{$p['descripcion']}</td>
              <td><a href='{$p['enlace']}' target='_blank'>Ver</a></td>
              <td>
                <a href='editar_proyecto.php?id={$p['id']}'>Editar</a> | 
                <a href='eliminar_proyecto.php?id={$p['id']}' onclick=\"return confirm('¿Eliminar proyecto?')\">Eliminar</a>
              </td>
            </tr>";
    }
    $conn->close();
    ?>
  </table>
</body>
</html>
