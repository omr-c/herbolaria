<?php
// Ya no necesitamos session_start() ni la verificación de login si no hay login
// session_start();
// if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
//     header('Location: admin_login.php');
//     exit();
// }

// Ajusta esta ruta a tu archivo conexion.php
// Ejemplo: si tu admin folder está al mismo nivel que tu db folder (../db/conexion.php)
// O si tu admin folder está DENTRO de db folder (conexion.php)
require_once '../db/conexion.php'; // <--- AJUSTA ESTA RUTA SEGÚN TU ESTRUCTURA

// Fetch all opinions, including 'visible' status
$opiniones = [];
$sql = "SELECT id, nombre, email, satisfaccion, comentario, interes, fecha_envio, visible FROM opiniones ORDER BY fecha_envio DESC";
$result = $conexion->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row['fecha_envio'] = date('Y-m-d', strtotime($row['fecha_envio']));
        $opiniones[] = $row;
    }
    $result->free();
} else {
    $error_message = 'Error al obtener las opiniones: ' . $conexion->error;
}
$conexion->close();

function obtenerTextoSatisfaccion($satisfaccion) {
    switch ($satisfaccion) {
        case 5: return '⭐⭐⭐⭐⭐ (Muy Satisfecho)';
        case 4: return '⭐⭐⭐⭐ (Satisfecho)';
        case 3: return '⭐⭐⭐ (Neutro)';
        case 2: return '⭐⭐ (Insatisfecho)';
        case 1: return '⭐ (Muy Insatisfecho)';
        default: return 'No especificado';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Gestión de Opiniones</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f8f8f8; color: #333; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #0056b3; margin-bottom: 30px; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .admin-table th, .admin-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .admin-table th { background-color: #e9ecef; }
        .admin-table tbody tr:nth-child(even) { background-color: #f2f2f2; }
        .admin-table .actions button { padding: 5px 10px; margin-right: 5px; border: none; border-radius: 4px; cursor: pointer; color: white; }
        .admin-table .actions .show-btn { background-color: #28a745; }
        .admin-table .actions .hide-btn { background-color: #ffc107; }
        .admin-table .actions .delete-btn { background-color: #dc3545; }
        .admin-table .status-hidden { color: #888; font-style: italic; }
        /* No logout button if no login */
    </style>
</head>
<body>
    <div class="container">
        <h1>Panel de Administración de Opiniones</h1>

        <?php if (isset($error_message)): ?>
            <p class="error message"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <?php if (empty($opiniones)): ?>
            <p style="text-align: center;">No hay opiniones para mostrar.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Satisfacción</th>
                        <th>Comentario</th>
                        <th>Interés</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="admin-opiniones-table-body">
                    <?php foreach ($opiniones as $opinion): ?>
                        <tr id="opinion-<?php echo $opinion['id']; ?>" class="<?php echo $opinion['visible'] ? '' : 'status-hidden'; ?>">
                            <td><?php echo $opinion['id']; ?></td>
                            <td><?php echo $opinion['nombre']; ?></td>
                            <td><?php echo $opinion['email']; ?></td>
                            <td><?php echo obtenerTextoSatisfaccion($opinion['satisfaccion']); ?></td>
                            <td><?php echo $opinion['comentario']; ?></td>
                            <td><?php echo $opinion['interes']; ?></td>
                            <td><?php echo $opinion['fecha_envio']; ?></td>
                            <td class="opinion-status"><?php echo $opinion['visible'] ? 'Visible' : 'Oculta'; ?></td>
                            <td class="actions">
                                <?php if ($opinion['visible']): ?>
                                    <button class="hide-btn" data-id="<?php echo $opinion['id']; ?>" data-status="hide">Ocultar</button>
                                <?php else: ?>
                                    <button class="show-btn" data-id="<?php echo $opinion['id']; ?>" data-status="show">Mostrar</button>
                                <?php endif; ?>
                                <button class="delete-btn" data-id="<?php echo $opinion['id']; ?>">Eliminar</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const adminTableBody = document.getElementById('admin-opiniones-table-body');

            adminTableBody.addEventListener('click', async (event) => {
                const target = event.target;
                const opinionId = target.dataset.id;

                if (!opinionId) return;

                if (target.classList.contains('show-btn') || target.classList.contains('hide-btn')) {
                    const newStatus = target.dataset.status === 'show' ? 1 : 0; // 1 for visible, 0 for hidden
                    try {
                        // Ajusta esta ruta a tu update_opinion_status.php
                        // Ejemplo: si admin folder y db folder son hermanos:
                        const response = await fetch('../db/update_opinion_status.php', { // <--- AJUSTA ESTA RUTA
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ id: opinionId, visible: newStatus }),
                        });
                        const data = await response.json();

                        if (data.success) {
                            const row = document.getElementById(`opinion-${opinionId}`);
                            const statusCell = row.querySelector('.opinion-status');
                            const actionsCell = row.querySelector('.actions');

                            if (newStatus === 1) {
                                statusCell.textContent = 'Visible';
                                row.classList.remove('status-hidden');
                                actionsCell.innerHTML = `<button class="hide-btn" data-id="${opinionId}" data-status="hide">Ocultar</button> <button class="delete-btn" data-id="${opinionId}">Eliminar</button>`;
                            } else {
                                statusCell.textContent = 'Oculta';
                                row.classList.add('status-hidden');
                                actionsCell.innerHTML = `<button class="show-btn" data-id="${opinionId}" data-status="show">Mostrar</button> <button class="delete-btn" data-id="${opinionId}">Eliminar</button>`;
                            }
                        } else {
                            alert('Error al actualizar el estado: ' + data.message);
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Error de red al actualizar el estado.');
                    }
                } else if (target.classList.contains('delete-btn')) {
                    if (confirm('¿Estás seguro de que quieres eliminar esta opinión? Esta acción es irreversible.')) {
                        try {
                            // Ajusta esta ruta a tu delete_opinion.php
                            // Ejemplo: si admin folder y db folder son hermanos:
                            const response = await fetch('../db/delete_opinion.php', { // <--- AJUSTA ESTA RUTA
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({ id: opinionId }),
                            });
                            const data = await response.json();

                            if (data.success) {
                                document.getElementById(`opinion-${opinionId}`).remove();
                                alert('Opinión eliminada con éxito.');
                            } else {
                                alert('Error al eliminar la opinión: ' + data.message);
                            }
                        } catch (error) {
                            console.error('Error:', error);
                            alert('Error de red al eliminar la opinión.');
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>