<?php
session_start(); // INICIO DE SESIÓN - NUEVO

// Configuración de conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "juridico";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// VERIFICAR SI EL USUARIO ESTÁ AUTENTICADO - NUEVO
if (!isset($_SESSION['usuario_id'])) {
    // Si no hay sesión activa, redirigir al login
    header("Location: login.php");
    exit();
}

// CAPTURAR DATOS DEL USUARIO AUTENTICADO - AJUSTADO según login.php
$usuario_registro_id = $_SESSION['usuario_id'];
$usuario_registro_nombre = $_SESSION['nombre_usuario']; // CAMBIADO de 'usuario_nombre' a 'nombre_usuario'
$usuario_registro_rol = $_SESSION['rol']; // CAMBIADO de 'usuario_rol' a 'rol'

// Inicializar variables
$mensaje = "";
$error = "";

// Captura segura de variables con valor por defecto
$fecha_recepcion        = $_POST['fecha_recepcion']        ?? '';
$realizo_proceso        = $_POST['realizo_proceso']        ?? '';
$entidad                = $_POST['entidad']                ?? '';
$nombre_organizacion    = $_POST['nombre_organizacion']    ?? '';
$razon_social           = $_POST['razon_social']           ?? '';
$personeria_juridica    = $_POST['personeria_juridica']    ?? '';
$nit                    = $_POST['nit']                    ?? '';
$correo_organizacion    = $_POST['correo_organizacion']    ?? '';
$direccion_organizacion = $_POST['direccion_organizacion'] ?? '';
$territorio             = $_POST['territorio']             ?? '';
$municipio_organizacion = $_POST['municipio_organizacion'] ?? '';
$departamento_organizacion = $_POST['departamento_organizacion'] ?? '';
$telefono_organizacion  = $_POST['telefono_organizacion']  ?? '';
$nombre                 = $_POST['nombre']                 ?? '';
$nombre_identitario     = $_POST['nombre_identitario']     ?? '';
$numero_identificacion  = $_POST['numero_identificacion']  ?? '';
$genero                 = $_POST['genero']                 ?? '';
$otro_genero            = $_POST['otro_genero']            ?? '';
$sexo                   = $_POST['sexo']                   ?? '';
$otro_sexo              = $_POST['otro_sexo']              ?? '';
$direccion              = $_POST['direccion']              ?? '';
$comuna                 = $_POST['comuna']                 ?? '';
$municipio              = $_POST['municipio']              ?? '';
$departamento           = $_POST['departamento']           ?? '';
$contacto               = $_POST['contacto']               ?? '';
$email                  = $_POST['email']                  ?? '';
$fecha                  = $_POST['fecha']                  ?? '';
$estado_civil           = $_POST['estado_civil']           ?? '';
$otro_estado_civil      = $_POST['otro_estado_civil']      ?? '';
$grupo_etnico           = $_POST['grupo_etnico']           ?? '';
$otro_grupo_etnico      = $_POST['otro_grupo_etnico']      ?? '';
$discapacidad           = $_POST['discapacidad']           ?? '';
$descripcion_discapacidad = $_POST['descripcion_discapacidad'] ?? '';
$victima                = $_POST['victima']                ?? '';
$numero_registro_victima = $_POST['numero_registro_victima'] ?? '';
$residente              = $_POST['residente']              ?? '';
$parentesco             = $_POST['parentesco']             ?? '';
$edad                   = $_POST['edad']                   ?? 0;
$situacion_riesgo       = $_POST['situacion_riesgo']       ?? '';
$fecha_del_hecho        = $_POST['fecha_del_hecho']        ?? '';
$medio_usado            = $_POST['medio_usado']            ?? '';
$presuntos_autores      = $_POST['presuntos_autores']      ?? '';
$presencia_en_territorio = $_POST['presencia_en_territorio'] ?? '';
$hechos                 = $_POST['hechos']                 ?? '';
$remision_caso          = $_POST['remision_caso']          ?? '';
$entidad_remision       = $_POST['entidad_remision']       ?? '';
$descripcion_entidad    = $_POST['descripcion_entidad']    ?? '';
$seguimiento            = $_POST['seguimiento']            ?? '';
$fecha_respuesta        = $_POST['fecha_respuesta']        ?? '';
$orientacion_psicosocial = $_POST['orientacion_psicosocial'] ?? '';
$relacion_anexos        = $_POST['relacion_anexos']        ?? '';
$anexos                 = $_POST['anexos']                 ?? '';
$proteccion_datos       = $_POST['proteccion_datos']       ?? 0;
$id_formulario          = $_POST['id_formulario']          ?? 0;

// Procesar el formulario cuando se envíe
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger y sanitizar los datos del formulario
    $fecha_recepcion = isset($_POST['fecha_recepcion']) ? $conn->real_escape_string($_POST['fecha_recepcion']) : NULL;
    $realizo_proceso = isset($_POST['realizo_proceso']) ? $conn->real_escape_string($_POST['realizo_proceso']) : NULL;
    $entidad = isset($_POST['entidad']) ? $conn->real_escape_string($_POST['entidad']) : NULL;
    
    // Construir la consulta SQL con el campo de usuario que registra - MODIFICADO
    $sql = "INSERT INTO `formulario`(
        `fecha_recepcion`, `realizo_proceso`, `entidad`, `nombre_organizacion`, `razon_social`, 
        `personeria_juridica`, `nit`, `correo_organizacion`, `direccion_organizacion`, `territorio`, 
        `municipio_organizacion`, `departamento_organizacion`, `telefono_organizacion`, `nombre`, 
        `nombre_identitario`, `numero_identificacion`, `genero`, `otro_genero`, `sexo`, `otro_sexo`, 
        `direccion`, `comuna`, `municipio`, `departamento`, `contacto`, `email`, `fecha`, 
        `estado_civil`, `otro_estado_civil`, `grupo_etnico`, `otro_grupo_etnico`, `discapacidad`, 
        `descripcion_discapacidad`, `victima`, `numero_registro_victima`, `residente`, `parentesco`, 
        `edad`, `situacion_riesgo`, `fecha_del_hecho`, `medio_usado`, `presuntos_autores`, 
        `presencia_en_territorio`, `hechos`, `remision_caso`, `entidad_remision`, `descripcion_entidad`, 
        `seguimiento`, `fecha_respuesta`, `orientacion_psicosocial`, `relacion_anexos`, `anexos`, 
        `proteccion_datos`, `id_formulario`, `usuario_registro_id`, `usuario_registro_nombre`) 
        
        VALUES ('$fecha_recepcion', '$realizo_proceso', '$entidad', '$nombre_organizacion', '$razon_social',
        '$personeria_juridica', '$nit', '$correo_organizacion', '$direccion_organizacion', '$territorio',
        '$municipio_organizacion', '$departamento_organizacion', '$telefono_organizacion', '$nombre', 
        '$nombre_identitario', '$numero_identificacion', '$genero', '$otro_genero', '$sexo', '$otro_sexo',
        '$direccion', '$comuna', '$municipio', '$departamento', '$contacto', '$email', '$fecha', 
        '$estado_civil', '$otro_estado_civil', '$grupo_etnico', '$otro_grupo_etnico', '$discapacidad', 
        '$descripcion_discapacidad', '$victima', '$numero_registro_victima', '$residente', '$parentesco', 
        '$edad', '$situacion_riesgo', '$fecha_del_hecho', '$medio_usado', '$presuntos_autores', 
        '$presencia_en_territorio', '$hechos', '$remision_caso', '$entidad_remision', '$descripcion_entidad',
        '$seguimiento', '$fecha_respuesta', '$orientacion_psicosocial', '$relacion_anexos', '$anexos', 
        '$proteccion_datos', '$id_formulario', '$usuario_registro_id', '$usuario_registro_nombre')";
    
    // Ejecutar la consulta
    if ($conn->query($sql) === TRUE) {
        $mensaje = "Registro guardado exitosamente por " . htmlspecialchars($usuario_registro_nombre) . ".";
    } else {
        $error = "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Registro Jurídico</title>
    <style>
        :root {
            --primary-color: #1a4569;
            --secondary-color: #f8f9fa;
            --accent-color: #e63946;
            --text-color: #333;
            --border-color: #ddd;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: var(--text-color);
            line-height: 1.6;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background-color: var(--primary-color);
            color: white;
            padding: 15px 0;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-info { /* NUEVO ESTILO PARA INFO DE USUARIO */
            text-align: right;
            font-size: 14px;
            color: white;
        }
        
        .user-info strong {
            display: block;
            margin-bottom: 2px;
        }
        
        .logout-btn { /* NUEVO ESTILO PARA BOTÓN DE CERRAR SESIÓN */
            background-color: #fdb80aff;
            color: #333;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            cursor: pointer;
            margin-top: 5px;
            text-decoration: none;
            display: inline-block;
        }
        
        .logout-btn:hover {
            background-color: #e6a500;
        }
        
        .logo {
            font-size: 20px;
            font-weight: bold;
        }
        
        .form-container {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: var(--primary-color);
            margin-bottom: 10px;
            text-align: center;
        }
        
        .registrador-info { /* NUEVO ESTILO PARA INFO DEL REGISTRADOR */
            text-align: center;
            margin-bottom: 20px;
            color: #666;
            font-size: 14px;
            padding: 8px;
            background-color: #f8f9fa;
            border-radius: 4px;
            border-left: 4px solid var(--primary-color);
        }
        
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .form-section h2 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        
        .form-group {
            flex: 1 0 calc(33.333% - 20px);
            margin: 0 10px 15px;
            min-width: 250px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        input[type="text"],
        input[type="date"],
        input[type="email"],
        input[type="tel"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 14px;
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .checkbox-group input {
            margin-right: 10px;
        }
        
        .btn-container {
            text-align: center;
            margin-top: 20px;
        }
        
        .btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: background-color 0.3s;
            margin: 5px;
        }
        
        .btn:hover {
            background-color: #fdb80aff;
        }
        
        .btn-warning {
            background-color: #fdb80aff;
            color: #333;
        }
        
        .btn-warning:hover {
            background-color: #e6a500;
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            text-align: center;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @media (max-width: 768px) {
            .form-group {
                flex: 1 0 calc(50% - 20px);
            }
            
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .user-info {
                margin-top: 10px;
                text-align: left;
            }
        }
        
        @media (max-width: 576px) {
            .form-group {
                flex: 1 0 100%;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">Sistema de Información de la Ruta Distrital de Atención, Prevención y Protección de DDHH - Jurídico</div>
            <div class="user-info"> <!-- NUEVA SECCIÓN DE INFO DE USUARIO -->
                <strong>Usuario: <?php echo htmlspecialchars($usuario_registro_nombre); ?></strong>
                <span>Rol: <?php echo htmlspecialchars($usuario_registro_rol); ?></span>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <?php if ($mensaje): ?>
            <div class="message success"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="form-container">
            <h1>Formulario de Registro de Casos</h1>
            
            <!-- NUEVA SECCIÓN DE INFORMACIÓN DEL REGISTRADOR -->
            <div class="registrador-info">
                <strong>Registro realizado por:</strong> <?php echo htmlspecialchars($usuario_registro_nombre); ?> 
                | <strong>Rol:</strong> <?php echo htmlspecialchars($usuario_registro_rol); ?> 
                | <strong>Fecha:</strong> <?php echo date('d/m/Y H:i:s'); ?>
            </div>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                
                <!-- Campo oculto para el ID del usuario (opcional) -->
                <input type="hidden" name="usuario_id" value="<?php echo $usuario_registro_id; ?>">
                
                <!-- Sección 1: Información de Recepción -->
                <div class="form-section">
                    <h2>Información de Recepción</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fecha_recepcion">Fecha de Recepción</label>
                            <input type="date" id="fecha_recepcion" name="fecha_recepcion" required 
                                pattern="\d{4}-\d{2}-\d{2}" 
                                placeholder="YYYY-MM-DD">
                        </div>

                        <div class="form-group">
                            <label for="realizo_proceso">¿Realizó proceso en otra entidad?</label>
                            <select id="realizo_proceso" name="realizo_proceso">
                                <option value="">Seleccione...</option>
                                <option value="SI">Sí</option>
                                <option value="NO">No</option>
                                <option value="N/A">No Aplica</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="entidad">Entidad</label>
                            <input type="text" id="entidad" name="entidad" placeholder="Nombre de la entidad">
                        </div>
                    </div>
                </div>
                
                <!-- Sección 2: Información de la Organización -->
                <div class="form-section">
                    <h2>Información de la Organización</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nombre_organizacion">Nombre de la Organización</label>
                            <input type="text" id="nombre_organizacion" name="nombre_organizacion">
                        </div>
                        
                        <div class="form-group">
                            <label for="razon_social">Razón Social</label>
                            <input type="text" id="razon_social" name="razon_social">
                        </div>
                        
                        <div class="form-group">
                            <label for="personeria_juridica">Personería Jurídica</label>
                            <select id="personeria_juridica" name="personeria_juridica">
                                <option value="">Seleccione...</option>
                                <option value="SI">Sí</option>
                                <option value="NO">No</option>
                                <option value="NO APORTA">No Aporta</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nit">NIT</label>
                            <input type="text" id="nit" name="nit">
                        </div>
                        
                        <div class="form-group">
                            <label for="correo_organizacion">Correo Electrónico</label>
                            <input type="email" id="correo_organizacion" name="correo_organizacion">
                        </div>
                        
                        <div class="form-group">
                            <label for="telefono_organizacion">Teléfono</label>
                            <input type="tel" id="telefono_organizacion" name="telefono_organizacion">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="direccion_organizacion">Dirección</label>
                            <input type="text" id="direccion_organizacion" name="direccion_organizacion">
                        </div>
                       
                        <div class="form-group">
                            <label for="territorio">Comuna o Territorio</label>
                            <select name="territorio" class="form-control custom-select" required>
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
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="municipio_organizacion">Municipio</label>
                            <input type="text" id="municipio_organizacion" name="municipio_organizacion">
                        </div>
                         
                        <div class="form-group">
                            <label for="departamento_organizacion">Seleccione el Departamento</label>
                            <select name="departamento_organizacion" class="form-control custom-select" required>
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
                    </div>
                </div>
                
                <!-- Sección 3: Información Personal -->
                <div class="form-section">
                    <h2>Información Personal</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" id="nombre" name="nombre" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="nombre_identitario">Nombre Identitario</label>
                            <input type="text" id="nombre_identitario" name="nombre_identitario">
                        </div>
                        
                        <div class="form-group">
                            <label for="numero_identificacion">Número de Identificación</label>
                            <input type="text" id="numero_identificacion" name="numero_identificacion" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="genero">Género</label>
                            <select id="genero" name="genero" required>
                                <option value="">Seleccione...</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                                <option value="OTRO">Otro</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="otro_genero">Especifique otro género</label>
                            <input type="text" id="otro_genero" name="otro_genero">
                        </div>
                        
                        <div class="form-group">
                            <label for="sexo">Sexo</label>
                            <select id="sexo" name="sexo">
                                <option value="">Seleccione...</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="Intersexual">Intersexual</option>
                                <option value="OTRO">Otro</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="otro_sexo">Especifique otro sexo</label>
                            <input type="text" id="otro_sexo" name="otro_sexo">
                        </div>
                        
                        <div class="form-group">
                            <label for="direccion">Dirección</label>
                            <input type="text" id="direccion" name="direccion" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="comuna">Comuna</label>
                            <select name="comuna" class="form-control custom-select" required>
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
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="municipio">Municipio</label>
                            <input type="text" id="municipio" name="municipio" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="departamento">Seleccione el Departamento</label>
                            <select name="departamento" class="form-control custom-select" required>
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
                        
                        <div class="form-group">
                            <label for="contacto">Contacto</label>
                            <input type="tel" id="contacto" name="contacto">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email">
                        </div>
                        
                        <div class="form-group">
                            <label for="fecha">Fecha de Nacimiento</label>
                            <input type="date" id="fecha" name="fecha">
                        </div>
                        
                        <div class="form-group">
                            <label for="estado_civil">Estado Civil</label>
                            <select id="estado_civil" name="estado_civil" required>
                                <option value="">Seleccione...</option>
                                <option value="Soltero (a)">Soltero(a)</option>
                                <option value="Casado (a)">Casado(a)</option>
                                <option value="Divorciado (a)">Divorciado(a)</option>
                                <option value="Viudo (a)">Viudo(a)</option>
                                <option value="Unión Libre">Unión Libre</option>
                                <option value="OTRO">Otro</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="otro_estado_civil">Especifique otro estado civil</label>
                            <input type="text" id="otro_estado_civil" name="otro_estado_civil">
                        </div>
                        
                        <div class="form-group">
                            <label for="grupo_etnico">Grupo Étnico</label>
                            <select id="grupo_etnico" name="grupo_etnico">
                                <option value="">Seleccione...</option>
                                <option value="SI">Sí</option>
                                <option value="NO">No</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="otro_grupo_etnico">Especifique grupo étnico</label>
                            <input type="text" id="otro_grupo_etnico" name="otro_grupo_etnico">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="discapacidad">Discapacidad</label>
                            <select id="discapacidad" name="discapacidad" required>
                                <option value="">Seleccione...</option>
                                <option value="SI">Sí</option>
                                <option value="NO">No</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="descripcion_discapacidad">Seleccione la discapacidad</label>
                            <select name="descripcion_discapacidad" class="form-control custom-select">
                                <option selected disabled>Seleccione opción</option>  
                                <option>Auditiva</option>
                                <option>Fisica</option>
                                <option>Visual</option>
                                <option>Intelectual</option>
                                <option>Sordoceguera</option>
                                <option>Psicosocial</option>
                                <option>Multiple</option>
                                <option>Otra</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="victima">Víctima</label>
                            <select id="victima" name="victima" required>
                                <option value="">Seleccione...</option>
                                <option value="SI">Sí</option>
                                <option value="NO">No</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="numero_registro_victima">Número Registro Víctima</label>
                            <input type="text" id="numero_registro_victima" name="numero_registro_victima">
                        </div>
                    </div>
                </div>
                
                <!-- Sección 4: Información del Caso -->
                <div class="form-section">
                    <h2>Información del Caso</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="residente">Persona con quien Reside</label>
                            <input type="text" id="residente" name="residente">
                        </div>
                        
                        <div class="form-group">
                            <label for="parentesco">Parentesco</label>
                            <input type="text" id="parentesco" name="parentesco">
                        </div>
                                          
                        <div class="form-group">
                            <label for="edad">Edad</label>
                            <input type="text" id="edad" name="edad">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="situacion_riesgo">Situación de Riesgo</label>
                            <textarea id="situacion_riesgo" name="situacion_riesgo" required></textarea>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="fecha_del_hecho">Fecha del Hecho</label>
                        <input type="date" id="fecha_del_hecho" name="fecha_del_hecho" required 
                            pattern="\d{4}-\d{2}-\d{2}" 
                            placeholder="YYYY-MM-DD">
                    </div>
                        
                    <div class="form-group">
                        <label for="medio_usado">Medio utilizado</label>
                        <select name="medio_usado" class="form-control custom-select" required>
                            <option selected disabled>Seleccione opción</option>  
                            <option>Verbal</option>
                            <option>Escrita</option>
                            <option>Otra</option>
                        </select>
                    </div>
                       
                    <div class="form-row">
                        <div class="form-group">
                            <label for="presuntos_autores">Presuntos Autores</label>
                            <textarea id="presuntos_autores" name="presuntos_autores"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="presencia_en_territorio">Presencia en Territorio</label>
                            <select id="presencia_en_territorio" name="presencia_en_territorio" required>
                                <option value="">Seleccione...</option>
                                <option value="SI">Sí</option>
                                <option value="NO">No</option>
                                <option value="No se tiene conocimiento">No se tiene conocimiento</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="hechos">Hechos</label>
                            <textarea id="hechos" name="hechos" required></textarea>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="remision_caso">Remisión Caso</label>
                            <select id="remision_caso" name="remision_caso" required>
                                <option value="">Seleccione...</option>
                                <option value="SI">Sí</option>
                                <option value="NO">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="entidad_remision">Si el caso fue remitido, seleccione la entidad</label>
                            <select name="entidad_remision" class="form-control custom-select">
                                <option selected disabled>Seleccione opción</option>  
                                <option>Secretaría de Seguridad y Justicia</option>
                                <option>Policia Nacional</option>
                                <option>Fiscalía General de la Nación</option>
                                <option>Defensoría del Pueblo</option>
                                <option>Personería</option>
                                <option>Unidad Nacional de Protección</option>
                                <option>Gobernación</option>
                                <option>Otra</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="descripcion_entidad">Describir entidad</label>
                            <input type="text" id="descripcion_entidad" name="descripcion_entidad">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="seguimiento">Describa el seguimiento que se le ha realizado al caso</label>
                            <textarea id="seguimiento" name="seguimiento"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="fecha_respuesta">Fecha Respuesta</label>
                            <input type="date" id="fecha_respuesta" name="fecha_respuesta" required 
                                pattern="\d{4}-\d{2}-\d{2}" 
                                placeholder="YYYY-MM-DD">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="orientacion_psicosocial">Orientación Psicosocial</label>
                            <select id="orientacion_psicosocial" name="orientacion_psicosocial" required>
                                <option value="">Seleccione...</option>
                                <option value="SI">Sí</option>
                                <option value="NO">No</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="relacion_anexos">Relación de Documentos Anexos</label>
                            <textarea id="relacion_anexos" name="relacion_anexos"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="anexos">Anexos</label>
                            <input type="text" id="anexos" name="anexos" placeholder="URL de acceso a los anexos">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group checkbox-group">
                            <input type="checkbox" id="proteccion_datos" name="proteccion_datos" value="1" required>
                            <label for="proteccion_datos">Se garantiza que los 
                                datos consignados en este formato son veraces y serán tratados de acuerdo a 
                                la Ley 1581 del 2012 de Protección de Datos Personales</label>
                        </div>
                    </div>
                </div>

                <div class="btn-container">
                    <a href="#" class="btn btn-secondary">Cancelar</a>
                    <a href="formulario_psicosocial.php" class="btn btn-warning">Orientación Psicosocial</a>
                    <button type="submit" class="btn">Guardar Registro</button>
                </div>
            </form>
        </div>
    </div>
    
    <center>
        <li class="nav-item">
            <a href="index.php" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                    <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                    <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                </svg>
                <p>Inicio</p>
            </a>
        </li>
    </center>
</body>
</html>