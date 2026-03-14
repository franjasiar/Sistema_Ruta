// Funciones generales para la página

// Mostrar información detallada desde el banner
function mostrarInfo(tipo) {
    let mensaje = '';
    
    switch(tipo) {
        case 'Rutas':
            mensaje = 'La Alcaldía de Cali promueve activamente el derecho a la vida a través de programas de prevención de violencia y promoción de la convivencia pacífica. Contamos con rutas de atención inmediata para víctimas de violencia.';
            break;
        case 'inclusion':
            mensaje = 'Trabajamos por una Cali inclusiva donde todas las personas, independientemente de su origen, género, orientación sexual o condición, sean respetadas y valoradas. Ofrecemos asesoría legal y acompañamiento psicosocial.';
            break;
        case 'proteccion':
            mensaje = 'Implementamos medidas de protección para líderes sociales y defensores de derechos humanos que enfrentan riesgos por su labor. Contamos con esquemas de seguridad y acompañamiento permanente.';
            break;
        default:
            mensaje = 'Para más información, contáctanos a través de nuestros canales de atención.';
    }
    
    // Mostrar mensaje en un modal de Bootstrap
    const modalHTML = `
        <div class="modal fade" id="infoModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Información de Derechos Humanos</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>${mensaje}</p>
                        <p class="mb-0"><strong>¿Necesitas ayuda?</strong></p>
                        <p>Llámanos: 01 8000 123 456</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <a href="contacto.php" class="btn btn-primary">Contactar asesor</a>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Eliminar modal existente si lo hay
    const existingModal = document.getElementById('infoModal');
    if(existingModal) {
        existingModal.remove();
    }
    
    // Agregar nuevo modal al body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Mostrar modal
    const modal = new bootstrap.Modal(document.getElementById('infoModal'));
    modal.show();
}

// Función para validar formularios
function validarFormulario(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let valido = true;
    
    inputs.forEach(input => {
        if(!input.value.trim()) {
            input.classList.add('is-invalid');
            valido = false;
        } else {
            input.classList.remove('is-invalid');
        }
        
        // Validar email
        if(input.type === 'email' && input.value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!emailRegex.test(input.value)) {
                input.classList.add('is-invalid');
                valido = false;
            }
        }
    });
    
    return valido;
}

// Función para cargar estadísticas vía AJAX (simulada)
async function cargarEstadisticas() {
    try {
        // Simular llamada a API
        const respuesta = await new Promise(resolve => {
            setTimeout(() => {
                resolve({
                    atenciones: 1250,
                    asesorias: 450,
                    acompañamientos: 380
                });
            }, 1000);
        });
        
        console.log('Estadísticas cargadas:', respuesta);
        return respuesta;
        
    } catch(error) {
        console.error('Error cargando estadísticas:', error);
        return null;
    }
}

// Función para buscar en la agenda
function buscarEnAgenda(fecha, tipo) {
    // Aquí iría la lógica de búsqueda
    console.log(`Buscando citas para ${fecha} de tipo ${tipo}`);
}

// Inicialización cuando el DOM está listo
document.addEventListener('DOMContentLoaded', function() {
    console.log('Página de Derechos Humanos - Alcaldía de Cali cargada');
    
    // Cargar estadísticas si estamos en la página de estadísticas
    if(window.location.pathname.includes('estadisticas.php')) {
        cargarEstadisticas().then(datos => {
            if(datos) {
                console.log('Datos actualizados:', datos);
            }
        });
    }
    
    // Inicializar tooltips de Bootstrap
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(tooltip => {
        new bootstrap.Tooltip(tooltip);
    });
    
    // Inicializar popovers
    const popovers = document.querySelectorAll('[data-bs-toggle="popover"]');
    popovers.forEach(popover => {
        new bootstrap.Popover(popover);
    });
});

// Función para compartir en redes sociales
function compartirEnRedes(red) {
    const url = encodeURIComponent(window.location.href);
    const titulo = encodeURIComponent('Alcaldía de Cali - Derechos Humanos');
    
    let shareUrl = '';
    
    switch(red) {
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
            break;
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${titulo}`;
            break;
        case 'whatsapp':
            shareUrl = `https://wa.me/?text=${titulo}%20${url}`;
            break;
    }
    
    if(shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400');
    }
}

// Función para imprimir página
function imprimirPagina() {
    window.print();
}

// Función para cambiar tema (claro/oscuro) - opcional
function cambiarTema() {
    const html = document.documentElement;
    const temaActual = html.getAttribute('data-bs-theme');
    
    if(temaActual === 'dark') {
        html.setAttribute('data-bs-theme', 'light');
        localStorage.setItem('tema', 'light');
    } else {
        html.setAttribute('data-bs-theme', 'dark');
        localStorage.setItem('tema', 'dark');
    }
}

// Función para mostrar notificaciones toast
function mostrarNotificacion(mensaje, tipo = 'info') {
    const toastHTML = `
        <div class="toast align-items-center text-white bg-${tipo} border-0 position-fixed bottom-0 end-0 m-3" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ${mensaje}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', toastHTML);
    const toastElement = document.querySelector('.toast:last-child');
    const toast = new bootstrap.Toast(toastElement);
    toast.show();
    
    // Eliminar el toast después de que se oculte
    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}