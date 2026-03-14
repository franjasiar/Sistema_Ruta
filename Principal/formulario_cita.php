<?php
// formulario_cita.php
require_once 'config.php';

$usuarios = [];
$campo_nombre = 'nombre'; // Valor por defecto

try {
    // Primero, verificamos qué columnas tiene la tabla usuarios
    $stmt = $pdo->query("SHOW COLUMNS FROM usuarios");
    $columnas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Buscar una columna que pueda contener el nombre
    $posibles_nombres = ['nombre', 'nombres', 'nombre_completo', 'name', 'names', 'usuario', 'username'];
    $campo_nombre = 'id'; // Por defecto
    
    foreach ($posibles_nombres as $posible) {
        if (in_array($posible, $columnas)) {
            $campo_nombre = $posible;
            break;
        }
    }
    
    // Si encontramos un campo de nombre, obtenemos los usuarios
    if ($campo_nombre !== 'id') {
        $stmt = $pdo->query("SELECT id, $campo_nombre as nombre FROM usuarios ORDER BY $campo_nombre");
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Si no encontramos campo de nombre, solo obtenemos IDs
        $stmt = $pdo->query("SELECT id FROM usuarios ORDER BY id");
        $usuarios_temp = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($usuarios_temp as $user) {
            $usuarios[] = ['id' => $user['id'], 'nombre' => 'Usuario ID: ' . $user['id']];
        }
    }
} catch (PDOException $e) {
    // Si la tabla no existe, mostramos un mensaje pero continuamos
    $error_usuarios = "Nota: La tabla de usuarios no está disponible. Puedes crear la cita sin seleccionar un usuario.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Nueva Cita</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="time"],
        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        
        input[type="checkbox"] {
            margin-right: 5px;
        }
        
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        
        button:hover {
            background-color: #45a049;
        }
        
        .mensaje {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
            display: none;
        }
        
        .mensaje.exito {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .mensaje.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .mensaje.info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Agendar Nueva Cita</h1>
        
        <div id="mensaje" class="mensaje"></div>
        
        <?php if (isset($error_usuarios)): ?>
            <div class="warning">
                <?php echo $error_usuarios; ?>
            </div>
        <?php endif; ?>
        
        <form id="formCita" method="POST" action="guardar_cita.php">
            <div class="form-group">
                <label for="fecha">Fecha:</label>
                <input type="date" id="fecha" name="fecha" required 
                       value="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <div class="form-group">
                <label for="hora">Hora:</label>
                <input type="time" id="hora" name="hora" required 
                       value="<?php echo date('H:i'); ?>">
            </div>
            
            <div class="form-group">
                <label for="tipo_atencion">Tipo de Atención:</label>
                <select id="tipo_atencion" name="tipo_atencion" required>
                    <option value="">Seleccione un tipo</option>
                    <option value="Acompañamiento psicosocial">Acompañamiento psicosocial</option>
                    <option value="Asesoría legal">Asesoría legal</option>
                    <option value="Atención psicológica">Atención psicológica</option>
                    <option value="Orientación social">Orientación social</option>
                    <option value="Primera acogida">Primera acogida</option>
                    <option value="Atención en crisis">Atención en crisis</option>
                    <option value="Seguimiento de caso">Seguimiento de caso</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="usuario_id">Usuario (opcional):</label>
                <select id="usuario_id" name="usuario_id">
                    <option value="">-- Seleccione un usuario (opcional) --</option>
                    <?php if (!empty($usuarios)): ?>
                        <?php foreach($usuarios as $usuario): ?>
                            <option value="<?php echo $usuario['id']; ?>">
                                <?php echo htmlspecialchars($usuario['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>No hay usuarios disponibles</option>
                    <?php endif; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" required 
                       placeholder="Ingrese el nombre completo">
            </div>
            
            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono" name="telefono" required 
                       placeholder="Ingrese el número de teléfono">
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required 
                       placeholder="correo@ejemplo.com">
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" id="disponible" name="disponible" value="1" checked>
                    Disponible para agendar
                </label>
            </div>
            
            <button type="submit">Guardar Cita</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px;">
            <a href="listar_citas.php" style="color: #4CAF50;">Ver listado de citas</a>
        </p>
    </div>
    
    <script>
    // Mostrar mensaje de éxito/error si existe en la URL
    const urlParams = new URLSearchParams(window.location.search);
    const mensaje = urlParams.get('mensaje');
    const tipo = urlParams.get('tipo');
    
    if (mensaje) {
        const mensajeDiv = document.getElementById('mensaje');
        mensajeDiv.textContent = decodeURIComponent(mensaje);
        mensajeDiv.className = 'mensaje ' + tipo;
        mensajeDiv.style.display = 'block';
        
        // Ocultar después de 5 segundos
        setTimeout(() => {
            mensajeDiv.style.display = 'none';
        }, 5000);
    }
    
    // Validación básica del lado del cliente
    document.getElementById('formCita').addEventListener('submit', function(e) {
        const fecha = document.getElementById('fecha').value;
        const hoy = new Date().toISOString().split('T')[0];
        
        if (fecha < hoy) {
            if (!confirm('La fecha seleccionada es anterior a hoy. ¿Desea continuar?')) {
                e.preventDefault();
            }
        }
    });
    </script>
</body>
</html>