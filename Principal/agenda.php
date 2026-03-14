<?php
session_start();
include 'includes/conexion.php';

// Función para escapar datos (debes tenerla en tu conexion.php o definirla aquí)
if (!function_exists('escapar')) {
    function escapar($dato) {
        global $conexion;
        return mysqli_real_escape_string($conexion, $dato);
    }
}

// Verificar si el usuario está logueado para agendar
if(isset($_POST['agendar_cita'])) {
    if(!isset($_SESSION['usuario'])) {
        $error = "Debes iniciar sesión para agendar una cita";
    } else {
        $fecha = $_POST['fecha'];
        $hora = $_POST['hora'];
        $tipo_atencion = $_POST['tipo_atencion'];
        $nombre = escapar($_POST['nombre']);
        $telefono = escapar($_POST['telefono']);
        $email = escapar($_POST['email']);
        $usuario_id = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : 0;
        
        // Validar que la fecha no sea anterior a hoy
        $fecha_actual = date('Y-m-d');
        if($fecha < $fecha_actual) {
            $error = "No puedes agendar citas en fechas pasadas";
        } else {
            // Verificar disponibilidad
            $check_sql = "SELECT id FROM citas WHERE fecha = '$fecha' AND hora = '$hora' AND disponible = 1";
            $check_result = $conexion->query($check_sql);
            
            if($check_result->num_rows > 0) {
                // Actualizar la cita como no disponible y asignar al usuario
                $sql = "UPDATE citas SET 
                        disponible = 0, 
                        usuario_id = '$usuario_id',
                        nombre = '$nombre',
                        telefono = '$telefono',
                        email = '$email',
                        tipo_atencion = '$tipo_atencion'
                        WHERE fecha = '$fecha' AND hora = '$hora' LIMIT 1";
                
                if($conexion->query($sql)) {
                    $exito = "¡Cita agendada exitosamente! Te enviaremos un correo de confirmación.";
                    
                    // Aquí podrías enviar un email de confirmación
                    enviarCorreoConfirmacion($email, $nombre, $fecha, $hora, $tipo_atencion);
                } else {
                    $error = "Error al agendar la cita: " . $conexion->error;
                }
            } else {
                $error = "Lo sentimos, ese horario ya no está disponible";
            }
        }
    }
}

// Cancelar cita
if(isset($_GET['cancelar']) && isset($_SESSION['usuario'])) {
    $cita_id = intval($_GET['cancelar']);
    $usuario_id = $_SESSION['usuario_id'];
    
    $sql = "UPDATE citas SET disponible = 1, usuario_id = NULL, nombre = NULL, telefono = NULL, email = NULL 
            WHERE id = $cita_id AND usuario_id = $usuario_id";
    
    if($conexion->query($sql)) {
        $exito = "Cita cancelada exitosamente";
    } else {
        $error = "Error al cancelar la cita";
    }
}

// Obtener citas disponibles
$fecha_inicio = date('Y-m-d');
$fecha_fin = date('Y-m-d', strtotime('+30 days'));

$sql_disponibles = "SELECT * FROM citas 
                   WHERE fecha BETWEEN '$fecha_inicio' AND '$fecha_fin' 
                   AND disponible = 1 
                   ORDER BY fecha, hora";
$result_disponibles = $conexion->query($sql_disponibles);

// Obtener citas del usuario si está logueado
$citas_usuario = [];
if(isset($_SESSION['usuario'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $sql_usuario = "SELECT * FROM citas 
                   WHERE usuario_id = $usuario_id 
                   AND fecha >= '$fecha_inicio'
                   ORDER BY fecha, hora";
    $result_usuario = $conexion->query($sql_usuario);
    
    while($row = $result_usuario->fetch_assoc()) {
        $citas_usuario[] = $row;
    }
}

// Función para enviar correo de confirmación
function enviarCorreoConfirmacion($email, $nombre, $fecha, $hora, $tipo) {
    $asunto = "Confirmación de cita - Secretaría de Derechos Humanos";
    $mensaje = "
    <html>
    <head>
        <title>Confirmación de cita</title>
    </head>
    <body>
        <h2>¡Hola $nombre!</h2>
        <p>Tu cita ha sido confirmada con los siguientes detalles:</p>
        <ul>
            <li><strong>Fecha:</strong> " . date('d/m/Y', strtotime($fecha)) . "</li>
            <li><strong>Hora:</strong> $hora</li>
            <li><strong>Tipo de atención:</strong> $tipo</li>
        </ul>
        <p><strong>Lugar:</strong> Secretaría de Derechos Humanos, Carrera 4 #10-15, Cali</p>
        <p><strong>Importante:</strong> Por favor llega 10 minutos antes de tu cita.</p>
        <hr>
        <p>Si necesitas cancelar o reprogramar, ingresa a nuestra plataforma.</p>
        <p>¡Gracias por confiar en nosotros!</p>
    </body>
    </html>
    ";
    
    // Para enviar correo realmente, descomenta estas líneas y configura tu servidor SMTP
    /*
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: notificaciones@cali.gov.co\r\n";
    
    mail($email, $asunto, $mensaje, $headers);
    */
}

// Generar horarios disponibles
function generarHorariosDisponibles($fecha) {
    global $conexion;
    
    $horarios_base = ['09:00', '10:00', '11:00', '14:00', '15:00', '16:00'];
    $horarios_disponibles = [];
    
    $sql = "SELECT hora FROM citas WHERE fecha = '$fecha' AND disponible = 0";
    $result = $conexion->query($sql);
    
    $ocupados = [];
    while($row = $result->fetch_assoc()) {
        $ocupados[] = $row['hora'];
    }
    
    foreach($horarios_base as $hora) {
        if(!in_array($hora, $ocupados)) {
            $horarios_disponibles[] = $hora;
        }
    }
    
    return $horarios_disponibles;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Atención - Alcaldía de Cali</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
    <style>
        :root {
            --primary-blue: #0055a4;
            --secondary-blue: #0093d7;
            --accent-blue: #002d5a;
            --primary-gray: #58595b;
            --secondary-gray: #a7a9ac;
            --light-gray: #f2f2f2;
            --white: #ffffff;
            --success-green: #28a745;
            --warning-orange: #fd7e14;
            --info-teal: #17a2b8;
            --gradient-1: linear-gradient(135deg, #0055a4, #0093d7);
            --gradient-2: linear-gradient(135deg, #002d5a, #0055a4);
            --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 6px 12px rgba(0, 0, 0, 0.15);
            --shadow-lg: 0 15px 25px rgba(0, 85, 164, 0.2);
        }

        body {
            background-color: var(--light-gray);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Banner decorativo */
        .page-banner {
            background: var(--gradient-1);
            color: var(--white);
            padding: 40px 0;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .page-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            right: -50%;
            bottom: -50%;
            background: radial-gradient(circle at 30% 40%, rgba(255,255,255,0.1) 0%, transparent 30%);
            animation: moveBackground 20s linear infinite;
        }

        @keyframes moveBackground {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(2deg) scale(1.05); }
            100% { transform: rotate(0deg) scale(1); }
        }

        .page-banner h1 {
            position: relative;
            z-index: 2;
            font-weight: 700;
            margin: 0;
        }

        /* Cards mejoradas */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            margin-bottom: 25px;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            background: var(--white);
            border-bottom: 3px solid var(--primary-blue);
            padding: 1rem 1.5rem;
            font-weight: 600;
        }

        .card-header i {
            color: var(--primary-blue);
            margin-right: 8px;
        }

        /* Badges de horarios */
        .horario-badge {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            color: var(--primary-blue);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid transparent;
            display: inline-block;
            margin: 0 5px 10px 0;
            box-shadow: var(--shadow-sm);
        }

        .horario-badge:hover {
            background: var(--gradient-1);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: transparent;
        }

        .horario-badge.disabled {
            background: #e9ecef;
            color: var(--secondary-gray);
            cursor: not-allowed;
            opacity: 0.6;
        }

        .horario-badge.disabled:hover {
            transform: none;
            box-shadow: var(--shadow-sm);
            background: #e9ecef;
            color: var(--secondary-gray);
        }

        /* Calendario */
        .calendario-table {
            border-collapse: separate;
            border-spacing: 0 5px;
            width: 100%;
        }

        .calendario-table th {
            background: var(--primary-blue);
            color: var(--white);
            padding: 12px;
            font-weight: 500;
            text-align: center;
        }

        .calendario-table td {
            background: var(--white);
            padding: 15px 10px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .calendario-table td:hover:not(.empty) {
            border-color: var(--primary-blue);
            transform: scale(0.98);
        }

        .calendario-table td.disponible {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            font-weight: 500;
        }

        .calendario-table td.ocupado {
            background: #f8f9fa;
            color: var(--secondary-gray);
            cursor: not-allowed;
        }

        .calendario-table td.hoy {
            border: 2px solid var(--primary-blue);
            font-weight: 700;
        }

        /* Mis citas */
        .cita-item {
            background: var(--white);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 5px solid var(--success-green);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s;
        }

        .cita-item:hover {
            transform: translateX(5px);
            box-shadow: var(--shadow-md);
        }

        .cita-item .fecha {
            color: var(--primary-blue);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .cita-item .hora {
            background: var(--gradient-1);
            color: var(--white);
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: inline-block;
        }

        /* Botones de navegación del calendario */
        .calendario-nav .btn {
            padding: 4px 12px !important;
            font-size: 0.8rem !important;
            border-radius: 20px;
        }

        .calendario-nav .btn i {
            font-size: 0.7rem !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-banner {
                padding: 30px 0;
            }
            
            .page-banner h1 {
                font-size: 1.8rem;
            }
            
            .horario-badge {
                padding: 6px 12px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Banner de la página -->
<div class="page-banner">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1>
                    <i class="bi bi-calendar-check me-3"></i>
                    Agenda de Atención
                </h1>
                <p class="lead mb-0">Programa tu cita con la Ruta de Atención a Lideres Amenzados</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <!-- Mensajes de alerta -->
            <?php if(isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>
                    <div><?php echo $error; ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if(isset($exito)): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                    <div><?php echo $exito; ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(!isset($_SESSION['usuario'])): ?>
                <!-- Mensaje para usuarios no registrados -->
                <div class="alert alert-info d-flex align-items-center mb-4">
                    <i class="bi bi-info-circle-fill me-3 fs-3"></i>
                    <div>
                        <strong>¿Quieres agendar una cita?</strong><br>
                        Para agendar una cita debes <a href="login.php" class="alert-link">iniciar sesión</a> o <a href="registro.php" class="alert-link">registrarte</a>.
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['usuario']) && !empty($citas_usuario)): ?>
                <!-- Mis citas programadas -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-person-circle"></i> Mis citas programadas
                    </div>
                    <div class="card-body">
                        <?php foreach($citas_usuario as $cita): ?>
                            <div class="cita-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fecha">
                                        <i class="bi bi-calendar-event me-2"></i>
                                        <?php echo date('d/m/Y', strtotime($cita['fecha'])); ?>
                                    </div>
                                    <div class="mt-2">
                                        <span class="hora me-2">
                                            <i class="bi bi-clock me-1"></i>
                                            <?php echo $cita['hora']; ?>
                                        </span>
                                        <span class="text-muted">
                                            <i class="bi bi-tag me-1"></i>
                                            <?php echo $cita['tipo_atencion']; ?>
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <span class="badge bg-success me-3">Confirmada</span>
                                    <a href="?cancelar=<?php echo $cita['id']; ?>" 
                                       class="btn btn-outline-danger btn-sm"
                                       onclick="return confirm('¿Estás seguro de cancelar esta cita?')">
                                        <i class="bi bi-x-circle"></i> Cancelar
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Buscador de citas -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-search"></i> Buscar citas disponibles
                </div>
                <div class="card-body">
                    <form method="GET" action="" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Fecha específica</label>
                            <input type="date" class="form-control" name="fecha_buscar" 
                                   min="<?php echo date('Y-m-d'); ?>" 
                                   value="<?php echo isset($_GET['fecha_buscar']) ? $_GET['fecha_buscar'] : ''; ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tipo de atención</label>
                            <select class="form-select" name="tipo_buscar">
                                <option value="">Todos los tipos</option>
                                <option value="Asesoría jurídica">Asesoría jurídica</option>
                                <option value="Acompañamiento psicosocial">Acompañamiento psicosocial</option>
                                <option value="Orientación en derechos">Orientación en derechos</option>
                                <option value="Protección a líderes">Protección a líderes</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Buscar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Calendario de disponibilidad -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-calendar-month"></i> Calendario de disponibilidad
                </div>
                <div class="card-body">
                    <?php
                    // Generar calendario del mes actual
                    $mes_actual = isset($_GET['mes']) ? intval($_GET['mes']) : date('n');
                    $anio_actual = isset($_GET['anio']) ? intval($_GET['anio']) : date('Y');
                    
                    // Ajustar mes y año
                    if($mes_actual < 1) {
                        $mes_actual = 12;
                        $anio_actual--;
                    }
                    if($mes_actual > 12) {
                        $mes_actual = 1;
                        $anio_actual++;
                    }
                    
                    $primer_dia = mktime(0,0,0, $mes_actual, 1, $anio_actual);
                    $dias_en_mes = date('t', $primer_dia);
                    $dia_semana_inicio = date('w', $primer_dia);
                    $dia_semana_inicio = ($dia_semana_inicio == 0) ? 6 : $dia_semana_inicio - 1;
                    
                    $nombre_mes = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                    ?>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4 calendario-nav">
                        <h4 class="m-0"><?php echo $nombre_mes[$mes_actual-1] . ' ' . $anio_actual; ?></h4>
                        <div>
                            <a href="?mes=<?php echo $mes_actual-1; ?>&anio=<?php echo $anio_actual; ?>" class="btn btn-outline-primary">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                            <a href="?mes=<?php echo date('n'); ?>&anio=<?php echo date('Y'); ?>" class="btn btn-outline-secondary mx-1">
                                <i class="bi bi-calendar"></i> Hoy
                            </a>
                            <a href="?mes=<?php echo $mes_actual+1; ?>&anio=<?php echo $anio_actual; ?>" class="btn btn-outline-primary">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table calendario-table">
                            <thead>
                                <tr>
                                    <th>L</th>
                                    <th>M</th>
                                    <th>M</th>
                                    <th>J</th>
                                    <th>V</th>
                                    <th>S</th>
                                    <th>D</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $dia = 1;
                                $fecha_actual_sistema = date('Y-m-d');
                                
                                // Obtener disponibilidad por fecha
                                $sql_disponibilidad = "SELECT fecha, COUNT(*) as total 
                                                      FROM citas 
                                                      WHERE fecha BETWEEN '$anio_actual-$mes_actual-01' AND '$anio_actual-$mes_actual-$dias_en_mes'
                                                      AND disponible = 1
                                                      GROUP BY fecha";
                                $result_disponibilidad = $conexion->query($sql_disponibilidad);
                                $disponibilidad = [];
                                while($row = $result_disponibilidad->fetch_assoc()) {
                                    $disponibilidad[$row['fecha']] = $row['total'];
                                }
                                
                                echo '<tr>';
                                for($i = 0; $i < $dia_semana_inicio; $i++) {
                                    echo '<td class="empty"></td>';
                                }
                                
                                while($dia <= $dias_en_mes) {
                                    if($dia_semana_inicio > 6) {
                                        $dia_semana_inicio = 0;
                                        echo '</tr><tr>';
                                    }
                                    
                                    $fecha_celda = "$anio_actual-$mes_actual-" . str_pad($dia, 2, '0', STR_PAD_LEFT);
                                    $clases = [];
                                    
                                    if($fecha_celda == $fecha_actual_sistema) {
                                        $clases[] = 'hoy';
                                    }
                                    
                                    if(isset($disponibilidad[$fecha_celda]) && $disponibilidad[$fecha_celda] > 0) {
                                        $clases[] = 'disponible';
                                    } elseif($fecha_celda < $fecha_actual_sistema) {
                                        $clases[] = 'ocupado';
                                    }
                                    
                                    echo '<td class="' . implode(' ', $clases) . '" onclick="seleccionarFecha(\'' . $fecha_celda . '\', ' . (isset($disponibilidad[$fecha_celda]) ? $disponibilidad[$fecha_celda] : 0) . ')">';
                                    echo $dia;
                                    if(isset($disponibilidad[$fecha_celda]) && $disponibilidad[$fecha_celda] > 0) {
                                        echo '<br><small class="badge bg-success">' . $disponibilidad[$fecha_celda] . ' citas</small>';
                                    }
                                    echo '</td>';
                                    
                                    $dia++;
                                    $dia_semana_inicio++;
                                }
                                
                                while($dia_semana_inicio <= 6) {
                                    echo '<td class="empty"></td>';
                                    $dia_semana_inicio++;
                                }
                                
                                echo '</tr>';
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Citas disponibles -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-clock-history"></i> Citas disponibles próximamente
                </div>
                <div class="card-body">
                    <?php if($result_disponibles->num_rows == 0): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x fs-1 text-muted d-block mb-3"></i>
                            <h5 class="text-muted">No hay citas disponibles en los próximos 30 días</h5>
                            <p class="text-muted">Por favor, intenta más tarde o contacta con la Subsecretaría de DDHH.</p>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php 
                            $fechas_mostradas = [];
                            while($cita = $result_disponibles->fetch_assoc()): 
                                if(in_array($cita['fecha'], $fechas_mostradas)) continue;
                                $fechas_mostradas[] = $cita['fecha'];
                                $horarios_disponibles = generarHorariosDisponibles($cita['fecha']);
                            ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-primary text-white rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-calendar-event fs-4"></i>
                                            </div>
                                            <div>
                                                <h6 class="card-title text-primary mb-1">
                                                    <?php echo date('d/m/Y', strtotime($cita['fecha'])); ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="bi bi-tag"></i> <?php echo $cita['tipo_atencion']; ?>
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <p class="card-text">
                                            <strong>Horarios disponibles:</strong>
                                        </p>
                                        
                                        <div class="mb-3">
                                            <?php foreach($horarios_disponibles as $hora): ?>
                                                <?php if(isset($_SESSION['usuario'])): ?>
                                                    <span class="horario-badge" 
                                                          onclick="agendarCita('<?php echo $cita['fecha']; ?>', '<?php echo $hora; ?>', '<?php echo $cita['tipo_atencion']; ?>')">
                                                        <i class="bi bi-clock me-1"></i>
                                                        <?php echo $hora; ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="horario-badge" 
                                                          onclick="window.location.href='login.php'">
                                                        <i class="bi bi-clock me-1"></i>
                                                        <?php echo $hora; ?>
                                                    </span>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                        
                                        <?php if(!isset($_SESSION['usuario'])): ?>
                                            <div class="alert alert-warning py-2 mb-0">
                                                <small>
                                                    <i class="bi bi-exclamation-triangle"></i>
                                                    <a href="login.php" class="alert-link">Inicia sesión</a> para agendar
                                                </small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para agendar cita -->
<div class="modal fade" id="modalAgendar" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-calendar-plus me-2"></i>Agendar cita
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" onsubmit="return validarFormularioAgenda()">
                <div class="modal-body">
                    <?php if(!isset($_SESSION['usuario'])): ?>
                        <div class="alert alert-warning d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>
                            <div>
                                <strong>Inicia sesión para continuar</strong><br>
                                Debes <a href="login.php" class="alert-link">iniciar sesión</a> para agendar una cita.
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <input type="hidden" name="agendar_cita" value="1">
                    <input type="hidden" name="fecha" id="modal_fecha">
                    <input type="hidden" name="hora" id="modal_hora">
                    <input type="hidden" name="tipo_atencion" id="modal_tipo">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha seleccionada</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                <input type="text" class="form-control" id="modal_fecha_text" readonly>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Hora seleccionada</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-clock"></i></span>
                                <input type="text" class="form-control" id="modal_hora_text" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tipo de atención</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" class="form-control" id="modal_tipo_text" readonly>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre completo *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" name="nombre" 
                                       value="<?php echo isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : ''; ?>" 
                                       <?php echo isset($_SESSION['usuario']) ? 'required' : 'disabled'; ?>>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="tel" class="form-control" name="telefono" 
                                       value="<?php echo isset($_SESSION['usuario_telefono']) ? $_SESSION['usuario_telefono'] : ''; ?>" 
                                       <?php echo isset($_SESSION['usuario']) ? 'required' : 'disabled'; ?>>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" name="email" 
                                   value="<?php echo isset($_SESSION['usuario_email']) ? $_SESSION['usuario_email'] : ''; ?>" 
                                   <?php echo isset($_SESSION['usuario']) ? 'required' : 'disabled'; ?>>
                        </div>
                    </div>
                    
                    <div class="alert alert-info d-flex align-items-center">
                        <i class="bi bi-info-circle-fill me-2 fs-4"></i>
                        <div>
                            <strong>Importante:</strong> Por favor llega 10 minutos antes de tu cita. 
                            Si necesitas cancelar, puedes hacerlo desde "Mis citas".
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <?php if(isset($_SESSION['usuario'])): ?>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Confirmar cita
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function seleccionarFecha(fecha, disponibles) {
    if(disponibles > 0) {
        alert('Hay ' + disponibles + ' citas disponibles en esta fecha. Revisa la lista de horarios disponibles.');
    } else if(disponibles == 0 && fecha >= '<?php echo date('Y-m-d'); ?>') {
        alert('No hay citas disponibles en esta fecha. Todas las citas están ocupadas.');
    }
}

function agendarCita(fecha, hora, tipo) {
    <?php if(!isset($_SESSION['usuario'])): ?>
        window.location.href = 'login.php';
        return;
    <?php endif; ?>
    
    document.getElementById('modal_fecha').value = fecha;
    document.getElementById('modal_hora').value = hora;
    document.getElementById('modal_tipo').value = tipo;
    
    // Formatear fecha
    const fechaObj = new Date(fecha + 'T00:00:00');
    const fechaFormateada = fechaObj.toLocaleDateString('es-ES', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
    
    document.getElementById('modal_fecha_text').value = fechaFormateada;
    document.getElementById('modal_hora_text').value = hora;
    document.getElementById('modal_tipo_text').value = tipo;
    
    var modal = new bootstrap.Modal(document.getElementById('modalAgendar'));
    modal.show();
}

function validarFormularioAgenda() {
    const nombre = document.querySelector('input[name="nombre"]').value;
    const telefono = document.querySelector('input[name="telefono"]').value;
    const email = document.querySelector('input[name="email"]').value;
    
    if(!nombre || !telefono || !email) {
        alert('Por favor completa todos los campos');
        return false;
    }
    
    // Validar teléfono (solo números, 7-15 dígitos)
    const telefonoRegex = /^[0-9]{7,15}$/;
    if(!telefonoRegex.test(telefono.replace(/[^0-9]/g, ''))) {
        alert('Por favor ingresa un teléfono válido (7-15 dígitos)');
        return false;
    }
    
    // Validar email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailRegex.test(email)) {
        alert('Por favor ingresa un email válido');
        return false;
    }
    
    return confirm('¿Confirmas que deseas agendar esta cita?');
}
</script>

</body>
</html>