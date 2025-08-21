document.addEventListener('DOMContentLoaded', () => {
    const preparacionesList = document.getElementById('preparaciones-list');
    const addEditForm = document.getElementById('add-edit-form');
    const preparacionIdInput = document.getElementById('preparacion-id');
    const tituloInput = document.getElementById('titulo');
    const descripcionInput = document.getElementById('descripcion');
    const rutaImagenInput = document.getElementById('ruta_imagen');
    const urlYoutubeInput = document.getElementById('url_youtube');
    const submitButton = document.getElementById('submit-button');
    const cancelButton = document.getElementById('cancel-edit-button');
    const messageArea = document.getElementById('message-area');
    const currentImagePreviewDiv = document.getElementById('current-image-preview');
    const previewImg = document.getElementById('preview-img');

    const IMAGES_BASE_PATH = '../assets/css/images/plantas/'; // Ruta base para mostrar imágenes

    // Función para mostrar mensajes al usuario
    function showMessage(message, type) {
        messageArea.textContent = message;
        messageArea.className = ''; // Limpiar clases existentes
        messageArea.classList.add(type); // 'success' o 'error'
        messageArea.style.display = 'block';
        setTimeout(() => {
            messageArea.style.display = 'none';
        }, 5000); // Ocultar después de 5 segundos
    }

    // Función para cargar y mostrar la tabla de preparaciones
    async function cargarPreparacionesAdmin() {
        try {
            const response = await fetch('../db/get_preparaciones.php'); // Usa el mismo PHP que el frontend
            if (!response.ok) {
                throw new Error(`Error HTTP! status: ${response.status}`);
            }
            const preparaciones = await response.json();

            preparacionesList.innerHTML = ''; // Limpiar antes de renderizar

            if (preparaciones.length === 0) {
                preparacionesList.innerHTML = '<p style="text-align: center;">No hay preparaciones de plantas para administrar.</p>';
                return;
            }

            let tableHtml = `
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Imagen</th>
                            <th>Título</th>
                            <th>Descripción</th>
                            <th>Video YouTube</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            preparaciones.forEach(prep => {
                const imageUrl = IMAGES_BASE_PATH + prep.ruta_imagen;
                tableHtml += `
                    <tr>
                        <td>${prep.id}</td>
                        <td><img src="${imageUrl}" alt="${prep.titulo}" style="max-width: 80px; height: auto;"></td>
                        <td>${prep.titulo}</td>
                        <td>${prep.descripcion.substring(0, 100)}...</td>
                        <td>${prep.url_youtube ? `<a href="${prep.url_youtube}" target="_blank">Ver Video</a>` : 'N/A'}</td>
                        <td class="admin-actions">
                            <button class="edit-button" data-id="${prep.id}"
                                data-titulo="${prep.titulo}"
                                data-descripcion="${prep.descripcion}"
                                data-ruta_imagen="${prep.ruta_imagen}"
                                data-url_youtube="${prep.url_youtube || ''}">Editar</button>
                            <button class="delete-button" data-id="${prep.id}">Eliminar</button>
                        </td>
                    </tr>
                `;
            });
            tableHtml += `</tbody></table>`;
            preparacionesList.innerHTML = tableHtml;

            // Añadir event listeners a los botones de Editar y Eliminar
            document.querySelectorAll('.edit-button').forEach(button => {
                button.addEventListener('click', handleEdit);
            });
            document.querySelectorAll('.delete-button').forEach(button => {
                button.addEventListener('click', handleDelete);
            });

        } catch (error) {
            console.error('Error al cargar las preparaciones en admin:', error);
            preparacionesList.innerHTML = '<p style="text-align: center; color: red;">Error al cargar las preparaciones.</p>';
            showMessage('Error al cargar las preparaciones.', 'error');
        }
    }

    // Función para manejar el envío del formulario (Agregar/Editar)
    addEditForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const formData = new FormData(addEditForm);
        const id = preparacionIdInput.value;
        const url = id ? '../db/edit_preparacion.php' : '../db/add_preparacion.php';

        try {
            const response = await fetch(url, {
                method: 'POST',
                body: formData,
            });

            if (!response.ok) {
                throw new Error(`Error HTTP! status: ${response.status}`);
            }

            const result = await response.json();
            if (result.success) {
                showMessage(result.message, 'success');
                addEditForm.reset(); // Limpiar formulario
                preparacionIdInput.value = ''; // Limpiar ID oculto
                submitButton.textContent = 'Agregar Preparación'; // Restaurar texto del botón
                cancelButton.style.display = 'none'; // Ocultar botón cancelar
                currentImagePreviewDiv.style.display = 'none'; // Ocultar previsualización de imagen
                cargarPreparacionesAdmin(); // Recargar la tabla
            } else {
                showMessage('Error: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Error al enviar el formulario:', error);
            showMessage('Hubo un problema al procesar la solicitud.', 'error');
        }
    });

    // Función para manejar la edición
    function handleEdit(event) {
        const button = event.target;
        const id = button.dataset.id;
        const titulo = button.dataset.titulo;
        const descripcion = button.dataset.descripcion;
        const rutaImagen = button.dataset.ruta_imagen;
        const urlYoutube = button.dataset.url_youtube;

        preparacionIdInput.value = id;
        tituloInput.value = titulo;
        descripcionInput.value = descripcion;
        urlYoutubeInput.value = urlYoutube;

        // Mostrar la imagen actual
        if (rutaImagen) {
            previewImg.src = IMAGES_BASE_PATH + rutaImagen;
            currentImagePreviewDiv.style.display = 'block';
        } else {
            currentImagePreviewDiv.style.display = 'none';
        }

        submitButton.textContent = 'Guardar Cambios';
        cancelButton.style.display = 'inline-block'; // Mostrar botón de cancelar
        window.scrollTo({ top: 0, behavior: 'smooth' }); // Desplazar al inicio del formulario
    }

    // Función para cancelar edición
    cancelButton.addEventListener('click', () => {
        addEditForm.reset();
        preparacionIdInput.value = '';
        submitButton.textContent = 'Agregar Preparación';
        cancelButton.style.display = 'none';
        currentImagePreviewDiv.style.display = 'none';
        showMessage('Edición cancelada.', 'info');
    });

    // Función para manejar la eliminación
    async function handleDelete(event) {
        const id = event.target.dataset.id;
        if (confirm('¿Estás seguro de que quieres eliminar esta preparación? Esta acción es irreversible.')) {
            const formData = new FormData();
            formData.append('id', id);

            try {
                const response = await fetch('../db/delete_preparacion.php', {
                    method: 'POST',
                    body: formData,
                });

                if (!response.ok) {
                    throw new Error(`Error HTTP! status: ${response.status}`);
                }

                const result = await response.json();
                if (result.success) {
                    showMessage(result.message, 'success');
                    cargarPreparacionesAdmin(); // Recargar la tabla
                } else {
                    showMessage('Error: ' + result.message, 'error');
                }
            } catch (error) {
                console.error('Error al eliminar:', error);
                showMessage('Hubo un problema al eliminar la preparación.', 'error');
            }
        }
    }

    // Cargar las preparaciones al inicio
    cargarPreparacionesAdmin();
});