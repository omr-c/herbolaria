document.addEventListener('DOMContentLoaded', function () {
    const inputBuscador = document.getElementById('buscador');
    const container = document.getElementById('plantas-container');
    let todasLasPlantas = [];

    // Cargar las plantas desde PHP
    fetch('db/mostrar_plantas.php')
        .then(response => response.json())
        .then(data => {
            todasLasPlantas = data;
            mostrarPlantas(todasLasPlantas);
        })
        .catch(error => {
            console.error('Error al cargar las plantas:', error);
        });

    // Filtrar mientras el usuario escribe
    inputBuscador.addEventListener('input', function () {
        const texto = inputBuscador.value.toLowerCase();
        const filtradas = todasLasPlantas.filter(planta =>
            planta.nombre.toLowerCase().includes(texto) ||
            planta.descripcion.toLowerCase().includes(texto) ||
            planta.parte_empleada.toLowerCase().includes(texto) ||
            planta.usos.toLowerCase().includes(texto) ||
            planta.preparacion.toLowerCase().includes(texto) ||
            planta.caracteristicas.toLowerCase().includes(texto) ||
            planta.temporada.toLowerCase().includes(texto)
        );
        mostrarPlantas(filtradas);
    });
    

    // Función para mostrar las tarjetas
    function mostrarPlantas(plantas) {
        container.innerHTML = '';
        plantas.forEach(planta => {
            const tarjeta = document.createElement('div');
            tarjeta.classList.add('card-planta');

            tarjeta.innerHTML = `
                <div class="card">
                    <div class="card-header">
                        <h3>${planta.nombre}</h3><br>
                        <img src="assets/css/images/plantas/${planta.imagen}" alt="${planta.nombre}" class="planta-img"><br>
                    </div>
                    <div class="card-body">
                        <p><strong>Descripción:</strong> ${planta.descripcion}</p>
                        <p><strong>Parte empleada:</strong> ${planta.parte_empleada}</p>
                        <p><strong>Usos:</strong> ${planta.usos}</p>
                        <p><strong>Preparación:</strong> ${planta.preparacion}</p>
                        <p><strong>Características:</strong> ${planta.caracteristicas}</p>
                        <p><strong>Temporada:</strong> ${planta.temporada}</p>
                    </div>
                </div>
            `;
            container.appendChild(tarjeta);
    
        });    
    }
});

fetch('../db/mostrar_proyectos.php')
  .then(response => response.json())
  .then(data => {
    const contenedor = document.getElementById('proyectos-container');
    if (!contenedor) return;

    let html = '<div class="proyectos-grid">';
    data.forEach(proyecto => {
      // extraer ID del video si es YouTube
      let youtubeEmbed = '';
      const match = proyecto.enlace.match(/(?:youtu.be\/|v=)([a-zA-Z0-9_-]{11})/);
      if (match) {
        youtubeEmbed = `<iframe width="100%" height="200" src="https://www.youtube.com/embed/${match[1]}" frameborder="0" allowfullscreen></iframe>`;
      }

      html += `
        <div class="proyecto-card">
          <h4>${proyecto.titulo}</h4>
          <p>${proyecto.descripcion}</p>
          ${youtubeEmbed}
        </div>
      `;
    });
    html += '</div>';
    contenedor.innerHTML = html;
  });

  // Asegúrate de que este código se ejecuta una vez que el DOM está completamente cargado
document.addEventListener('DOMContentLoaded', () => {

    // --- NUEVA LÓGICA PARA LAS PREPARACIONES DE PLANTAS MEDICINALES ---
    // Apuntando al nuevo ID 'preparaciones-container'
    const preparacionesContainer = document.getElementById('preparaciones-container');

    // Función para cargar y mostrar las preparaciones de plantas
    async function cargarPreparaciones() {
        try {
            // La ruta a get_preparaciones.php es correcta con tu estructura de carpetas
            const response = await fetch('../db/get_preparaciones.php');

            if (!response.ok) {
                throw new Error(`Error HTTP! status: ${response.status}`);
            }

            const preparaciones = await response.json();

            preparacionesContainer.innerHTML = '';

            if (preparaciones.length === 0) {
                preparacionesContainer.innerHTML = '<p style="text-align: center; width: 100%;">No hay preparaciones de plantas para mostrar en este momento.</p>';
                return;
            }

            preparaciones.forEach(prep => {
                const card = document.createElement('div');
                card.classList.add('preparation-card');

                let videoLinkHtml = '';
                if (prep.url_youtube) {
                    videoLinkHtml = `<a href="${prep.url_youtube}" class="video-link" target="_blank" rel="noopener noreferrer">Ver Video en YouTube</a>`;
                }

                // ¡CAMBIO CRÍTICO AQUÍ! Construyendo la ruta completa de la imagen.
                // Tu estructura de carpetas es 'assets/css/images/plantas/'
                const fullImagePath = `../assets/css/images/plantas/${prep.ruta_imagen}`;

                card.innerHTML = `
                    <img src="${fullImagePath}" alt="${prep.titulo}">
                    <div class="preparation-card-content">
                        <h3>${prep.titulo}</h3>
                        <p>${prep.descripcion}</p>
                        ${videoLinkHtml}
                    </div>
                `;
                preparacionesContainer.appendChild(card);
            });

        } catch (error) {
            console.error('Error al cargar las preparaciones:', error);
            preparacionesContainer.innerHTML = '<p style="text-align: center; width: 100%; color: red;">Hubo un problema al cargar las preparaciones. Por favor, inténtalo de nuevo más tarde.</p>';
        }
    }

    // Llama a la función para cargar las preparaciones cuando el DOM esté completamente listo
    cargarPreparaciones();
});
 function toggleSubmenu() {
            document.getElementById("submenu").classList.toggle("visible");
        }
        function abrirModal() {
            document.getElementById('modalDoctor').style.display = 'block';
        }
        
        function cerrarModal() {
            document.getElementById('modalDoctor').style.display = 'none';
        }
        // Cierra el menú desplegable al hacer clic en cualquier enlace dentro de él
        document.querySelectorAll('#submenu a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('submenu').classList.remove('visible');
            });
        });
        window.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('modalDoctor');
            if (modal) modal.style.display = 'none';
        });