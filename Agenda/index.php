<?php
// index.php
require_once 'functions.php';
$citaManager = new CitaManager();

// Procesar agendamiento de cita
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agendar_cita'])) {
    $datos = array(
        'nombre' => $_POST['nombre'],
        'email' => $_POST['email'],
        'telefono' => $_POST['telefono'],
        'fecha' => $_POST['fecha'],
        'hora' => $_POST['hora'],
        'servicio' => $_POST['servicio'],
        'duracion' => 60,
        'notas' => $_POST['notas']
    );
    
    $resultado = $citaManager->agendarCita($datos);
}

// Obtener citas para el mes actual
$mes_actual = isset($_GET['mes']) ? $_GET['mes'] : date('n');
$anio_actual = isset($_GET['anio']) ? $_GET['anio'] : date('Y');
$citas_hoy = $citaManager->getCitasPorFecha(date('Y-m-d'));
$recordatorios = $citaManager->verificarRecordatorios();

// Configuración
$config = $citaManager->getConfiguracion();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendario de Citas Profesional</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">
                <i class="fas fa-calendar-alt"></i>
                <h1>Calendario de Citas</h1>
            </div>
            <div class="user-info">
                <span>Bienvenido, Administrador</span>
                <div class="notification-badge" id="notificationCount"><?php echo count($recordatorios); ?></div>
            </div>
        </header>

        <div class="main-content">
            <aside class="sidebar">
                <div class="sidebar-section">
                    <h3><i class="fas fa-cog"></i> Acciones Rápidas</h3>
                    <button class="btn-primary" onclick="openModal('agendarModal')">
                        <i class="fas fa-plus-circle"></i> Nueva Cita
                    </button>
                    <button class="btn-secondary" onclick="openModal('reportesModal')">
                        <i class="fas fa-chart-bar"></i> Ver Reportes
                    </button>
                    <button class="btn-info" onclick="openModal('disponibilidadModal')">
                        <i class="fas fa-clock"></i> Ver Disponibilidad
                    </button>
                </div>
                
                <div class="sidebar-section">
                    <h3><i class="fas fa-bell"></i> Recordatorios Hoy</h3>
                    <div class="reminders-list">
                        <?php if (count($citas_hoy) > 0): ?>
                            <?php foreach ($citas_hoy as $cita): ?>
                                <div class="reminder-item">
                                    <div class="reminder-time"><?php echo date('H:i', strtotime($cita['hora'])); ?></div>
                                    <div class="reminder-details">
                                        <strong><?php echo htmlspecialchars($cita['nombre_cliente']); ?></strong>
                                        <span><?php echo htmlspecialchars($cita['servicio']); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="no-reminders">No hay citas programadas para hoy</p>
                        <?php endif; ?>
                    </div>
                </div>
            </aside>

            <main class="calendar-section">
                <div class="calendar-header">
                    <div class="month-navigation">
                        <button class="nav-btn" onclick="changeMonth(-1)">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <h2 id="currentMonth"><?php echo date('F Y'); ?></h2>
                        <button class="nav-btn" onclick="changeMonth(1)">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    <div class="calendar-actions">
                        <button class="btn-today" onclick="goToToday()">
                            <i class="fas fa-calendar-day"></i> Hoy
                        </button>
                        <select id="viewSelector" onchange="changeView(this.value)">
                            <option value="month">Vista Mensual</option>
                            <option value="week">Vista Semanal</option>
                            <option value="day">Vista Diaria</option>
                        </select>
                    </div>
                </div>

                <div class="calendar-container">
                    <div class="calendar-weekdays">
                        <div>Dom</div>
                        <div>Lun</div>
                        <div>Mar</div>
                        <div>Mié</div>
                        <div>Jue</div>
                        <div>Vie</div>
                        <div>Sáb</div>
                    </div>
                    <div class="calendar-days" id="calendarDays">
                        <!-- Los días del calendario se generarán con JavaScript -->
                    </div>
                </div>

                <div class="calendar-stats">
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: #4CAF50;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Confirmadas</h3>
                            <p id="confirmedCount">0</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: #2196F3;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Pendientes</h3>
                            <p id="pendingCount">0</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: #FF9800;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Hoy</h3>
                            <p id="todayCount"><?php echo count($citas_hoy); ?></p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background-color: #F44336;">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3>Canceladas</h3>
                            <p id="cancelledCount">0</p>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal para agendar cita -->
    <div id="agendarModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-calendar-plus"></i> Agendar Nueva Cita</h2>
                <span class="close" onclick="closeModal('agendarModal')">&times;</span>
            </div>
            <div class="modal-body">
                <form id="agendarForm" method="POST" action="">
                    <input type="hidden" name="agendar_cita" value="1">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nombre"><i class="fas fa-user"></i> Nombre Completo</label>
                            <input type="text" id="nombre" name="nombre" required>
                        </div>
                        <div class="form-group">
                            <label for="email"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="telefono"><i class="fas fa-phone"></i> Teléfono</label>
                            <input type="text" id="telefono" name="telefono">
                        </div>
                        <div class="form-group">
                            <label for="servicio"><i class="fas fa-concierge-bell"></i> Servicio</label>
                            <select id="servicio" name="servicio" required>
                                <option value="">Seleccione un servicio</option>
                                <option value="Consulta General">Consulta General</option>
                                <option value="Revisión">Revisión</option>
                                <option value="Tratamiento">Tratamiento</option>
                                <option value="Seguimiento">Seguimiento</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fecha"><i class="fas fa-calendar"></i> Fecha</label>
                            <input type="date" id="fecha" name="fecha" required>
                        </div>
                        <div class="form-group">
                            <label for="hora"><i class="fas fa-clock"></i> Hora</label>
                            <select id="hora" name="hora" required>
                                <option value="">Seleccione una hora</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notas"><i class="fas fa-sticky-note"></i> Notas Adicionales</label>
                        <textarea id="notas" name="notas" rows="3"></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn-cancel" onclick="closeModal('agendarModal')">Cancelar</button>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-calendar-check"></i> Agendar Cita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para reportes -->
    <div id="reportesModal" class="modal">
        <div class="modal-content wide-modal">
            <div class="modal-header">
                <h2><i class="fas fa-chart-bar"></i> Reportes de Citas</h2>
                <span class="close" onclick="closeModal('reportesModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div class="report-filters">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fecha_inicio">Fecha Inicio</label>
                            <input type="date" id="fecha_inicio" value="<?php echo date('Y-m-01'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="fecha_fin">Fecha Fin</label>
                            <input type="date" id="fecha_fin" value="<?php echo date('Y-m-t'); ?>">
                        </div>
                        <button class="btn-primary" onclick="loadReports()">
                            <i class="fas fa-filter"></i> Filtrar
                        </button>
                    </div>
                </div>
                
                <div class="report-results">
                    <table id="reportTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Servicio</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Los reportes se cargarán con JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para disponibilidad -->
    <div id="disponibilidadModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-clock"></i> Disponibilidad</h2>
                <span class="close" onclick="closeModal('disponibilidadModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="checkDate">Seleccione una fecha</label>
                    <input type="date" id="checkDate" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <button class="btn-primary" onclick="checkAvailability()">
                    <i class="fas fa-search"></i> Verificar Disponibilidad
                </button>
                
                <div id="availabilityResults" class="availability-results">
                    <!-- Los resultados se mostrarán aquí -->
                </div>
            </div>
        </div>
    </div>

    <!-- Notificaciones flotantes -->
    <div id="notificationPanel" class="notification-panel">
        <div class="notification-header">
            <h3><i class="fas fa-bell"></i> Recordatorios</h3>
            <span class="close" onclick="closeNotifications()">&times;</span>
        </div>
        <div class="notification-body">
            <?php if (count($recordatorios) > 0): ?>
                <?php foreach ($recordatorios as $recordatorio): ?>
                    <div class="notification-item">
                        <div class="notification-icon">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div class="notification-content">
                            <h4>Recordatorio: <?php echo htmlspecialchars($recordatorio['nombre_cliente']); ?></h4>
                            <p>Cita programada para mañana a las <?php echo date('H:i', strtotime($recordatorio['hora'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-notifications">No hay recordatorios pendientes</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>