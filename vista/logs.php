<?php
session_start();

// Configuración de la base de datos
$host = 'localhost';
$dbname = 'juridico';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Error de conexión a la base de datos: " . $e->getMessage());
    die("Error de conexión a la base de datos. Por favor, intente más tarde.");
}

// Obtener la dirección IP del usuario
function obtenerIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

// Obtener registros de inicio de sesión
function obtenerRegistrosSesion($pdo) {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                ls.`nombre_usuario`,
                ls.`ip_address`,
                ls.`fecha_login`,
                ls.`hora_login`,
                r.`Correo Electrónico` as email
            FROM `log_sesiones` ls
            LEFT JOIN `tbl_registro` r ON ls.`nombre_usuario` = r.`Nombre Usuario`
            ORDER BY ls.`fecha_login` DESC, ls.`hora_login` DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        error_log("Error al obtener registros de sesión: " . $e->getMessage());
        return [];
    }
}

// Crear tabla de log_sesiones si no existe
function crearTablaLogSesiones($pdo) {
    try {
        $stmt = $pdo->prepare("
            CREATE TABLE IF NOT EXISTS `log_sesiones` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `nombre_usuario` VARCHAR(255) NOT NULL,
                `ip_address` VARCHAR(45) NOT NULL,
                `fecha_login` DATE NOT NULL,
                `hora_login` TIME NOT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        $stmt->execute();
        return true;
    } catch(PDOException $e) {
        error_log("Error al crear tabla log_sesiones: " . $e->getMessage());
        return false;
    }
}

// Registrar inicio de sesión
function registrarSesion($pdo, $nombre_usuario) {
    // Primero asegurarnos de que la tabla existe
    crearTablaLogSesiones($pdo);
    
    try {
        $ip = obtenerIP();
        $fecha_actual = date('Y-m-d');
        $hora_actual = date('H:i:s');
        
        $stmt = $pdo->prepare("
            INSERT INTO `log_sesiones` (`nombre_usuario`, `ip_address`, `fecha_login`, `hora_login`)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$nombre_usuario, $ip, $fecha_actual, $hora_actual]);
        return true;
    } catch(PDOException $e) {
        error_log("Error al registrar sesión: " . $e->getMessage());
        return false;
    }
}

// Obtener todos los registros
$registros = obtenerRegistrosSesion($pdo);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registros de Inicio de Sesión - Sistema Ruta de Atención DDHH</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #4b6cb7;
            --secondary-color: #182848;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffffffff 0%, #3598eaff 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
        }
        
        .header-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(2, 6, 100, 0.88);
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .card-header {
            background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(2, 6, 100, 0.88);
            overflow: hidden;
            padding: 2rem;
        }
        
        .table th {
            background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
            color: white;
            border: none;
            padding: 1rem;
        }
        
        .table td {
            padding: 1rem;
            vertical-align: middle;
        }
        
        .badge-online {
            background-color: var(--success-color);
        }
        
        .badge-offline {
            background-color: var(--danger-color);
        }
        
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .stats-label {
            color: var(--secondary-color);
            font-weight: 600;
        }
        
        .btn-back {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-back:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-card">
            <div class="card-header">
                <h1 class="h3 mb-0">
                    <i class="fas fa-users me-2"></i>Registros de Inicio de Sesión
                </h1>
                <p class="mb-0 mt-2 opacity-75">Sistema de Información Ruta de Atención DDHH</p>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <div class="stats-number"><?php echo count($registros); ?></div>
                    <div class="stats-label">Total de Registros</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <div class="stats-number"><?php echo count(array_unique(array_column($registros, 'nombre_usuario'))); ?></div>
                    <div class="stats-label">Usuarios Únicos</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <div class="stats-number"><?php echo count(array_unique(array_column($registros, 'ip_address'))); ?></div>
                    <div class="stats-label">IPs Diferentes</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <div class="stats-number"><?php echo date('d/m/Y'); ?></div>
                    <div class="stats-label">Fecha Actual</div>
                </div>
            </div>
        </div>

        <!-- Tabla de registros -->
        <div class="table-container">
            <?php if (empty($registros)): ?>
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    No hay registros de inicio de sesión disponibles.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user me-2"></i>Nombre de Usuario</th>
                                <th><i class="fas fa-envelope me-2"></i>Correo Electrónico</th>
                                <th><i class="fas fa-globe me-2"></i>Dirección IP</th>
                                <th><i class="fas fa-calendar me-2"></i>Fecha</th>
                                <th><i class="fas fa-clock me-2"></i>Hora</th>
                                <th><i class="fas fa-info-circle me-2"></i>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registros as $registro): ?>
                                <tr>
                                    <td>
                                        <i class="fas fa-user-circle me-2 text-primary"></i>
                                        <?php echo htmlspecialchars($registro['nombre_usuario'] ?? 'N/A'); ?>
                                    </td>
                                    <td>
                                        <i class="fas fa-envelope me-2 text-secondary"></i>
                                        <?php echo htmlspecialchars($registro['email'] ?? 'No disponible'); ?>
                                    </td>
                                    <td>
                                        <i class="fas fa-network-wired me-2 text-info"></i>
                                        <?php echo htmlspecialchars($registro['ip_address']); ?>
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar-day me-2 text-success"></i>
                                        <?php echo htmlspecialchars($registro['fecha_login']); ?>
                                    </td>
                                    <td>
                                        <i class="fas fa-clock me-2 text-warning"></i>
                                        <?php echo htmlspecialchars($registro['hora_login']); ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $fecha_registro = $registro['fecha_login'] . ' ' . $registro['hora_login'];
                                        $fecha_actual = date('Y-m-d H:i:s');
                                        $diferencia = strtotime($fecha_actual) - strtotime($fecha_registro);
                                        
                                        if ($diferencia < 3600) { // Menos de 1 hora
                                            echo '<span class="badge badge-online rounded-pill p-2"><i class="fas fa-circle me-1"></i> Reciente</span>';
                                        } else {
                                            echo '<span class="badge badge-offline rounded-pill p-2"><i class="fas fa-circle me-1"></i> Histórico</span>';
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Información de resumen -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Información del Sistema</h6>
                            <small>
                                <strong>Servidor:</strong> <?php echo $_SERVER['SERVER_NAME']; ?><br>
                                <strong>Tu IP:</strong> <?php echo obtenerIP(); ?><br>
                                <strong>Fecha/Hora actual:</strong> <?php echo date('d/m/Y H:i:s'); ?>
                            </small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-secondary">
                            <h6><i class="fas fa-database me-2"></i>Estadísticas de la Tabla</h6>
                            <small>
                                <strong>Registros mostrados:</strong> <?php echo count($registros); ?><br>
                                <strong>Primer registro:</strong> <?php echo end($registros)['fecha_login'] ?? 'N/A'; ?><br>
                                <strong>Último registro:</strong> <?php echo $registros[0]['fecha_login'] ?? 'N/A'; ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Botón de volver -->
            <div class="text-center mt-4">
                <a href="javascript:history.back()" class="btn-back">
                    <i class="fas fa-arrow-left me-1"></i>Volver Atrás
                </a>
                <a href="index.php" class="btn-back ms-2">
                    <i class="fas fa-home me-1"></i>Ir al Inicio
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Agregar funcionalidad de búsqueda
            const searchInput = document.createElement('input');
            searchInput.type = 'text';
            searchInput.placeholder = 'Buscar en registros...';
            searchInput.className = 'form-control mb-3';
            searchInput.style.maxWidth = '300px';
            
            document.querySelector('.table-responsive').parentNode.insertBefore(searchInput, document.querySelector('.table-responsive'));
            
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html>