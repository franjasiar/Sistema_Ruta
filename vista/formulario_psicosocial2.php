<?php
// Configuración de conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "juridico";

// Inicializar variables
$mensaje_exito = $mensaje_error = "";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Procesar el formulario cuando se envíe
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Función para sanitizar datos
    function sanitizar($dato) {
        if ($dato === null || $dato === '') {
            return null;
        }
        $dato = trim($dato);
        $dato = stripslashes($dato);
        $dato = htmlspecialchars($dato);
        return $dato;
    }
    
    // Sanitizar todos los datos del POST
    $fecha_atencion       = isset($_POST['fecha_atencion']) ? sanitizar($_POST['fecha_atencion']) : null;
    $profesional          = isset($_POST['profesional']) ? sanitizar($_POST['profesional']) : null;
    $medio_atencion       = isset($_POST['medio_atencion']) ? sanitizar($_POST['medio_atencion']) : null;
    $nombre               = isset($_POST['nombre']) ? sanitizar($_POST['nombre']) : null;
    $nombre_identitario   = isset($_POST['nombre_identitario']) ? sanitizar($_POST['nombre_identitario']) : null;
    $edad                 = isset($_POST['edad']) ? intval($_POST['edad']) : null;
    $direccion            = isset($_POST['direccion']) ? sanitizar($_POST['direccion']) : null;
    $barrio               = isset($_POST['barrio']) ? sanitizar($_POST['barrio']) : null;
    $comuna               = isset($_POST['comuna']) ? sanitizar($_POST['comuna']) : null;
    $municipio            = isset($_POST['municipio']) ? sanitizar($_POST['municipio']) : null;
    $departamento         = isset($_POST['departamento']) ? sanitizar($_POST['departamento']) : null;
    $contacto             = isset($_POST['contacto']) ? sanitizar($_POST['contacto']) : null;
    $email                = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : null;
    $grupo_etnico         = isset($_POST['grupo_etnico']) ? sanitizar($_POST['grupo_etnico']) : null;
    $otro_grupo_etnico    = isset($_POST['otro_grupo_etnico']) ? sanitizar($_POST['otro_grupo_etnico']) : null;
    $sexo                 = isset($_POST['sexo']) ? sanitizar($_POST['sexo']) : null;
    $otro_sexo            = isset($_POST['otro_sexo']) ? sanitizar($_POST['otro_sexo']) : null;
    $genero               = isset($_POST['genero']) ? sanitizar($_POST['genero']) : null;
    $otro_genero          = isset($_POST['otro_genero']) ? sanitizar($_POST['otro_genero']) : null;
    $ambito_liderazgo     = isset($_POST['ambito_liderazgo']) ? sanitizar($_POST['ambito_liderazgo']) : null;
    $composicion_familiar = isset($_POST['composicion_familiar']) ? sanitizar($_POST['composicion_familiar']) : null;
    $red_apoyo            = isset($_POST['red_apoyo']) ? sanitizar($_POST['red_apoyo']) : null;
    $contactos_emergencia = isset($_POST['contactos_emergencia']) ? sanitizar($_POST['contactos_emergencia']) : null;
    $detalle_atencion     = isset($_POST['detalle_atencion']) ? sanitizar($_POST['detalle_atencion']) : null;
    $gestiones            = isset($_POST['gestiones']) ? sanitizar($_POST['gestiones']) : null;
    $recomendaciones      = isset($_POST['recomendaciones']) ? sanitizar($_POST['recomendaciones']) : null;
    $observaciones        = isset($_POST['observaciones']) ? sanitizar($_POST['observaciones']) : null;
    $hora_inicio          = isset($_POST['hora_inicio']) ? sanitizar($_POST['hora_inicio']) : null;
    $hora_cierre          = isset($_POST['hora_cierre']) ? sanitizar($_POST['hora_cierre']) : null;
    
    // Validaciones básicas
    $errores = [];
    
    if (empty($fecha_atencion)) $errores[] = "La fecha de atención es obligatoria";
    if (empty($profesional)) $errores[] = "El profesional es obligatorio";
    if (empty($medio_atencion)) $errores[] = "El medio de atención es obligatorio";
    if (empty($nombre)) $errores[] = "El nombre es obligatorio";
    if (empty($edad) || $edad < 0 || $edad > 120) $errores[] = "La edad debe ser entre 0 y 120 años";
    if (empty($direccion)) $errores[] = "La dirección es obligatoria";
    if (empty($barrio)) $errores[] = "El barrio es obligatorio";
    if (empty($comuna)) $errores[] = "La comuna es obligatoria";
    if (empty($municipio)) $errores[] = "El municipio es obligatorio";
    if (empty($departamento)) $errores[] = "El departamento es obligatorio";
    if (empty($contacto)) $errores[] = "El número de contacto es obligatorio";
    if (empty($sexo)) $errores[] = "El sexo es obligatorio";
    if (empty($genero)) $errores[] = "El género es obligatorio";
    if (empty($grupo_etnico)) $errores[] = "El grupo étnico es obligatorio";
    if (empty($ambito_liderazgo)) $errores[] = "El ámbito de liderazgo es obligatorio";
    if (empty($composicion_familiar)) $errores[] = "La composición familiar es obligatoria";
    if (empty($red_apoyo)) $errores[] = "La red de apoyo es obligatoria";
    if (empty($contactos_emergencia)) $errores[] = "Los contactos de emergencia son obligatorios";
    if (empty($detalle_atencion)) $errores[] = "El detalle de atención es obligatorio";
    if (empty($gestiones)) $errores[] = "Las gestiones realizadas son obligatorias";
    if (empty($recomendaciones)) $errores[] = "Las recomendaciones son obligatorias";
    if (empty($hora_inicio)) $errores[] = "La hora de inicio es obligatoria";
    if (empty($hora_cierre)) $errores[] = "La hora de cierre es obligatoria";
    
    // Validar fecha futura
    if (!empty($fecha_atencion)) {
        $selectedDate = new DateTime($fecha_atencion);
        $today = new DateTime();
        if ($selectedDate > $today) {
            $errores[] = "La fecha de atención no puede ser futura";
        }
    }
    
    // Si no hay errores, proceder con la inserción
    if (empty($errores)) {
        // Preparar consulta con sentencias preparadas
        $sql = "INSERT INTO `tbl_psicosocial`(
            `Fecha Atención`, `Profesional que Atiende`, `Medio de Atención`,
            `Nombre`, `Nombre Identitario`, `Edad`, `Dirección`, `Barrio`, `Comuna`, 
            `Municipio`, `Departamento`, `Número de Contacto`, `Correo Electrónico`, 
            `Grupo Étnico`, `Otro Grupo Étnico`, `Sexo`, `Otro Sexo`, `Género`, 
            `Otro Género`, `Ámbito Liderazgo`, `Composición Familiar`, `Red de Apoyo`, 
            `Contactos de Emergencia`, `Detalle Atención`, `Gestiones`, `Recomendaciones`, 
            `Observaciones`, `Hora de Inicio`, `Hora de Cierre`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param(
                "sssssisssssssssssssssssssssss", 
                $fecha_atencion, $profesional, $medio_atencion, $nombre, 
                $nombre_identitario, $edad, $direccion, $barrio, $comuna, 
                $municipio, $departamento, $contacto, $email, $grupo_etnico, 
                $otro_grupo_etnico, $sexo, $otro_sexo, $genero, $otro_genero, 
                $ambito_liderazgo, $composicion_familiar, $red_apoyo, 
                $contactos_emergencia, $detalle_atencion, $gestiones, 
                $recomendaciones, $observaciones, $hora_inicio, $hora_cierre
            );
            
            if ($stmt->execute()) {
                $mensaje_exito = "Registro guardado exitosamente.";
                // Limpiar el formulario después de guardar exitosamente
                echo '<script>document.getElementById("psicosocialForm").reset();</script>';
            } else {
                $mensaje_error = "Error al guardar el registro: " . $stmt->error;
            }
            
            $stmt->close();
        } else {
            $mensaje_error = "Error en la preparación de la consulta: " . $conn->error;
        }
    } else {
        $mensaje_error = "Errores de validación:<br>" . implode("<br>", $errores);
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Psicosocial</title>
    <style>
        :root {
            --color-primary: #0c4987ff;
            --color-secondary: #145b8bff;
            --color-accent: #e74c3c;
            --color-background: #f9f9f9;
            --color-text: #333;
            --color-border: #ddd;
            --color-warning: #ffc107;
            --color-info: #17a2b8;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--color-text);
            background-color: var(--color-background);
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            text-align: center;
            color: var(--color-primary);
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--color-secondary);
        }
        
        .form-section {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--color-border);
        }
        
        .form-section h2 {
            color: var(--color-secondary);
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .required::after {
            content: " *";
            color: var(--color-accent);
        }
        
        input[type="text"],
        input[type="date"],
        input[type="time"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--color-border);
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 5px rgba(12, 73, 135, 0.3);
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        
        .form-col {
            flex: 1;
            padding: 0 10px;
            min-width: 200px;
        }
        
        .btn {
            background-color: var(--color-primary);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            margin: 5px;
        }
        
        .btn:hover {
            background-color: #0a3a6d;
            color: white;
        }
        
        .btn-warning {
            background-color: var(--color-warning);
            color: #212529;
        }
        
        .btn-warning:hover {
            background-color: #e0a800;
            color: #212529;
        }
        
        .btn-outline-info {
            background-color: transparent;
            border: 2px solid var(--color-info);
            color: var(--color-info);
        }
        
        .btn-outline-info:hover {
            background-color: var(--color-info);
            color: white;
        }
        
        .btn-container {
            text-align: center;
            margin-top: 20px;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .conditional-field {
            display: none;
        }
        
        @media (max-width: 768px) {
            .form-col {
                flex: 100%;
            }
            
            .container {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Formulario de Atención Psicosocial</h1>
        
        <?php if (isset($mensaje_exito)): ?>
            <div class="alert alert-success"><?php echo $mensaje_exito; ?></div>
        <?php endif; ?>
        
        <?php if (isset($mensaje_error)): ?>
            <div class="alert alert-error"><?php echo $mensaje_error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" id="psicosocialForm">
            <!-- Sección 1: Información básica de la atención -->
            <div class="form-section">
                <h2>Datos de la Atención</h2>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="fecha_atencion" class="required">Fecha de Recepción:</label>
                            <input type="date" id="fecha_atencion" name="fecha_atencion" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="profesional" class="required">Profesional que Atiende:</label>
                            <input type="text" id="profesional" name="profesional" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="medio_atencion" class="required">Medio de Atención:</label>
                            <select id="medio_atencion" name="medio_atencion" required>
                                <option value="">Seleccione...</option>
                                <option value="Presencial">Presencial</option>
                                <option value="Virtual">Virtual</option>
                                <option value="Telefónico">Telefónico</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="hora_inicio" class="required">Hora de Inicio:</label>
                            <input type="time" id="hora_inicio" name="hora_inicio" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="hora_cierre" class="required">Hora de Cierre:</label>
                            <input type="time" id="hora_cierre" name="hora_cierre" required>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sección 2: Información personal -->
            <div class="form-section">
                <h2>Información Personal</h2>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="nombre" class="required">Nombre:</label>
                            <input type="text" id="nombre" name="nombre" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="nombre_identitario">Nombre Identitario:</label>
                            <input type="text" id="nombre_identitario" name="nombre_identitario">
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="edad" class="required">Edad:</label>
                            <input type="number" id="edad" name="edad" min="0" max="120" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="sexo" class="required">Sexo:</label>
                            <select id="sexo" name="sexo" required>
                                <option value="">Seleccione...</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="Intersexual">Intersexual</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col conditional-field" id="otro_sexo_container">
                        <div class="form-group">
                            <label for="otro_sexo">Especifique otro sexo:</label>
                            <input type="text" id="otro_sexo" name="otro_sexo">
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="genero" class="required">Género:</label>
                            <select id="genero" name="genero" required>
                                <option value="">Seleccione...</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="No binario">No binario</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col conditional-field" id="otro_genero_container">
                        <div class="form-group">
                            <label for="otro_genero">Especifique otro género:</label>
                            <input type="text" id="otro_genero" name="otro_genero">
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="grupo_etnico" class="required">Grupo Étnico:</label>
                            <select id="grupo_etnico" name="grupo_etnico" required>
                                <option value="">Seleccione...</option>
                                <option value="Afrodescendiente">Afrodescendiente</option>
                                <option value="Indígena">Indígena</option>
                                <option value="Gitano/Rrom">Gitano/Rrom</option>
                                <option value="Raizal">Raizal</option>
                                <option value="Palenquero">Palenquero</option>
                                <option value="Mestizo">Mestizo</option>
                                <option value="Ninguno">Ninguno</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col conditional-field" id="otro_grupo_etnico_container">
                        <div class="form-group">
                            <label for="otro_grupo_etnico">Especifique otro grupo étnico:</label>
                            <input type="text" id="otro_grupo_etnico" name="otro_grupo_etnico">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sección 3: Información de contacto -->
            <div class="form-section">
                <h2>Información de Contacto</h2>
                <div class="form-group">
                    <label for="direccion" class="required">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" required>
                </div>
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="barrio" class="required">Barrio:</label>
                            <input type="text" id="barrio" name="barrio" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="comuna" class="required">Comuna o Territorio:</label>
                    <select name="comuna" id="comuna" class="form-control custom-select" required>
                        <option value="" selected disabled>Seleccione la opción</option>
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
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="municipio" class="required">Municipio:</label>
                            <input type="text" id="municipio" name="municipio" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="departamento" class="required">Departamento:</label>
                    <select name="departamento" id="departamento" class="form-control custom-select" required>
                        <option value="" selected disabled>Seleccione la opcion</option>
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
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label for="contacto" class="required">Número de Contacto:</label>
                            <input type="tel" id="contacto" name="contacto" required>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label for="email">Correo Electrónico:</label>
                            <input type="email" id="email" name="email">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sección 4: Información psicosocial -->
            <div class="form-section">
                <h2>Información Psicosocial</h2>
                <div class="form-group">
                    <label for="ambito_liderazgo" class="required">Ámbito de Liderazgo:</label>
                    <textarea id="ambito_liderazgo" name="ambito_liderazgo" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="composicion_familiar" class="required">Composición Familiar:</label>
                    <textarea id="composicion_familiar" name="composicion_familiar" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="red_apoyo" class="required">Red de Apoyo:</label>
                    <textarea id="red_apoyo" name="red_apoyo" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="contactos_emergencia" class="required">Contactos de Emergencia:</label>
                    <textarea id="contactos_emergencia" name="contactos_emergencia" required></textarea>
                </div>
            </div>
            
            <!-- Sección 5: Detalles de la atención -->
            <div class="form-section">
                <h2>Detalles de la Atención</h2>
                <div class="form-group">
                    <label for="detalle_atencion" class="required">Detalle de la Atención:</label>
                    <textarea id="detalle_atencion" name="detalle_atencion" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="gestiones" class="required">Gestiones Realizadas:</label>
                    <textarea id="gestiones" name="gestiones" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="recomendaciones" class="required">Recomendaciones:</label>
                    <textarea id="recomendaciones" name="recomendaciones" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="observaciones">Observaciones:</label>
                    <textarea id="observaciones" name="observaciones"></textarea>
                </div>
            </div>
            
            <div class="btn-container">
                <a href="compromiso.php" class="btn btn-warning">Compromiso</a> 
                <a href="remision.php" class="btn btn-outline-info">Remisión</a>  
            </div>
            
            <div class="btn-container">
                <button type="submit" class="btn">Guardar Formulario</button>
            </div>
        </form>
    </div>

    <script>
        // Mostrar/ocultar campos condicionales
        document.getElementById('grupo_etnico').addEventListener('change', function() {
            document.getElementById('otro_grupo_etnico_container').style.display = 
                this.value === 'Otro' ? 'block' : 'none';
        });
        
        document.getElementById('sexo').addEventListener('change', function() {
            document.getElementById('otro_sexo_container').style.display = 
                this.value === 'Otro' ? 'block' : 'none';
        });
        
        document.getElementById('genero').addEventListener('change', function() {
            document.getElementById('otro_genero_container').style.display = 
                this.value === 'Otro' ? 'block' : 'none';
        });
        
        // Establecer fecha actual por defecto
        document.getElementById('fecha_atencion').valueAsDate = new Date();
        
        // Validación de fecha futura
        document.getElementById('fecha_atencion').addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Reset hours for comparison
            
            if (selectedDate > today) {
                alert('La fecha de atención no puede ser futura');
                this.value = '';
            }
        });
        
        // Validación de horas
        document.getElementById('hora_cierre').addEventListener('change', function() {
            const horaInicio = document.getElementById('hora_inicio').value;
            const horaCierre = this.value;
            
            if (horaInicio && horaCierre && horaCierre <= horaInicio) {
                alert('La hora de cierre debe ser posterior a la hora de inicio');
                this.value = '';
            }
        });
    </script>
</body>
<center>
                <li 
                class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>
              </center>
</html>