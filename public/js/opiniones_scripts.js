document.addEventListener('DOMContentLoaded', () => {
    // Obtener referencias a los elementos del DOM
    const opinionForm = document.getElementById('opinionForm');
    const tablaOpinionesPlaceholder = document.getElementById('tabla-opiniones-placeholder');

    /**
     * Convierte el valor numérico de satisfacción a un string con estrellas y texto.
     * @param {string|number} satisfaccion El valor de satisfacción (ej. "5", 3).
     * @returns {string} La representación en estrellas y texto.
     */
    function obtenerTextoSatisfaccion(satisfaccion) {
        // Convertir a string para asegurar que el switch funcione correctamente
        switch (satisfaccion.toString()) {
            case '5': return '⭐⭐⭐⭐⭐ (Muy Satisfecho)';
            case '4': return '⭐⭐⭐⭐ (Satisfecho)';
            case '3': return '⭐⭐⭐ (Neutro)';
            case '2': return '⭐⭐ (Insatisfecho)';
            case '1': return '⭐ (Muy Insatisfecho)';
            default: return 'No especificado';
        }
    }

    /**
     * Carga las opiniones desde el servidor (PHP) y las muestra en la tabla.
     */
    function cargarOpiniones() {
        // Realiza una petición GET al script PHP que obtiene las opiniones
        // La ruta 'db/get_opiniones.php' es relativa al archivo HTML (opiniones.html)
        // Ya que opiniones.html está en 'pages/' y get_opiniones.php está en 'db/'
        // La ruta correcta desde opiniones.html sería '../db/get_opiniones.php'
        fetch('../db/get_opiniones.php')
            .then(response => {
                // Verifica si la respuesta de la red fue exitosa
                if (!response.ok) {
                    // Si no fue exitosa, intenta leer el error del servidor
                    return response.json().then(errorData => {
                        throw new Error(errorData.message || 'Error en la red o servidor al cargar opiniones');
                    }).catch(() => {
                        // Si no se pudo leer el JSON del error, lanzar un error genérico
                        throw new Error('Error en la red o servidor al cargar opiniones (no JSON response)');
                    });
                }
                return response.json(); // Parsea la respuesta JSON
            })
            .then(opiniones => {
                // Verifica si no hay opiniones o si el array está vacío
                if (!opiniones || opiniones.length === 0) {
                    tablaOpinionesPlaceholder.innerHTML = '<p style="text-align: center; color: #666;">Aún no hay opiniones. ¡Sé el primero en compartir la tuya!</p>';
                } else {
                    // Construye el HTML de la tabla dinámicamente
                    let tableHtml = `
                        <table class="opiniones-table">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Satisfacción</th>
                                    <th>Comentario</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody id="opiniones-table-body">
                    `;
                    // Itera sobre cada opinión y añade una fila a la tabla
                    opiniones.forEach(opinion => {
                        tableHtml += `
                            <tr>
                                <td>${opinion.nombre}</td>
                                <td>${obtenerTextoSatisfaccion(opinion.satisfaccion)}</td>
                                <td>${opinion.comentario}</td>
                                <td>${opinion.fecha_envio}</td> </tr>
                        `;
                    });
                    tableHtml += '</tbody></table>';
                    tablaOpinionesPlaceholder.innerHTML = tableHtml; // Inserta la tabla en el placeholder
                }
            })
            .catch(error => {
                // Captura y muestra cualquier error durante la carga de opiniones
                console.error('Error al cargar las opiniones:', error);
                tablaOpinionesPlaceholder.innerHTML = '<p style="text-align: center; color: red;">Error al cargar las opiniones. Por favor, inténtalo más tarde.</p>';
            });
    }

    // Llama a la función para cargar opiniones cuando el DOM esté completamente cargado
    cargarOpiniones();

    // Manejar el envío del formulario de opinión
    if (opinionForm) {
        opinionForm.addEventListener('submit', (event) => {
            event.preventDefault(); // Evita el envío tradicional del formulario (recarga de la página)

            // Crea un objeto FormData con los datos del formulario
            const formData = new FormData(opinionForm);
            // La fecha de envío la manejamos directamente en el servidor PHP con TIMESTAMP DEFAULT CURRENT_TIMESTAMP

            // Realiza una petición POST al script PHP para enviar la opinión
            // La ruta 'db/submit_opinion.php' es relativa al archivo HTML (opiniones.html)
            // Ya que opiniones.html está en 'pages/' y submit_opinion.php está en 'db/'
            // La ruta correcta desde opiniones.html sería '../db/submit_opinion.php'
            fetch('../db/submit_opiniones.php', {
                method: 'POST', // Especifica el método HTTP
                body: formData  // Adjunta los datos del formulario
            })
            .then(response => {
                // Verifica si la respuesta de la red fue exitosa
                if (!response.ok) {
                    // Si no fue exitosa, intenta leer el error del servidor
                    return response.json().then(errorData => {
                        throw new Error(errorData.message || 'Error en la red o servidor al enviar opinión');
                    }).catch(() => {
                        // Si no se pudo leer el JSON del error, lanzar un error genérico
                        throw new Error('Error en la red o servidor al enviar opinión (no JSON response)');
                    });
                }
                return response.json(); // Parsea la respuesta JSON del servidor
            })
            .then(data => {
                // Si la operación fue exitosa según la respuesta del servidor
                if (data.success) {
                    alert('¡Gracias por tu opinión!'); // Mensaje de éxito al usuario
                    opinionForm.reset(); // Limpia el formulario después del envío exitoso
                    cargarOpiniones(); // Vuelve a cargar las opiniones para mostrar la recién enviada
                } else {
                    // Si hubo un error lógico reportado por el servidor
                    alert('Error al enviar la opinión: ' + data.message);
                }
            })
            .catch(error => {
                // Captura y muestra cualquier error durante el envío de la opinión
                console.error('Error al enviar la opinión:', error);
                alert('Hubo un problema al enviar tu opinión. Por favor, inténtalo de nuevo. Detalle: ' + error.message);
            });
        });
    }
});