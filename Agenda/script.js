// script.js
document.addEventListener('DOMContentLoaded', function() {
    // Variables globales
    let currentDate = new Date();
    let currentMonth = currentDate.getMonth();
    let currentYear = currentDate.getFullYear();
    
    // Inicializar calendario
    renderCalendar(currentMonth, currentYear);
    
    // Configurar fecha mínima para el formulario (hoy)
    document.getElementById('fecha').min = new Date().toISOString().split('T')[0];
    document.getElementById('fecha').value = new Date().toISOString().split('T')[0];
    
    // Cuando cambia la fecha, cargar horas disponibles
    document.getElementById('fecha').addEventListener('change', function() {
        loadAvailableHours(this.value);
    });
    
    // Cargar horas disponibles para hoy
    loadAvailableHours(document.getElementById('fecha').value);
    
    // Configurar notificaciones
    setupNotifications();
    
    // Configurar botón de notificaciones
    document.getElementById('notificationCount').addEventListener('click', function() {
        toggleNotifications();
    });
});

// Renderizar calendario
function renderCalendar(month, year) {
    const monthNames = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                       "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
    
    // Actualizar encabezado
    document.getElementById('currentMonth').textContent = `${monthNames[month]} ${year}`;
    
    // Obtener primer día del mes y último día del mes
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const daysInMonth = lastDay.getDate();
    const startingDay = firstDay.getDay();
    
    // Contenedor de días
    const calendarDays = document.getElementById('calendarDays');
    calendarDays.innerHTML = '';
    
    // Días del mes anterior
    const prevMonthLastDay = new Date(year, month, 0).getDate();
    for (let i = 0; i < startingDay; i++) {
        const day = document.createElement('div');
        day.className = 'day other-month';
        day.innerHTML = `
            <div class="day-number">${prevMonthLastDay - startingDay + i + 1}</div>
        `;
        calendarDays.appendChild(day);
    }
    
    // Días del mes actual
    const today = new Date();
    for (let day = 1; day <= daysInMonth; day++) {
        const date = new Date(year, month, day);
        const dayElement = document.createElement('div');
        dayElement.className = 'day';
        
        // Marcar si es hoy
        if (date.getDate() === today.getDate() && 
            date.getMonth() === today.getMonth() && 
            date.getFullYear() === today.getFullYear()) {
            dayElement.classList.add('today');
        }
        
        dayElement.innerHTML = `
            <div class="day-number">${day}</div>
            <div class="day-events" id="events-${year}-${month+1}-${day}">
                <!-- Los eventos se cargarán por AJAX -->
            </div>
        `;
        
        // Agregar evento click para agendar en este día
        dayElement.addEventListener('click', function() {
            const dateString = `${year}-${(month+1).toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`;
            openAgendarModal(dateString);
        });
        
        calendarDays.appendChild(dayElement);
        
        // Cargar eventos para este día
        loadDayEvents(year, month + 1, day);
    }
    
    // Días del siguiente mes
    const totalCells = 42; // 6 semanas * 7 días
    const remainingCells = totalCells - (startingDay + daysInMonth);
    for (let i = 1; i <= remainingCells; i++) {
        const day = document.createElement('div');
        day.className = 'day other-month';
        day.innerHTML = `
            <div class="day-number">${i}</div>
        `;
        calendarDays.appendChild(day);
    }
    
    // Actualizar estadísticas
    updateStats();
}

// Cambiar mes
function changeMonth(direction) {
    currentMonth += direction;
    
    if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
    } else if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
    }
    
    renderCalendar(currentMonth, currentYear);
}

// Ir a hoy
function goToToday() {
    currentDate = new Date();
    currentMonth = currentDate.getMonth();
    currentYear = currentDate.getFullYear();
    renderCalendar(currentMonth, currentYear);
}

// Cambiar vista
function changeView(view) {
    alert(`Cambiando a vista ${view}. Esta funcionalidad está en desarrollo.`);
}

// Abrir modal de agendar con fecha específica
function openAgendarModal(dateString) {
    document.getElementById('fecha').value = dateString;
    loadAvailableHours(dateString);
    openModal('agendarModal');
}

// Cargar horas disponibles
function loadAvailableHours(date) {
    const horaSelect = document.getElementById('hora');
    horaSelect.innerHTML = '<option value="">Cargando horas disponibles...</option>';
    
    // En una implementación real, harías una llamada AJAX al servidor
    // Para este ejemplo, simularemos horas disponibles
    setTimeout(() => {
        const horas = [
            '09:00', '10:00', '11:00', '12:00', 
            '14:00', '15:00', '16:00', '17:00'
        ];
        
        // Simular que algunas horas ya están ocupadas
        const horasOcupadas = ['10:00', '14:00']; // Estas estarían ocupadas
        
        horaSelect.innerHTML = '<option value="">Seleccione una hora</option>';
        
        horas.forEach(hora => {
            const option = document.createElement('option');
            option.value = hora;
            option.textContent = hora;
            
            if (horasOcupadas.includes(hora)) {
                option.disabled = true;
                option.textContent += ' (No disponible)';
            }
            
            horaSelect.appendChild(option);
        });
    }, 500);
}

// Cargar eventos del día
function loadDayEvents(year, month, day) {
    const dateString = `${year}-${month.toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`;
    const eventsContainer = document.getElementById(`events-${year}-${month}-${day}`);
    
    // En una implementación real, harías una llamada AJAX al servidor
    // Para este ejemplo, simularemos algunos eventos
    setTimeout(() => {
        // Simular eventos basados en el día (para demostración)
        const events = [];
        
        if (day % 5 === 0) {
            events.push({
                title: 'Juan Pérez',
                type: 'Consulta General',
                status: 'confirmed'
            });
        }
        
        if (day % 3 === 0) {
            events.push({
                title: 'María García',
                type: 'Revisión',
                status: 'pending'
            });
        }
        
        if (day % 7 === 0) {
            events.push({
                title: 'Carlos López',
                type: 'Tratamiento',
                status: 'cancelled'
            });
        }
        
        if (events.length === 0) {
            return;
        }
        
        eventsContainer.innerHTML = '';
        events.forEach(event => {
            const eventElement = document.createElement('div');
            eventElement.className = `event ${event.status}`;
            eventElement.innerHTML = `
                <strong>${event.title}</strong><br>
                <small>${event.type}</small>
            `;
            eventsContainer.appendChild(eventElement);
        });
    }, 100);
}

// Actualizar estadísticas
function updateStats() {
    // En una implementación real, harías una llamada AJAX al servidor
    // Para este ejemplo, usaremos valores simulados
    document.getElementById('confirmedCount').textContent = Math.floor(Math.random() * 20) + 5;
    document.getElementById('pendingCount').textContent = Math.floor(Math.random() * 10) + 2;
    document.getElementById('cancelledCount').textContent = Math.floor(Math.random() * 5);
}

// Cargar reportes
function loadReports() {
    const fechaInicio = document.getElementById('fecha_inicio').value;
    const fechaFin = document.getElementById('fecha_fin').value;
    
    const tableBody = document.querySelector('#reportTable tbody');
    tableBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Cargando reportes...</td></tr>';
    
    // En una implementación real, harías una llamada AJAX al servidor
    setTimeout(() => {
        // Datos de ejemplo
        const reportes = [
            {id: 1, cliente: 'Juan Pérez', fecha: '2024-01-15', hora: '10:00', servicio: 'Consulta General', estado: 'confirmada'},
            {id: 2, cliente: 'María García', fecha: '2024-01-16', hora: '14:30', servicio: 'Revisión', estado: 'pendiente'},
            {id: 3, cliente: 'Carlos López', fecha: '2024-01-17', hora: '11:00', servicio: 'Tratamiento', estado: 'confirmada'},
            {id: 4, cliente: 'Ana Rodríguez', fecha: '2024-01-18', hora: '16:00', servicio: 'Seguimiento', estado: 'cancelada'},
            {id: 5, cliente: 'Pedro Martínez', fecha: '2024-01-19', hora: '09:00', servicio: 'Consulta General', estado: 'confirmada'}
        ];
        
        tableBody.innerHTML = '';
        
        reportes.forEach(reporte => {
            const row = document.createElement('tr');
            
            let statusClass = '';
            let statusText = '';
            
            switch(reporte.estado) {
                case 'confirmada':
                    statusClass = 'status-confirmed';
                    statusText = 'Confirmada';
                    break;
                case 'pendiente':
                    statusClass = 'status-pending';
                    statusText = 'Pendiente';
                    break;
                case 'cancelada':
                    statusClass = 'status-cancelled';
                    statusText = 'Cancelada';
                    break;
            }
            
            row.innerHTML = `
                <td>#${reporte.id}</td>
                <td>${reporte.cliente}</td>
                <td>${reporte.fecha}</td>
                <td>${reporte.hora}</td>
                <td>${reporte.servicio}</td>
                <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                <td>
                    <button class="btn-small" onclick="viewAppointment(${reporte.id})">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn-small btn-warning" onclick="editAppointment(${reporte.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                </td>
            `;
            
            tableBody.appendChild(row);
        });
    }, 1000);
}

// Verificar disponibilidad
function checkAvailability() {
    const fecha = document.getElementById('checkDate').value;
    const resultsContainer = document.getElementById('availabilityResults');
    
    resultsContainer.innerHTML = '<p>Cargando disponibilidad...</p>';
    
    // En una implementación real, harías una llamada AJAX al servidor
    setTimeout(() => {
        const horas = [
            '09:00', '10:00', '11:00', '12:00', 
            '14:00', '15:00', '16:00', '17:00'
        ];
        
        // Simular disponibilidad
        const horasDisponibles = ['09:00', '11:00', '12:00', '15:00', '16:00', '17:00'];
        const horasOcupadas = ['10:00', '14:00'];
        
        let html = `<h3>Disponibilidad para ${fecha}</h3>`;
        html += '<div class="time-slots">';
        
        horas.forEach(hora => {
            const disponible = horasDisponibles.includes(hora);
            html += `
                <div class="time-slot ${disponible ? 'available' : 'unavailable'}">
                    ${hora} ${disponible ? '✓' : '✗'}
                </div>
            `;
        });
        
        html += '</div>';
        html += `<p class="mt-2"><strong>Total horas disponibles:</strong> ${horasDisponibles.length} de ${horas.length}</p>`;
        
        resultsContainer.innerHTML = html;
    }, 800);
}

// Configurar notificaciones
function setupNotifications() {
    // Verificar si hay notificaciones pendientes
    const notificationCount = document.getElementById('notificationCount').textContent;
    
    if (notificationCount > 0) {
        // Mostrar notificación automática después de 2 segundos
        setTimeout(() => {
            showNotification('Tiene recordatorios pendientes', 'Haga clic en la campana para verlos.');
        }, 2000);
    }
}

// Mostrar notificación
function showNotification(title, message) {
    // Crear elemento de notificación toast
    const toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.innerHTML = `
        <div class="toast-header">
            <i class="fas fa-bell"></i>
            <strong>${title}</strong>
            <button class="toast-close">&times;</button>
        </div>
        <div class="toast-body">${message}</div>
    `;
    
    // Estilos para el toast
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        border-left: 4px solid #4361ee;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        width: 300px;
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(toast);
    
    // Auto-eliminar después de 5 segundos
    setTimeout(() => {
        toast.remove();
    }, 5000);
    
    // Botón para cerrar
    toast.querySelector('.toast-close').addEventListener('click', function() {
        toast.remove();
    });
}

// Alternar panel de notificaciones
function toggleNotifications() {
    const panel = document.getElementById('notificationPanel');
    if (panel.style.display === 'block') {
        panel.style.display = 'none';
    } else {
        panel.style.display = 'block';
    }
}

// Cerrar notificaciones
function closeNotifications() {
    document.getElementById('notificationPanel').style.display = 'none';
}

// Funciones para modales
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Ver detalles de cita
function viewAppointment(id) {
    alert(`Viendo detalles de la cita #${id}`);
}

// Editar cita
function editAppointment(id) {
    alert(`Editando cita #${id}`);
}

// Cerrar modales al hacer clic fuera
window.onclick = function(event) {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
};

// Validar formulario antes de enviar
document.getElementById('agendarForm').addEventListener('submit', function(e) {
    // Validaciones básicas
    const nombre = document.getElementById('nombre').value;
    const email = document.getElementById('email').value;
    const fecha = document.getElementById('fecha').value;
    const hora = document.getElementById('hora').value;
    const servicio = document.getElementById('servicio').value;
    
    if (!nombre || !email || !fecha || !hora || !servicio) {
        e.preventDefault();
        alert('Por favor, complete todos los campos obligatorios.');
        return false;
    }
    
    // Validar email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        e.preventDefault();
        alert('Por favor, ingrese un email válido.');
        return false;
    }
    
    // Mostrar mensaje de confirmación
    alert('Cita agendada exitosamente. Se ha enviado un correo de confirmación.');
    return true;
});