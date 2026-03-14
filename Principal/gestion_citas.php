<?php
session_start();
include 'includes/conexion.php';

// Verificar si el usuario es administrador
if(!isset($_SESSION['usuario']) || $_SESSION['usuario_rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Procesar acciones
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'dashboard';
$mensaje = '';
$error = '';

// Generar citas automáticamente
if(isset($_POST['generar_citas'])) {
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $tipo_atencion_id = intval($_POST['tipo_atencion']);
    
    // Obtener configuración de disponibilidad
    $sql_config = "SELECT * FROM configuracion_disponibilidad WHERE activo = 1";
    $result_config = $conexion->query($sql_config);
    
    $config_dias = [];
    while($row = $result_config->fetch_assoc()) {
        $config_dias[$row['dia_semana']] = $row;
    }
    
    // Obtener bloques no disponibles
    $sql_bloques = "SELECT * FROM bloques_no_disponibles 
                    WHERE fecha_fin >= '$fecha_inicio' 
                    AND fecha_inicio <= '$fecha_fin'";
    $result_bloques = $conexion->query($sql_bloques);
    
    $bloques = [];
    while($row = $result_bloques->fetch_assoc()) {
        $inicio = new DateTime($row['fecha_inicio']);
        $fin = new DateTime($row['fecha_fin']);
        $intervalo = new DateInterval('P1D');
        $periodo = new DatePeriod($inicio, $intervalo, $fin->modify('+1 day'));
        
        foreach($periodo as $fecha) {
            $bloques[$fecha->format('Y-m-d')] = true;
        }
    }
    
    // Obtener tipo de atención
    $sql_tipo = "SELECT * FROM tipos_atencion WHERE id = $tipo_atencion_id";
    $result_tipo = $conexion->query($sql_tipo);
    $tipo = $result_tipo->fetch_assoc();
    
    // Generar fechas
    $fecha_actual = new DateTime($fecha_inicio);
    $fecha_final = new DateTime($fecha_fin);
    $intervalo = new DateInterval('P1D');
    $periodo = new DatePeriod($fecha_actual, $intervalo, $fecha_final->modify('+1 day'));
    
    $citas_generadas = 0;
    
    foreach($periodo as $fecha) {
        $fecha_str = $fecha->format('Y-m-d');
        $dia_semana = $fecha->format('N') - 1; // 0=Lunes, 1=Martes, etc.
        
        // Verificar si es día no hábil
        if(isset($bloques[$fecha_str])) {
            continue;
        }
        
        // Verificar si hay configuración para este día
        if(!isset($config_dias[$dia_semana])) {
            continue;
        }
        
        $config = $config_dias[$dia_semana];
        
        // Generar horas
        $hora_actual = new DateTime($config['hora_inicio']);
        $hora_fin = new DateTime($config['hora_fin']);
        $intervalo_minutos = $config['intervalo_minutos'];
        
        while($hora_actual <= $hora_fin) {
            $hora_str = $hora_actual->format('H:i');
            
            // Verificar si ya existe la cita
            $check_sql = "SELECT id FROM citas 
                          WHERE fecha = '$fecha_str' 
                          AND hora = '$hora_str' 
                          AND tipo_atencion = '{$tipo['nombre']}'";
            $check_result = $conexion->query($check_sql);
            
            if($check_result->num_rows == 0) {
                $insert_sql = "INSERT INTO citas 
                              (fecha, hora, tipo_atencion, disponible, created_at) 
                              VALUES 
                              ('$fecha_str', '$hora_str', '{$tipo['nombre']}', 1, NOW())";
                if($conexion->query($insert_sql)) {
                    $citas_generadas++;
                }
            }
            
            $hora_actual->modify("+$intervalo_minutos minutes");
        }
    }
    
    $mensaje = "Se generaron $citas_generadas citas exitosamente";
}

// Configurar disponibilidad
if(isset($_POST['guardar_configuracion'])) {
    // Limpiar configuración anterior
    $conexion->query("DELETE FROM configuracion_disponibilidad");
    
    $dias = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
    
    foreach($dias as $index => $dia) {
        if(isset($_POST[$dia . '_activo']) && $_POST[$dia . '_activo'] == 1) {
            $hora_inicio = $_POST[$dia . '_inicio'];
            $hora_fin = $_POST[$dia . '_fin'];
            $intervalo = intval($_POST[$dia . '_intervalo']);
            
            $sql = "INSERT INTO configuracion_disponibilidad 
                    (dia_semana, hora_inicio, hora_fin, intervalo_minutos, activo) 
                    VALUES ($index, '$hora_inicio', '$hora_fin', $intervalo, 1)";
            $conexion->query($sql);
        }
    }
    
    $mensaje = "Configuración guardada exitosamente";
}

// Agregar bloque no disponible
if(isset($_POST['agregar_bloque'])) {
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $motivo = escapar($_POST['motivo']);
    
    $sql = "INSERT INTO bloques_no_disponibles (fecha_inicio, fecha_fin, motivo) 
            VALUES ('$fecha_inicio', '$fecha_fin', '$motivo')";
    
    if($conexion->query($sql)) {
        $mensaje = "Bloque agregado exitosamente";
    } else {
        $error = "Error al agregar bloque";
    }
}

// Eliminar bloque
if(isset($_GET['eliminar_bloque'])) {
    $id = intval($_GET['eliminar_bloque']);
    $sql = "DELETE FROM bloques_no_disponibles WHERE id = $id";
    if($conexion->query($sql)) {
        $mensaje = "Bloque eliminado exitosamente";
    }
}

// Cancelar cita (desde admin)
if(isset($_GET['cancelar_cita'])) {
    $cita_id = intval($_GET['cancelar_cita']);
    
    $sql = "UPDATE citas SET 
            disponible = 1, 
            usuario_id = NULL, 
            nombre = NULL, 
            telefono = NULL, 
            email = NULL 
            WHERE id = $cita_id";
    
    if($conexion->query($sql)) {
        $mensaje = "Cita cancelada exitosamente";
    } else {
        $error = "Error al cancelar la cita";
    }
}

// Obtener estadísticas
$sql_stats = "SELECT 
    COUNT(*) as total_citas,
    SUM(CASE WHEN disponible = 1 THEN 1 ELSE 0 END) as disponibles,
    SUM(CASE WHEN disponible = 0 THEN 1 ELSE 0 END) as ocupadas,
    COUNT(DISTINCT fecha) as dias_con_citas
    FROM citas 
    WHERE fecha >= CURDATE()";
$result_stats = $conexion->query($sql_stats);
$stats = $result_stats->fetch_assoc();

// Obtener citas ocupadas
$sql_ocupadas = "SELECT c.*, u.nombre as usuario_nombre, u.email as usuario_email 
                 FROM citas c 
                 LEFT JOIN usuarios u ON c.usuario_id = u.id 
                 WHERE c.disponible = 0 
                 AND c.fecha >= CURDATE()
                 ORDER BY c.fecha, c.hora";
$result_ocupadas = $conexion->query($sql_ocupadas);

// Obtener configuración actual
$sql_config = "SELECT * FROM configuracion_disponibilidad ORDER BY dia_semana";
$result_config = $conexion->query($sql_config);
$config_dias = [];
while($row = $result_config->fetch_assoc()) {
    $config_dias[$row['dia_semana']] = $row;
}

// Obtener bloques no disponibles
$sql_bloques = "SELECT * FROM bloques_no_disponibles ORDER BY fecha_inicio DESC";
$result_bloques = $conexion->query($sql_bloques);

// Obtener tipos de atención
$sql_tipos = "SELECT * FROM tipos_atencion WHERE activo = 1";
$result_tipos = $conexion->query($sql_tipos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Citas - Panel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-blue: #0055a4;
            --secondary-blue: #0093d7;
            --accent-blue: #002d5a;
            --primary-gray: #58595b;
            --light-gray: #f2f2f2;
            --success-green: #28a745;
            --warning-yellow: #ffc107;
            --danger-red: #dc3545;
        }
        
        body {
            background-color: var(--light-gray);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background: linear-gradient(135deg, var(--accent-blue), var(--primary-blue));
            min-height: 100vh;
            color: white;
            position: sticky;
            top: 0;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 4px 0;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
        }
        
        .main-content {
            padding: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,85,164,0.1);
        }
        
        .stat-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 15px;
        }
        
        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue);
        }
        
        .table-citas {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        
        .table-citas th {
            background: var(--primary-blue);
            color: white;
            font-weight: 500;
            padding: 15px;
        }
        
        .table-citas td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        
        .badge-disponible {
            background: #d4edda;
            color: #155724;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        
        .badge-ocupado {
            background: #cce5ff;
            color: #004085;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        
        .config-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-blue);
        }
        
        .btn-accion {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                position: relative;
            }
            
            .main-content {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="p-4">
                    <h4 class="text-white mb-4">
                        <i class="bi bi-gear-fill me-2"></i>Gestión
                    </h4>
                    <hr class="bg-white opacity-25">
                    <nav class="nav flex-column">
                        <a class="nav-link <?php echo $accion == 'dashboard' ? 'active' : ''; ?>" 
                           href="?accion=dashboard">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                        <a class="nav-link <?php echo $accion == 'generar' ? 'active' : ''; ?>" 
                           href="?accion=generar">
                            <i class="bi bi-calendar-plus"></i> Generar citas
                        </a>
                        <a class="nav-link <?php echo $accion == 'configurar' ? 'active' : ''; ?>" 
                           href="?accion=configurar">
                            <i class="bi bi-gear"></i> Configuración
                        </a>
                        <a class="nav-link <?php echo $accion == 'bloques' ? 'active' : ''; ?>" 
                           href="?accion=bloques">
                            <i class="bi bi-calendar-x"></i> Días no hábiles
                        </a>
                        <a class="nav-link <?php echo $accion == 'citas' ? 'active' : ''; ?>" 
                           href="?accion=citas">
                            <i class="bi bi-calendar-check"></i> Ver todas las citas
                        </a>
                        <hr class="bg-white opacity-25">
                        <a class="nav-link" href="agenda.php">
                            <i class="bi bi-arrow-left"></i> Volver a Agenda
                        </a>
                        <a class="nav-link" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <?php if($mensaje): ?>
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                        <div><?php echo $mensaje; ?></div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>
                        <div><?php echo $error; ?></div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($accion == 'dashboard'): ?>
                    <!-- Dashboard -->
                    <h2 class="mb-4">Dashboard de Gestión</h2>
                    
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="stat-card">
                                <div class="icon" style="background: #e3f2fd; color: var(--primary-blue);">
                                    <i class="bi bi-calendar3"></i>
                                </div>
                                <div class="value"><?php echo $stats['total_citas']; ?></div>
                                <div class="text-muted">Total citas disponibles</div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="stat-card">
                                <div class="icon" style="background: #d4edda; color: var(--success-green);">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div class="value"><?php echo $stats['disponibles']; ?></div>
                                <div class="text-muted">Citas disponibles</div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="stat-card">
                                <div class="icon" style="background: #cce5ff; color: var(--primary-blue);">
                                    <i class="bi bi-person-check"></i>
                                </div>
                                <div class="value"><?php echo $stats['ocupadas']; ?></div>
                                <div class="text-muted">Citas ocupadas</div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <div class="stat-card">
                                <div class="icon" style="background: #fff3cd; color: var(--warning-yellow);">
                                    <i class="bi bi-calendar-week"></i>
                                </div>
                                <div class="value"><?php echo $stats['dias_con_citas']; ?></div>
                                <div class="text-muted">Días con citas</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Últimas citas ocupadas -->
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Últimas citas agendadas</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-citas mb-0">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Hora</th>
                                            <th>Tipo</th>
                                            <th>Usuario</th>
                                            <th>Email</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if($result_ocupadas->num_rows == 0): ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <i class="bi bi-calendar-x fs-1 d-block mb-3 text-muted"></i>
                                                    <p class="text-muted">No hay citas agendadas</p>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php while($cita = $result_ocupadas->fetch_assoc()): ?>
                                                <tr>
                                                    <td><?php echo date('d/m/Y', strtotime($cita['fecha'])); ?></td>
                                                    <td><span class="badge bg-primary"><?php echo $cita['hora']; ?></span></td>
                                                    <td><?php echo $cita['tipo_atencion']; ?></td>
                                                    <td>
                                                        <strong><?php echo $cita['nombre']; ?></strong>
                                                    </td>
                                                    <td><?php echo $cita['email']; ?></td>
                                                    <td>
                                                        <a href="?accion=citas&cancelar_cita=<?php echo $cita['id']; ?>" 
                                                           class="btn btn-sm btn-outline-danger"
                                                           onclick="return confirm('¿Cancelar esta cita?')">
                                                            <i class="bi bi-x-circle"></i> Cancelar
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                <?php elseif($accion == 'generar'): ?>
                    <!-- Generar citas -->
                    <h2 class="mb-4">Generar citas automáticamente</h2>
                    
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Fecha inicio</label>
                                        <input type="date" class="form-control" name="fecha_inicio" 
                                               value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Fecha fin</label>
                                        <input type="date" class="form-control" name="fecha_fin" 
                                               value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Tipo de atención</label>
                                        <select class="form-select" name="tipo_atencion" required>
                                            <?php while($tipo = $result_tipos->fetch_assoc()): ?>
                                                <option value="<?php echo $tipo['id']; ?>">
                                                    <?php echo $tipo['nombre']; ?> (<?php echo $tipo['duracion_minutos']; ?> min)
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle me-2"></i>
                                            Las citas se generarán según la configuración de disponibilidad.
                                            Respeta los días no hábiles configurados.
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <button type="submit" name="generar_citas" class="btn btn-primary">
                                            <i class="bi bi-magic"></i> Generar citas
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                <?php elseif($accion == 'configurar'): ?>
                    <!-- Configurar disponibilidad -->
                    <h2 class="mb-4">Configurar disponibilidad</h2>
                    
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php
                                $dias_espanol = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
                                foreach($dias_espanol as $index => $dia):
                                    $config = isset($config_dias[$index]) ? $config_dias[$index] : null;
                                ?>
                                <div class="config-card">
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="<?php echo strtolower($dia); ?>_activo" 
                                                       id="dia_<?php echo $index; ?>" value="1"
                                                       <?php echo $config ? 'checked' : ''; ?>>
                                                <label class="form-check-label fw-bold" for="dia_<?php echo $index; ?>">
                                                    <?php echo $dia; ?>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-3">
                                            <label class="form-label small">Hora inicio</label>
                                            <input type="time" class="form-control" 
                                                   name="<?php echo strtolower($dia); ?>_inicio"
                                                   value="<?php echo $config ? $config['hora_inicio'] : '08:00'; ?>">
                                        </div>
                                        
                                        <div class="col-md-3">
                                            <label class="form-label small">Hora fin</label>
                                            <input type="time" class="form-control" 
                                                   name="<?php echo strtolower($dia); ?>_fin"
                                                   value="<?php echo $config ? $config['hora_fin'] : '17:00'; ?>">
                                        </div>
                                        
                                        <div class="col-md-2">
                                            <label class="form-label small">Intervalo (min)</label>
                                            <select class="form-select" name="<?php echo strtolower($dia); ?>_intervalo">
                                                <option value="30" <?php echo ($config && $config['intervalo_minutos'] == 30) ? 'selected' : ''; ?>>30 min</option>
                                                <option value="45" <?php echo ($config && $config['intervalo_minutos'] == 45) ? 'selected' : ''; ?>>45 min</option>
                                                <option value="60" <?php echo ($config && $config['intervalo_minutos'] == 60) ? 'selected' : ''; ?>>60 min</option>
                                                <option value="90" <?php echo ($config && $config['intervalo_minutos'] == 90) ? 'selected' : ''; ?>>90 min</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                
                                <button type="submit" name="guardar_configuracion" class="btn btn-primary mt-3">
                                    <i class="bi bi-save"></i> Guardar configuración
                                </button>
                            </form>
                        </div>
                    </div>
                    
                <?php elseif($accion == 'bloques'): ?>
                    <!-- Días no hábiles -->
                    <h2 class="mb-4">Gestionar días no hábiles</h2>
                    
                    <div class="row">
                        <div class="col-md-5">
                            <div class="card">
                                <div class="card-header bg-white">
                                    <h5 class="mb-0">Agregar bloque</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="">
                                        <div class="mb-3">
                                            <label class="form-label">Fecha inicio</label>
                                            <input type="date" class="form-control" name="fecha_inicio" 
                                                   min="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Fecha fin</label>
                                            <input type="date" class="form-control" name="fecha_fin" 
                                                   min="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Motivo</label>
                                            <input type="text" class="form-control" name="motivo" 
                                                   placeholder="Ej: Festivo, mantenimiento, etc.">
                                        </div>
                                        
                                        <button type="submit" name="agregar_bloque" class="btn btn-primary">
                                            <i class="bi bi-plus-circle"></i> Agregar bloque
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-7">
                            <div class="card">
                                <div class="card-header bg-white">
                                    <h5 class="mb-0">Bloques actuales</h5>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>Fecha inicio</th>
                                                    <th>Fecha fin</th>
                                                    <th>Motivo</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if($result_bloques->num_rows == 0): ?>
                                                    <tr>
                                                        <td colspan="4" class="text-center py-4">
                                                            <p class="text-muted mb-0">No hay bloques configurados</p>
                                                        </td>
                                                    </tr>
                                                <?php else: ?>
                                                    <?php while($bloque = $result_bloques->fetch_assoc()): ?>
                                                        <tr>
                                                            <td><?php echo date('d/m/Y', strtotime($bloque['fecha_inicio'])); ?></td>
                                                            <td><?php echo date('d/m/Y', strtotime($bloque['fecha_fin'])); ?></td>
                                                            <td><?php echo $bloque['motivo'] ?: 'Sin motivo'; ?></td>
                                                            <td>
                                                                <a href="?accion=bloques&eliminar_bloque=<?php echo $bloque['id']; ?>" 
                                                                   class="btn btn-sm btn-outline-danger"
                                                                   onclick="return confirm('¿Eliminar este bloque?')">
                                                                    <i class="bi bi-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endwhile; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                <?php elseif($accion == 'citas'): ?>
                    <!-- Ver todas las citas -->
                    <h2 class="mb-4">Todas las citas</h2>
                    
                    <?php
                    // Obtener todas las citas
                    $sql_todas = "SELECT c.*, u.nombre as usuario_nombre, u.email as usuario_email 
                                 FROM citas c 
                                 LEFT JOIN usuarios u ON c.usuario_id = u.id 
                                 WHERE c.fecha >= CURDATE()
                                 ORDER BY c.fecha, c.hora";
                    $result_todas = $conexion->query($sql_todas);
                    ?>
                    
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-citas mb-0">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Hora</th>
                                            <th>Tipo</th>
                                            <th>Estado</th>
                                            <th>Usuario</th>
                                            <th>Contacto</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if($result_todas->num_rows == 0): ?>
                                            <tr>
                                                <td colspan="7" class="text-center py-4">
                                                    <i class="bi bi-calendar-x fs-1 d-block mb-3 text-muted"></i>
                                                    <p class="text-muted">No hay citas programadas</p>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php while($cita = $result_todas->fetch_assoc()): ?>
                                                <tr>
                                                    <td><?php echo date('d/m/Y', strtotime($cita['fecha'])); ?></td>
                                                    <td><span class="badge bg-primary"><?php echo $cita['hora']; ?></span></td>
                                                    <td><?php echo $cita['tipo_atencion']; ?></td>
                                                    <td>
                                                        <?php if($cita['disponible']): ?>
                                                            <span class="badge-disponible">
                                                                <i class="bi bi-check-circle"></i> Disponible
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge-ocupado">
                                                                <i class="bi bi-person-check"></i> Ocupada
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $cita['nombre'] ?: '-'; ?>
                                                    </td>
                                                    <td>
                                                        <?php if($cita['email']): ?>
                                                            <small><?php echo $cita['email']; ?><br>
                                                            <?php echo $cita['telefono']; ?></small>
                                                        <?php else: ?>
                                                            -
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if(!$cita['disponible']): ?>
                                                            <a href="?accion=citas&cancelar_cita=<?php echo $cita['id']; ?>" 
                                                               class="btn btn-sm btn-outline-danger"
                                                               onclick="return confirm('¿Cancelar esta cita?')">
                                                                <i class="bi bi-x-circle"></i> Cancelar
                                                            </a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>