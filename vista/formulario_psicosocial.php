<?php
session_start(); // INICIO DE SESIÓN

// Configuración de conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "juridico";

// VERIFICAR SI EL USUARIO ESTÁ AUTENTICADO
if (!isset($_SESSION['usuario_id'])) {
    // Si no hay sesión activa, redirigir al login
    header("Location: login.php");
    exit();
}

// CAPTURAR DATOS DEL USUARIO AUTENTICADO
$usuario_registro_id = $_SESSION['usuario_id'];
$usuario_registro_nombre = $_SESSION['nombre_usuario'];
$usuario_registro_rol = $_SESSION['rol'];

// Declaración y captura de variables desde POST con sanitización
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$fecha_atencion       = isset($_POST['fecha_atencion']) ? sanitize_input($_POST['fecha_atencion']) : '';
$profesional          = isset($_POST['profesional']) ? sanitize_input($_POST['profesional']) : '';
$medio_atencion       = isset($_POST['medio_atencion']) ? sanitize_input($_POST['medio_atencion']) : '';
$nombre               = isset($_POST['nombre']) ? sanitize_input($_POST['nombre']) : '';
$nombre_identitario   = isset($_POST['nombre_identitario']) ? sanitize_input($_POST['nombre_identitario']) : '';
$edad                 = isset($_POST['edad']) ? intval($_POST['edad']) : 0;
$direccion            = isset($_POST['direccion']) ? sanitize_input($_POST['direccion']) : '';
$barrio               = isset($_POST['barrio']) ? sanitize_input($_POST['barrio']) : '';
$comuna               = isset($_POST['comuna']) ? sanitize_input($_POST['comuna']) : '';
$municipio            = isset($_POST['municipio']) ? sanitize_input($_POST['municipio']) : '';
$departamento         = isset($_POST['departamento']) ? sanitize_input($_POST['departamento']) : '';
$contacto             = isset($_POST['contacto']) ? sanitize_input($_POST['contacto']) : '';
$email                = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
$grupo_etnico         = isset($_POST['grupo_etnico']) ? sanitize_input($_POST['grupo_etnico']) : '';
$otro_grupo_etnico    = isset($_POST['otro_grupo_etnico']) ? sanitize_input($_POST['otro_grupo_etnico']) : '';
$sexo                 = isset($_POST['sexo']) ? sanitize_input($_POST['sexo']) : '';
$otro_sexo            = isset($_POST['otro_sexo']) ? sanitize_input($_POST['otro_sexo']) : '';
$genero               = isset($_POST['genero']) ? sanitize_input($_POST['genero']) : '';
$otro_genero          = isset($_POST['otro_genero']) ? sanitize_input($_POST['otro_genero']) : '';
$ambito_liderazgo     = isset($_POST['ambito_liderazgo']) ? sanitize_input($_POST['ambito_liderazgo']) : '';
$composicion_familiar = isset($_POST['composicion_familiar']) ? sanitize_input($_POST['composicion_familiar']) : '';
$red_apoyo            = isset($_POST['red_apoyo']) ? sanitize_input($_POST['red_apoyo']) : '';
$contactos_emergencia = isset($_POST['contactos_emergencia']) ? sanitize_input($_POST['contactos_emergencia']) : '';
$detalle_atencion     = isset($_POST['detalle_atencion']) ? sanitize_input($_POST['detalle_atencion']) : '';
$gestiones            = isset($_POST['gestiones']) ? sanitize_input($_POST['gestiones']) : '';
$recomendaciones      = isset($_POST['recomendaciones']) ? sanitize_input($_POST['recomendaciones']) : '';
$observaciones        = isset($_POST['observaciones']) ? sanitize_input($_POST['observaciones']) : '';
$hora_inicio          = isset($_POST['hora_inicio']) ? sanitize_input($_POST['hora_inicio']) : '';
$hora_cierre          = isset($_POST['hora_cierre']) ? sanitize_input($_POST['hora_cierre']) : '';

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Procesar el formulario cuando se envíe
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Usar sentencias preparadas para evitar inyección SQL
    $sql = "INSERT INTO `tbl_psicosocial` (
        `Fecha Atención`, `Profesional que Atiende`, `Medio de Atención`,
        `Nombre`, `Nombre Identitario`, `Edad`, `Dirección`, `Barrio`, `Comuna`, 
        `Municipio`, `Departamento`, `Número de Contacto`, `Correo Electrónico`, 
        `Grupo Étnico`, `Otro Grupo Étnico`, `Sexo`, `Otro Sexo`, `Género`, 
        `Otro Género`, `Ámbito Liderazgo`, `Composición Familiar`, `Red de Apoyo`, 
        `Contactos de Emergencia`, `Detalle Atención`, `Gestiones`, `Recomendaciones`, 
        `Observaciones`, `Hora de Inicio`, `Hora de Cierre`,
        `usuario_registro_id`, `usuario_registro_nombre`
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param(
            "sssssisssssssssssssssssssssssss", 
            $fecha_atencion, $profesional, $medio_atencion, $nombre, 
            $nombre_identitario, $edad, $direccion, $barrio, $comuna, 
            $municipio, $departamento, $contacto, $email, $grupo_etnico, 
            $otro_grupo_etnico, $sexo, $otro_sexo, $genero, $otro_genero, 
            $ambito_liderazgo, $composicion_familiar, $red_apoyo, 
            $contactos_emergencia, $detalle_atencion, $gestiones, 
            $recomendaciones, $observaciones, $hora_inicio, $hora_cierre,
            $usuario_registro_id, $usuario_registro_nombre
        );
        
        if ($stmt->execute()) {
            $mensaje_exito = "Registro guardado exitosamente por " . htmlspecialchars($usuario_registro_nombre) . ".";
        } else {
            $mensaje_error = "Error al ejecutar la consulta: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        $mensaje_error = "Error al preparar la consulta: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Psicosocial - Sistema de Información</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --color-primary: #1a4569;
            --color-secondary: #2c3e50;
            --color-accent: #ffc60a;
            --color-success: #28a745;
            --color-info: #17a2b8;
            --color-light: #f8f9fa;
            --color-dark: #343a40;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .main-header {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .main-header .logo {
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
        }
        
        .user-info-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            border-left: 4px solid var(--color-accent);
        }
        
        .user-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--color-accent) 0%, #e6a500 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .form-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .form-title {
            color: var(--color-primary);
            border-bottom: 3px solid var(--color-accent);
            padding-bottom: 10px;
            margin-bottom: 25px;
            font-weight: 600;
        }
        
        .section-title {
            color: var(--color-secondary);
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 25px 0 15px 0;
            border-left: 5px solid var(--color-primary);
            font-weight: 600;
        }
        
        .form-control, .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--color-accent);
            box-shadow: 0 0 0 0.25rem rgba(255, 198, 10, 0.25);
        }
        
        .form-label {
            font-weight: 500;
            color: var(--color-secondary);
            margin-bottom: 8px;
        }
        
        .required-field::after {
            content: " *";
            color: #dc3545;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 69, 105, 0.3);
        }
        
        .btn-accent {
            background: linear-gradient(135deg, var(--color-accent) 0%, #e6a500 100%);
            border: none;
            color: #333;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-accent:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 198, 10, 0.3);
            color: #333;
        }
        
        .btn-outline-info-custom {
            border: 2px solid var(--color-info);
            color: var(--color-info);
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-outline-info-custom:hover {
            background-color: var(--color-info);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(23, 162, 184, 0.3);
        }
        
        .icon-with-text {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
        }
        
        .alert-success-custom {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 5px solid var(--color-success);
        }
        
        .alert-error-custom {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 5px solid #dc3545;
        }
        
        .form-step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .form-step-indicator::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e0e0e0;
            z-index: 1;
        }
        
        .step {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }
        
        .step-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px auto;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .step.active .step-circle {
            background: var(--color-accent);
            color: #333;
        }
        
        .step-label {
            font-size: 0.85rem;
            color: #666;
            font-weight: 500;
        }
        
        .step.active .step-label {
            color: var(--color-primary);
            font-weight: 600;
        }
        
        .input-group-icon {
            position: relative;
        }
        
        .input-group-icon .form-control {
            padding-left: 45px;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            z-index: 3;
        }
        
        .footer-custom {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            padding: 20px 0;
            margin-top: 30px;
            border-radius: 10px 10px 0 0;
        }
        
        .form-section-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #e9ecef;
        }
        
        @media (max-width: 768px) {
            .form-container {
                padding: 20px;
            }
            
            .form-step-indicator {
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .step {
                flex: 0 0 calc(50% - 10px);
            }
        }
        
        textarea.form-control {
            min-height: 120px;
        }
    </style>
</head>
<body>
    <!-- CABECERA PRINCIPAL -->
    <header class="main-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="index.php" class="logo">
                    <i class="fas fa-hands-helping me-2"></i>Sistema de Información Psicosocial
                </a>
                <div class="d-flex align-items-center">
                    <div class="user-avatar me-2">
                        <?php echo strtoupper(substr($usuario_registro_nombre, 0, 1)); ?>
                    </div>
                    <div class="text-white">
                        <div class="fw-bold"><?php echo htmlspecialchars($usuario_registro_nombre); ?></div>
                        <small class="opacity-75"><?php echo htmlspecialchars($usuario_registro_rol); ?></small>
                    </div>
                    <a href="logout.php" class="btn btn-sm btn-light ms-3">
                        <i class="fas fa-sign-out-alt me-1"></i> Salir
                    </a>
                </div>
            </div>
        </div>
    </header>
    
    <div class="container mt-4">
        <!-- INFORMACIÓN DEL REGISTRADOR -->
        <div class="user-info-card">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Registro realizado por</h6>
                            <h5 class="mb-0 text-primary"><?php echo htmlspecialchars($usuario_registro_nombre); ?></h5>
                            <small class="text-muted"><?php echo htmlspecialchars($usuario_registro_rol); ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="text-muted">
                        <i class="fas fa-calendar-alt me-1"></i>
                        <strong>Fecha:</strong> <?php echo date('d/m/Y'); ?>
                    </div>
                    <div class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        <strong>Hora:</strong> <?php echo date('H:i:s'); ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- MENSAJES DE ALERTA -->
        <?php if (isset($mensaje_exito)): ?>
            <div class="alert alert-success-custom alert-custom d-flex align-items-center">
                <i class="fas fa-check-circle me-3 fs-4"></i>
                <div><?php echo $mensaje_exito; ?></div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($mensaje_error)): ?>
            <div class="alert alert-error-custom alert-custom d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                <div><?php echo $mensaje_error; ?></div>
            </div>
        <?php endif; ?>
        
        <!-- FORMULARIO -->
        <div class="form-container">
            <h1 class="form-title">
                <i class="fas fa-brain me-2"></i>Formulario de Atención Psicosocial
            </h1>
            
            <!-- INDICADOR DE PASOS -->
            <div class="form-step-indicator">
                <div class="step active">
                    <div class="step-circle">1</div>
                    <div class="step-label">Datos Atención</div>
                </div>
                <div class="step">
                    <div class="step-circle">2</div>
                    <div class="step-label">Información Personal</div>
                </div>
                <div class="step">
                    <div class="step-circle">3</div>
                    <div class="step-label">Contacto</div>
                </div>
                <div class="step">
                    <div class="step-circle">4</div>
                    <div class="step-label">Psicosocial</div>
                </div>
                <div class="step">
                    <div class="step-circle">5</div>
                    <div class="step-label">Detalles</div>
                </div>
            </div>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <!-- Campo oculto para el ID del usuario -->
                <input type="hidden" name="usuario_id" value="<?php echo $usuario_registro_id; ?>">
                
                <!-- SECCIÓN 1: DATOS DE LA ATENCIÓN -->
                <div class="section-title">
                    <i class="fas fa-clipboard-list me-2"></i>Datos de la Atención
                </div>
                
                <div class="form-section-card">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="fecha_atencion" class="form-label required-field">
                                <i class="fas fa-calendar-day me-1"></i>Fecha de Recepción
                            </label>
                            <div class="input-group-icon">
                                <input type="date" id="fecha_atencion" name="fecha_atencion" class="form-control" required>
                                <i class="fas fa-calendar input-icon"></i>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="profesional" class="form-label required-field">
                                <i class="fas fa-user-md me-1"></i>Profesional que Atiende
                            </label>
                            <div class="input-group-icon">
                                <input type="text" id="profesional" name="profesional" class="form-control" required>
                                <i class="fas fa-user input-icon"></i>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="medio_atencion" class="form-label required-field">
                                <i class="fas fa-broadcast-tower me-1"></i>Medio de Atención
                            </label>
                            <select id="medio_atencion" name="medio_atencion" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="Presencial">Presencial</option>
                                <option value="Virtual">Virtual</option>
                                <option value="Telefónico">Telefónico</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="hora_inicio" class="form-label required-field">
                                <i class="fas fa-clock me-1"></i>Hora de Inicio
                            </label>
                            <div class="input-group-icon">
                                <input type="time" id="hora_inicio" name="hora_inicio" class="form-control" required>
                                <i class="fas fa-play-circle input-icon"></i>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="hora_cierre" class="form-label required-field">
                                <i class="fas fa-clock me-1"></i>Hora de Cierre
                            </label>
                            <div class="input-group-icon">
                                <input type="time" id="hora_cierre" name="hora_cierre" class="form-control" required>
                                <i class="fas fa-stop-circle input-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- SECCIÓN 2: INFORMACIÓN PERSONAL -->
                <div class="section-title">
                    <i class="fas fa-user-circle me-2"></i>Información Personal
                </div>
                
                <div class="form-section-card">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nombre" class="form-label required-field">
                                <i class="fas fa-user me-1"></i>Nombre Completo
                            </label>
                            <div class="input-group-icon">
                                <input type="text" id="nombre" name="nombre" class="form-control" required>
                                <i class="fas fa-id-card input-icon"></i>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="nombre_identitario" class="form-label">
                                <i class="fas fa-user-tag me-1"></i>Nombre Identitario
                            </label>
                            <input type="text" id="nombre_identitario" name="nombre_identitario" class="form-control">
                        </div>
                        
                        <div class="col-md-3">
                            <label for="edad" class="form-label required-field">
                                <i class="fas fa-birthday-cake me-1"></i>Edad
                            </label>
                            <div class="input-group-icon">
                                <input type="number" id="edad" name="edad" class="form-control" min="0" max="120" required>
                                <i class="fas fa-calendar-alt input-icon"></i>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="sexo" class="form-label required-field">
                                <i class="fas fa-venus-mars me-1"></i>Sexo
                            </label>
                            <select id="sexo" name="sexo" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="Intersexual">Intersexual</option>
                                <option value="otro_sexo">Otro</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="genero" class="form-label required-field">
                                <i class="fas fa-user-friends me-1"></i>Género
                            </label>
                            <select id="genero" name="genero" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="No binario">No binario</option>
                                <option value="otro_genero">Otro</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="grupo_etnico" class="form-label required-field">
                                <i class="fas fa-globe-americas me-1"></i>Grupo Étnico
                            </label>
                            <select id="grupo_etnico" name="grupo_etnico" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="Afrodescendiente">Afrodescendiente</option>
                                <option value="Indígena">Indígena</option>
                                <option value="Gitano/Rrom">Gitano/Rrom</option>
                                <option value="Raizal">Raizal</option>
                                <option value="Palenquero">Palenquero</option>
                                <option value="Mestizo">Mestizo</option>
                                <option value="Ninguno">Ninguno</option>
                                <option value="otro_grupo_etnico">Otro</option>
                            </select>
                        </div>
                        
                        <!-- Campos condicionales -->
                        <div class="col-md-4" id="otro_sexo_container" style="display:none;">
                            <label for="otro_sexo" class="form-label">
                                <i class="fas fa-pen me-1"></i>Especifique otro sexo
                            </label>
                            <input type="text" id="otro_sexo" name="otro_sexo" class="form-control">
                        </div>
                        
                        <div class="col-md-4" id="otro_genero_container" style="display:none;">
                            <label for="otro_genero" class="form-label">
                                <i class="fas fa-pen me-1"></i>Especifique otro género
                            </label>
                            <input type="text" id="otro_genero" name="otro_genero" class="form-control">
                        </div>
                        
                        <div class="col-md-4" id="otro_grupo_etnico_container" style="display:none;">
                            <label for="otro_grupo_etnico" class="form-label">
                                <i class="fas fa-pen me-1"></i>Especifique grupo étnico
                            </label>
                            <input type="text" id="otro_grupo_etnico" name="otro_grupo_etnico" class="form-control">
                        </div>
                    </div>
                </div>
                
                <!-- SECCIÓN 3: INFORMACIÓN DE CONTACTO -->
                <div class="section-title">
                    <i class="fas fa-address-book me-2"></i>Información de Contacto
                </div>
                
                <div class="form-section-card">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="direccion" class="form-label required-field">
                                <i class="fas fa-map-marker-alt me-1"></i>Dirección
                            </label>
                            <div class="input-group-icon">
                                <input type="text" id="direccion" name="direccion" class="form-control" required>
                                <i class="fas fa-home input-icon"></i>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="barrio" class="form-label required-field">
                                <i class="fas fa-map-pin me-1"></i>Barrio
                            </label>
                            <input type="text" id="barrio" name="barrio" class="form-control" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="comuna" class="form-label required-field">
                                <i class="fas fa-map-marked-alt me-1"></i>Comuna o Territorio
                            </label>
                            <select name="comuna" class="form-select" required>
                                <option selected disabled>Seleccione la opción</option>
                                <option>Comuna 1</option>
                                <option>Comuna 2</option>
                                <option>Comuna 3</option>
                                <option>Comuna 4</option>
                                <option>Comuna 5</option>
                                <option>Comuna 6</option>
                                <option>Comuna 7</option>
                                <option>Comuna 8</option>
                                <option>Comuna 9</option>
                                <option>Comuna 10</option>
                                <option>Comuna 11</option>
                                <option>Comuna 12</option>
                                <option>Comuna 13</option>
                                <option>Comuna 14</option>
                                <option>Comuna 15</option>
                                <option>Comuna 16</option>
                                <option>Comuna 17</option>
                                <option>Comuna 18</option>
                                <option>Comuna 19</option>
                                <option>Comuna 20</option>
                                <option>Comuna 21</option>
                                <option>Comuna 22</option>
                                <option>AEU (Área de Expanción Urbana)</option>
                                <option>Navarro</option>
                                <option>El hormiguero</option>
                                <option>Pance</option>
                                <option>La Buitrera</option>
                                <option>Villacarmelo</option>
                                <option>Los Ándes</option>
                                <option>Pichindé</option>
                                <option>La Leonera</option>
                                <option>Felidia</option>
                                <option>El Saladito</option>
                                <option>La Elvira</option>
                                <option>La Castilla</option>
                                <option>La Paz</option>
                                <option>Montebello</option>
                                <option>Golondrinas</option>
                                <option>Área de Protección</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="municipio" class="form-label required-field">
                                <i class="fas fa-city me-1"></i>Municipio
                            </label>
                            <input type="text" id="municipio" name="municipio" class="form-control" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="departamento" class="form-label required-field">
                                <i class="fas fa-flag me-1"></i>Departamento
                            </label>
                            <select name="departamento" class="form-select" required>
                                <option selected disabled>Seleccione la opción</option>
                                <option>Amazonas</option> 
                                <option>Antioquía</option>
                                <option>Arauca</option> 
                                <option>Atlántico</option>
                                <option>Bolívar</option>
                                <option>Boyacá</option>
                                <option>Caldas</option>
                                <option>Caquetá</option>
                                <option>Casanare</option>
                                <option>Cauca</option>
                                <option>Cesar</option>
                                <option>Chocó</option>
                                <option>Córdoba</option>
                                <option>Cundinamarca</option>
                                <option>Guainía</option>
                                <option>Guaviare</option>
                                <option>Huila</option>
                                <option>La Guajira</option>
                                <option>Magdalena</option>
                                <option>Meta</option>
                                <option>Nariño</option>
                                <option>Norte de Santander</option>
                                <option>Putumayo</option>
                                <option>Quindío</option>
                                <option>Risaralda</option>
                                <option>San Andrés y Providencia</option>
                                <option>Santander</option>
                                <option>Sucre</option>
                                <option>Tolima</option>
                                <option>Valle del Cauca</option>
                                <option>Vaupés</option>
                                <option>Vichada</option>                
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="contacto" class="form-label required-field">
                                <i class="fas fa-phone-alt me-1"></i>Número de Contacto
                            </label>
                            <div class="input-group-icon">
                                <input type="tel" id="contacto" name="contacto" class="form-control" required>
                                <i class="fas fa-mobile-alt input-icon"></i>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-1"></i>Correo Electrónico
                            </label>
                            <div class="input-group-icon">
                                <input type="email" id="email" name="email" class="form-control">
                                <i class="fas fa-at input-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- SECCIÓN 4: INFORMACIÓN PSICOSOCIAL -->
                <div class="section-title">
                    <i class="fas fa-brain me-2"></i>Información Psicosocial
                </div>
                
                <div class="form-section-card">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="ambito_liderazgo" class="form-label required-field">
                                <i class="fas fa-users me-1"></i>Ámbito de Liderazgo
                            </label>
                            <textarea id="ambito_liderazgo" name="ambito_liderazgo" class="form-control" rows="4" required></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="composicion_familiar" class="form-label required-field">
                                <i class="fas fa-home me-1"></i>Composición Familiar
                            </label>
                            <textarea id="composicion_familiar" name="composicion_familiar" class="form-control" rows="4" required></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="red_apoyo" class="form-label required-field">
                                <i class="fas fa-hands-helping me-1"></i>Red de Apoyo
                            </label>
                            <textarea id="red_apoyo" name="red_apoyo" class="form-control" rows="4" required></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="contactos_emergencia" class="form-label required-field">
                                <i class="fas fa-phone-square-alt me-1"></i>Contactos de Emergencia
                            </label>
                            <textarea id="contactos_emergencia" name="contactos_emergencia" class="form-control" rows="4" required></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- SECCIÓN 5: DETALLES DE LA ATENCIÓN -->
                <div class="section-title">
                    <i class="fas fa-clipboard-check me-2"></i>Detalles de la Atención
                </div>
                
                <div class="form-section-card">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="detalle_atencion" class="form-label required-field">
                                <i class="fas fa-sticky-note me-1"></i>Detalle de la Atención
                            </label>
                            <textarea id="detalle_atencion" name="detalle_atencion" class="form-control" rows="5" required></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="gestiones" class="form-label required-field">
                                <i class="fas fa-tasks me-1"></i>Gestiones Realizadas
                            </label>
                            <textarea id="gestiones" name="gestiones" class="form-control" rows="5" required></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="recomendaciones" class="form-label required-field">
                                <i class="fas fa-lightbulb me-1"></i>Recomendaciones
                            </label>
                            <textarea id="recomendaciones" name="recomendaciones" class="form-control" rows="5" required></textarea>
                        </div>
                        
                        <div class="col-md-12">
                            <label for="observaciones" class="form-label">
                                <i class="fas fa-eye me-1"></i>Observaciones Adicionales
                            </label>
                            <textarea id="observaciones" name="observaciones" class="form-control" rows="4"></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- BOTONES DE ACCIÓN -->
                <div class="row mt-5">
                    <div class="col-md-8">
                        <div class="d-grid gap-2 d-md-flex">
                            <a href="compromiso.php" class="btn btn-accent">
                                <i class="fas fa-handshake me-2"></i>Compromiso
                            </a>
                            <a href="remision.php" class="btn btn-outline-info-custom">
                                <i class="fas fa-share-square me-2"></i>Remisión
                            </a>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-home me-2"></i>Inicio
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary-custom w-100">
                            <i class="fas fa-save me-2"></i>Guardar Formulario
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- PIE DE PÁGINA -->
        <footer class="footer-custom text-center">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <p class="mb-1">
                            <i class="fas fa-shield-alt me-2"></i>
                            <strong>Sistema de Información de la Ruta Distrital</strong>
                        </p>
                        <p class="mb-1">Atención, Prevención y Protección de DDHH - Área Psicosocial</p>
                        <p class="mb-0">
                            <small><em>© Secretaría de Paz y Cultura Ciudadana</em></small>
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Establecer fecha actual por defecto
        document.getElementById('fecha_atencion').valueAsDate = new Date();
        
        // Establecer hora actual por defecto
        const now = new Date();
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        const currentTime = `${hours}:${minutes}`;
        
        document.getElementById('hora_inicio').value = currentTime;
        
        // Calcular hora de cierre (1 hora después)
        const endTime = new Date(now.getTime() + 60 * 60 * 1000);
        const endHours = endTime.getHours().toString().padStart(2, '0');
        const endMinutes = endTime.getMinutes().toString().padStart(2, '0');
        document.getElementById('hora_cierre').value = `${endHours}:${endMinutes}`;
        
        // Controlar visibilidad de campos "Otro"
        document.getElementById('sexo').addEventListener('change', function() {
            document.getElementById('otro_sexo_container').style.display = 
                this.value === 'otro_sexo' ? 'block' : 'none';
        });
        
        document.getElementById('genero').addEventListener('change', function() {
            document.getElementById('otro_genero_container').style.display = 
                this.value === 'otro_genero' ? 'block' : 'none';
        });
        
        document.getElementById('grupo_etnico').addEventListener('change', function() {
            document.getElementById('otro_grupo_etnico_container').style.display = 
                this.value === 'otro_grupo_etnico' ? 'block' : 'none';
        });
        
        // Validación en tiempo real para campos numéricos
        document.getElementById('edad').addEventListener('input', function() {
            if (this.value < 0) this.value = 0;
            if (this.value > 120) this.value = 120;
        });
        
        // Efecto de scroll suave para las secciones
        document.querySelectorAll('.section-title').forEach(title => {
            title.addEventListener('click', function() {
                const section = this.nextElementSibling;
                section.scrollIntoView({ behavior: 'smooth' });
            });
        });
        
        // Actualizar indicador de pasos al hacer scroll
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('.form-section-card');
            const steps = document.querySelectorAll('.step');
            
            sections.forEach((section, index) => {
                const rect = section.getBoundingClientRect();
                if (rect.top <= 100 && rect.bottom >= 100) {
                    steps.forEach(step => step.classList.remove('active'));
                    steps[index].classList.add('active');
                }
            });
        });
    </script>
</body>
</html>