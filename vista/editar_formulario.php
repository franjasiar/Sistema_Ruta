<?php
// ============================================
// CONFIGURACIÓN Y CONEXIÓN A LA BASE DE DATOS
// ============================================
session_start();

// Configuración de conexión (debería estar en un archivo separado en producción)
$host = "localhost";
$usuario = "root";
$password = "";
$base_datos = "juridico";

// Conexión a la base de datos
$conexion = new mysqli($host, $usuario, $password, $base_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Configurar charset para evitar problemas de codificación
$conexion->set_charset("utf8");

// ============================================
// MANEJO DE ACTUALIZACIONES (POST)
// ============================================
$mensaje = "";
$tipo_mensaje = ""; // success, error, info
$id_actualizado = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_formulario'])) {
    $id_formulario = $_POST['id_formulario'];
    
    // Validar que el ID sea numérico
    if (!is_numeric($id_formulario)) {
        $mensaje = "Error: ID de formulario inválido.";
        $tipo_mensaje = "error";
    } else {
        // Construir dinámicamente los campos para el UPDATE
        $campos = [];
        $valores_escapados = [];
        
        foreach ($_POST as $campo => $valor) {
            if ($campo != "id_formulario" && $campo != "confirmar_actualizacion") {
                // Escapar valores para seguridad
                $valor_escapado = $conexion->real_escape_string(trim($valor));
                $campos[] = "`$campo` = '$valor_escapado'";
                $valores_escapados[$campo] = $valor_escapado;
            }
        }
        
        // Solo ejecutar si hay campos para actualizar
        if (!empty($campos)) {
            $sql = "UPDATE formulario SET " . implode(", ", $campos) . " WHERE id_formulario = $id_formulario";
            
            if ($conexion->query($sql) === TRUE) {
                $mensaje = "¡Formulario actualizado exitosamente!";
                $tipo_mensaje = "success";
                $id_actualizado = $id_formulario;
                
                // Guardar en sesión para mostrar confirmación después de redirección
                $_SESSION['mensaje'] = $mensaje;
                $_SESSION['tipo_mensaje'] = $tipo_mensaje;
                $_SESSION['id_actualizado'] = $id_actualizado;
                
                // Redireccionar para evitar reenvío del formulario
                header("Location: " . $_SERVER['PHP_SELF'] . "?id_formulario=" . $id_formulario);
                exit();
            } else {
                $mensaje = "Error al actualizar el formulario: " . $conexion->error;
                $tipo_mensaje = "error";
            }
        } else {
            $mensaje = "No hay campos para actualizar.";
            $tipo_mensaje = "info";
        }
    }
}

// ============================================
// MANEJO DE BÚSQUEDA (GET)
// ============================================
$id = $_GET['id_formulario'] ?? null;
$datos = null;

// Recuperar mensajes de sesión si existen
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipo_mensaje = $_SESSION['tipo_mensaje'];
    $id_actualizado = $_SESSION['id_actualizado'] ?? null;
    
    // Limpiar mensajes de sesión
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
    unset($_SESSION['id_actualizado']);
}

if ($id) {
    // Validar que el ID sea numérico
    if (!is_numeric($id)) {
        $mensaje = "Error: ID de formulario inválido.";
        $tipo_mensaje = "error";
    } else {
        // Usar consultas preparadas para mayor seguridad
        $stmt = $conexion->prepare("SELECT * FROM formulario WHERE id_formulario = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_assoc();
            $stmt->close();
        } else {
            $mensaje = "No se encontró ningún formulario con el ID proporcionado.";
            $tipo_mensaje = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Jurídico - Actualizar Formulario</title>
    <style>
        /* Estilos generales */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }
        
        /* Contenedor principal */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        /* Encabezado */
        .header {
            background: linear-gradient(90deg, #1a2980 0%, #6589feff 100%);
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        /* Mensajes de confirmación/error */
        .mensaje {
            padding: 15px 20px;
            margin: 20px;
            border-radius: 8px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            animation: fadeIn 0.5s ease-in-out;
        }
        
        .mensaje.success {
            background-color: #d4edda;
            color: #155724;
            border-left: 5px solid #28a745;
        }
        
        .mensaje.error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 5px solid #dc3545;
        }
        
        .mensaje.info {
            background-color: #d1ecf1;
            color: #0c5460;
            border-left: 5px solid #17a2b8;
        }
        
        /* Botón de cerrar mensaje */
        .cerrar-mensaje {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: inherit;
            opacity: 0.7;
            transition: opacity 0.3s;
        }
        
        .cerrar-mensaje:hover {
            opacity: 1;
        }
        
        /* Contenido principal */
        .main-content {
            padding: 30px;
        }
        
        /* Formularios */
        .form-container {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }
        
        .form-title {
            color: #1a2980;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
            font-size: 1.4rem;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #26d0ce;
            box-shadow: 0 0 0 3px rgba(38, 208, 206, 0.2);
        }
        
        /* Grid para formulario de actualización */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        /* Botones */
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-primary {
            background: linear-gradient(90deg, #1a2980 0%, #5d78feff 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
        
        .btn i, .btn svg {
            margin-right: 8px;
        }
        
        /* Tabla de datos */
        .table-container {
            overflow-x: auto;
            margin-top: 30px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th {
            background: linear-gradient(90deg, #1a2980 0%, #578bfcff 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        /* Navegación */
        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #1a2980;
            font-weight: 600;
            padding: 10px 15px;
            border-radius: 6px;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            background-color: #f0f8ff;
            color: #26d0ce;
        }
        
        /* Modal de confirmación */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background-color: white;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: modalAppear 0.3s ease-out;
        }
        
        .modal-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .modal-title {
            color: #1a2980;
            font-size: 1.5rem;
        }
        
        .modal-body {
            margin-bottom: 25px;
            line-height: 1.6;
        }
        
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }
        
        /* Animaciones */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes modalAppear {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        /* Responsividad */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .nav-container {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .modal-footer {
                flex-direction: column;
            }
            
            .modal-footer .btn {
                width: 100%;
            }
        }
    </style>
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Encabezado -->
        <div class="header">
            <h1><i class="fas fa-file-contract"></i> Sistema Jurídico - Actualizar Formulario</h1>
            <a href="index.php" class="nav-link">
                <i class="fas fa-home"></i> Volver al Inicio
            </a>
        </div>
        
        <!-- Mensajes de confirmación/error -->
        <?php if ($mensaje): ?>
        <div class="mensaje <?= $tipo_mensaje ?>">
            <span><?= htmlspecialchars($mensaje) ?></span>
            <button class="cerrar-mensaje" onclick="this.parentElement.style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <?php endif; ?>
        
        <div class="main-content">
            <!-- Navegación -->
            <div class="nav-container">
                <h2><i class="fas fa-edit"></i> Gestión de Formularios</h2>
                <div>
                    <a href="index.php" class="nav-link">
                        <i class="fas fa-home"></i> Inicio
                    </a>
                </div>
            </div>
            
            <?php if ($datos): ?>
                <!-- Formulario de actualización -->
                <div class="form-container">
                    <h3 class="form-title"><i class="fas fa-sync-alt"></i> Actualizar Formulario ID: <?= htmlspecialchars($id) ?></h3>
                    <form method="POST" id="formActualizar">
                        <input type="hidden" name="id_formulario" value="<?= htmlspecialchars($id) ?>">
                        
                        <div class="form-grid">
                            <?php foreach ($datos as $campo => $valor): ?>
                                <?php if ($campo != 'anexos' && $campo != 'id_formulario'): ?>
                                    <div class="form-group">
                                        <label for="<?= $campo ?>">
                                            <i class="fas fa-tag"></i> <?= ucfirst(str_replace('_', ' ', $campo)) ?>
                                        </label>
                                        <?php 
                                            // Determinar tipo de campo
                                            $tipo_input = 'text';
                                            if (is_numeric($valor)) {
                                                $tipo_input = 'number';
                                            } else if (strtotime($valor) !== false && preg_match('/^\d{4}-\d{2}-\d{2}/', $valor)) {
                                                $tipo_input = 'date';
                                            } else if (filter_var($valor, FILTER_VALIDATE_EMAIL)) {
                                                $tipo_input = 'email';
                                            }
                                        ?>
                                        <input 
                                            type="<?= $tipo_input ?>" 
                                            id="<?= $campo ?>" 
                                            name="<?= $campo ?>" 
                                            value="<?= htmlspecialchars($valor) ?>" 
                                            class="form-control"
                                            <?= ($tipo_input == 'number') ? 'step="any"' : '' ?>
                                        >
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="form-group" style="margin-top: 30px; text-align: right;">
                            <button type="button" class="btn btn-primary" onclick="mostrarConfirmacion()">
                                <i class="fas fa-check-circle"></i> Actualizar Formulario
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="limpiarFormulario()">
                                <i class="fas fa-eraser"></i> Limpiar
                            </button>
                            <a href="?id_formulario=" class="btn btn-secondary">
                                <i class="fas fa-search"></i> Buscar Otro
                            </a>
                        </div>
                    </form>
                </div>
                
                <!-- Tabla de datos actuales -->
                <div class="table-container">
                    <h3 class="form-title"><i class="fas fa-table"></i> Datos Actuales del Formulario</h3>
                    <table>
                        <thead>
                            <tr>
                                <?php foreach ($datos as $campo => $valor): ?>
                                    <?php if ($campo != 'anexos'): ?>
                                        <th><?= ucfirst(str_replace('_', ' ', $campo)) ?></th>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <?php foreach ($datos as $campo => $valor): ?>
                                    <?php if ($campo != 'anexos'): ?>
                                        <td><?= htmlspecialchars($valor) ?></td>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <!-- Formulario de búsqueda -->
                <div class="form-container">
                    <h3 class="form-title"><i class="fas fa-search"></i> Buscar Formulario para Actualizar</h3>
                    <form method="GET">
                        <div class="form-group">
                            <label for="id_formulario"><i class="fas fa-id-card"></i> ID del Formulario</label>
                            <input 
                                type="number" 
                                id="id_formulario" 
                                name="id_formulario" 
                                class="form-control" 
                                required 
                                min="1"
                                placeholder="Ingrese el ID numérico del formulario"
                            >
                        </div>
                        <div class="form-group" style="text-align: right; margin-top: 25px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Buscar Formulario
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Información adicional -->
                <div class="form-container">
                    <h3 class="form-title"><i class="fas fa-info-circle"></i> Información</h3>
                    <p>Para actualizar un formulario, ingrese el ID correspondiente y presione "Buscar Formulario".</p>
                    <p>Una vez encontrado, podrá modificar los campos necesarios y guardar los cambios.</p>
                    <p><i class="fas fa-exclamation-triangle"></i> <strong>Nota:</strong> Los cambios realizados son permanentes.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Modal de confirmación -->
    <div class="modal" id="modalConfirmacion">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fas fa-exclamation-triangle"></i> Confirmar Actualización</h3>
            </div>
            <div class="modal-body">
                <p>¿Está seguro de que desea actualizar este formulario?</p>
                <p>Esta acción modificará permanentemente los datos en la base de datos.</p>
                <p><strong>ID del formulario:</strong> <span id="modalIdFormulario"></span></p>
                <div id="resumenCambios"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="cerrarModal()">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="button" class="btn btn-danger" onclick="confirmarActualizacion()">
                    <i class="fas fa-check"></i> Sí, Actualizar
                </button>
            </div>
        </div>
    </div>

    <script>
        // Función para mostrar el modal de confirmación
        function mostrarConfirmacion() {
            const form = document.getElementById('formActualizar');
            const formData = new FormData(form);
            const idFormulario = document.querySelector('input[name="id_formulario"]').value;
            
            // Mostrar ID en el modal
            document.getElementById('modalIdFormulario').textContent = idFormulario;
            
            // Generar resumen de cambios
            let resumenHTML = '<p><strong>Campos a modificar:</strong></p><ul>';
            for (let [campo, valor] of formData.entries()) {
                if (campo !== 'id_formulario') {
                    const valorOriginal = document.querySelector(`[name="${campo}"]`).defaultValue;
                    if (valor !== valorOriginal) {
                        resumenHTML += `<li><strong>${campo}:</strong> "${valorOriginal}" → "${valor}"</li>`;
                    }
                }
            }
            resumenHTML += '</ul>';
            
            document.getElementById('resumenCambios').innerHTML = resumenHTML;
            
            // Mostrar modal
            document.getElementById('modalConfirmacion').style.display = 'flex';
        }
        
        // Función para cerrar el modal
        function cerrarModal() {
            document.getElementById('modalConfirmacion').style.display = 'none';
        }
        
        // Función para confirmar y enviar el formulario
        function confirmarActualizacion() {
            document.getElementById('formActualizar').submit();
        }
        
        // Función para limpiar el formulario
        function limpiarFormulario() {
            const inputs = document.querySelectorAll('#formActualizar input[type="text"], #formActualizar input[type="number"], #formActualizar input[type="email"], #formActualizar input[type="date"]');
            inputs.forEach(input => {
                input.value = input.defaultValue;
            });
            
            // Mostrar mensaje de confirmación
            alert('Formulario restablecido a los valores originales.');
        }
        
        // Cerrar modal si se hace clic fuera de él
        window.onclick = function(event) {
            const modal = document.getElementById('modalConfirmacion');
            if (event.target === modal) {
                cerrarModal();
            }
        }
        
        // Cerrar mensajes automáticamente después de 5 segundos
        setTimeout(() => {
            const mensajes = document.querySelectorAll('.mensaje');
            mensajes.forEach(mensaje => {
                mensaje.style.display = 'none';
            });
        }, 5000);
        
        // Mostrar animación al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.container').style.opacity = '0';
            document.querySelector('.container').style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                document.querySelector('.container').style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                document.querySelector('.container').style.opacity = '1';
                document.querySelector('.container').style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>