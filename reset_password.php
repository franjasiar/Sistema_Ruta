<?php
session_start();

// Configuración de la base de datos (misma que en recuperar_password.php)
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

// Función para sanitizar datos
function sanitizar($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

$token_valido = false;
$email = '';

// Validar token
if (isset($_GET['token'])) {
    $token = sanitizar($_GET['token']);
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM recuperacion_contraseñas WHERE token = ? AND utilizado = 0 AND expiracion > NOW()");
        $stmt->execute([$token]);
        $solicitud = $stmt->fetch();
        
        if ($solicitud) {
            $token_valido = true;
            $email = $solicitud['email'];
        } else {
            $_SESSION['mensaje'] = "El enlace de recuperación es inválido o ha expirado.";
            $_SESSION['tipo_mensaje'] = "error";
            header("Location: recuperar_password.php");
            exit();
        }
    } catch(PDOException $e) {
        error_log("Error al validar token: " . $e->getMessage());
        $_SESSION['mensaje'] = "Error en el sistema.";
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: recuperar_password.php");
        exit();
    }
} else {
    header("Location: recuperar_password.php");
    exit();
}

// Procesar cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cambiar_contraseña'])) {
    $nueva_contraseña = $_POST['nueva_contraseña'];
    $confirmar_contraseña = $_POST['confirmar_contraseña'];
    
    // Validaciones
    $errores = [];
    
    if (strlen($nueva_contraseña) < 8) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres.";
    }
    
    if ($nueva_contraseña !== $confirmar_contraseña) {
        $errores[] = "Las contraseñas no coinciden.";
    }
    
    if (empty($errores)) {
        try {
            // Actualizar contraseña
            $stmt = $pdo->prepare("UPDATE tbl_registro SET `Contraseña` = ? WHERE `Correo Electrónico` = ?");
            $stmt->execute([$nueva_contraseña, $email]);
            
            // Marcar token como utilizado
            $stmt = $pdo->prepare("UPDATE recuperacion_contraseñas SET utilizado = 1 WHERE token = ?");
            $stmt->execute([$token]);
            
            $_SESSION['mensaje'] = "Contraseña actualizada correctamente. Ya puedes iniciar sesión.";
            $_SESSION['tipo_mensaje'] = "success";
            header("Location: index.php");
            exit();
            
        } catch(PDOException $e) {
            error_log("Error al actualizar contraseña: " . $e->getMessage());
            $_SESSION['mensaje'] = "Error al actualizar la contraseña. Por favor, intente nuevamente.";
            $_SESSION['tipo_mensaje'] = "error";
        }
    } else {
        $_SESSION['mensaje'] = implode("<br>", $errores);
        $_SESSION['tipo_mensaje'] = "error";
    }
    
    header("Location: " . $_SERVER['PHP_SELF'] . "?token=" . $token);
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - Sistema Ruta de Atención DDHH</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Mismos estilos que recuperar_password.php */
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        
        .login-container {
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
        }
        
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        /* ... resto de estilos igual que recuperar_password.php ... */
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-card">
                <div class="card-header">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-lock me-2"></i>Restablecer Contraseña
                    </h1>
                    <p class="mb-0 mt-2 opacity-75">Sistema de Información Ruta de Atención DDHH</p>
                </div>
                
                <div class="card-body">
                    <?php if (isset($_SESSION['mensaje'])): ?>
                        <div class="alert alert-<?php echo $_SESSION['tipo_mensaje'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-<?php echo $_SESSION['tipo_mensaje'] === 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                                <div><?php echo $_SESSION['mensaje']; ?></div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php 
                        unset($_SESSION['mensaje']);
                        unset($_SESSION['tipo_mensaje']);
                        ?>
                    <?php endif; ?>
                    
                    <?php if ($token_valido): ?>
                        <form method="POST" action="" id="formReset">
                            <div class="mb-3">
                                <label for="nueva_contraseña" class="form-label">Nueva Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="nueva_contraseña" name="nueva_contraseña" required minlength="8">
                                    <button type="button" class="btn btn-outline-secondary toggle-password" data-target="nueva_contraseña">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">La contraseña debe tener al menos 8 caracteres.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirmar_contraseña" class="form-label">Confirmar Nueva Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="confirmar_contraseña" name="confirmar_contraseña" required minlength="8">
                                    <button type="button" class="btn btn-outline-secondary toggle-password" data-target="confirmar_contraseña">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text" id="passwordMatch"></div>
                            </div>
                            
                            <button type="submit" name="cambiar_contraseña" class="btn btn-primary w-100" id="btnCambiar">
                                <i class="fas fa-sync-alt me-2"></i>Cambiar Contraseña
                            </button>
                        </form>
                    <?php endif; ?>
                    
                    <div class="login-link mt-3">
                        <a href="recuperar_password.php">
                            <i class="fas fa-arrow-left me-1"></i>Volver a Recuperación
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Script similar al de recuperar_password.php para validar contraseñas
        document.addEventListener('DOMContentLoaded', function() {
            // ... mismo código JavaScript que en recuperar_password.php ...
        });
    </script>
</body>
</html>