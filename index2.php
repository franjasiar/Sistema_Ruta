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

// Configuración para correos
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Función para sanitizar datos
function sanitizar($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

// Función para generar token seguro
function generarToken($longitud = 32) {
    return bin2hex(random_bytes($longitud));
}

// Función para enviar correo
function enviarCorreo($destinatario, $asunto, $mensaje) {
    $mail = new PHPMailer(true);
    
    try {
        // Configuración del servidor SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'francisco.sinisterra@cali.gov.co';
        $mail->Password = 'ibrh znwu hnik uygn';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';
        
        // Destinatarios
        $mail->setFrom('francisco.sinisterra@cali.gov.co', 'Sistema Ruta de Atención DDHH');
        $mail->addAddress($destinatario);
        
        // Contenido
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body = $mensaje;
        
        return $mail->send();
    } catch (Exception $e) {
        error_log("Error al enviar correo: " . $mail->ErrorInfo);
        return false;
    }
}

// Procesar recuperación de contraseña
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['recuperar'])) {
    $email = sanitizar($_POST['email']);
    
    try {
        // Verificar si el usuario existe (usando backticks para columnas con espacios)
        $stmt = $pdo->prepare("SELECT * FROM tbl_registro WHERE `Correo Electrónico` = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        
        if ($usuario) {
            $nombre_usuario = $usuario['Nombre Usuario'];
            
            // Generar token de recuperación
            $token = generarToken();
            $expiracion = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Guardar token en la base de datos (tabla ya creada)
            $stmt = $pdo->prepare("INSERT INTO recuperacion_contraseñas (email, token, expiracion) VALUES (?, ?, ?)");
            $stmt->execute([$email, $token, $expiracion]);
            
            // Enviar correo con enlace de recuperación
            $enlace_recuperacion = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token;
            
            $asunto = "Recuperación de Contraseña - Sistema Ruta de Atención DDHH";
            $mensaje = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <h2 style='color: #2c3e50;'>Recuperación de Contraseña</h2>
                    <p>Hola <strong>$nombre_usuario</strong>,</p>
                    <p>Has solicitado recuperar tu contraseña. Para continuar con el proceso, haz clic en el siguiente enlace:</p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='$enlace_recuperacion' style='background-color: #3498db; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;'>
                            Restablecer Contraseña
                        </a>
                    </div>
                    <p><strong>Nota:</strong> Este enlace expirará en 1 hora.</p>
                    <p>Si no solicitaste este cambio, por favor ignora este mensaje.</p>
                    <br>
                    <p style='color: #7f8c8d;'>Saludos,<br><strong>Sistema de Información Ruta de Atención, Prevención y Protección de DDHH</strong></p>
                </div>
            ";
            
            if (enviarCorreo($email, $asunto, $mensaje)) {
                $_SESSION['mensaje'] = "Se ha enviado un enlace de recuperación a: $email";
                $_SESSION['tipo_mensaje'] = "success";
            } else {
                $_SESSION['mensaje'] = "Error al enviar el correo. Por favor, intente nuevamente.";
                $_SESSION['tipo_mensaje'] = "error";
            }
        } else {
            $_SESSION['mensaje'] = "No existe una cuenta asociada a este correo electrónico.";
            $_SESSION['tipo_mensaje'] = "error";
        }
    } catch(PDOException $e) {
        error_log("Error en recuperación: " . $e->getMessage());
        $_SESSION['mensaje'] = "Error en el sistema. Por favor, intente más tarde.";
        $_SESSION['tipo_mensaje'] = "error";
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Procesar actualización de contraseña
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar'])) {
    $email = sanitizar($_POST['email_actualizar']);
    $nueva_contraseña = $_POST['nueva_contraseña'];
    $confirmar_contraseña = $_POST['confirmar_contraseña'];
    
    // Validaciones
    $errores = [];
    
    if (empty($email)) {
        $errores[] = "El correo electrónico es obligatorio.";
    }
    
    if (strlen($nueva_contraseña) < 8) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres.";
    }
    
    if ($nueva_contraseña !== $confirmar_contraseña) {
        $errores[] = "Las contraseñas no coinciden.";
    }
    
    if (empty($errores)) {
        try {
            // Verificar que el usuario existe (usando backticks para columnas con espacios)
            $stmt = $pdo->prepare("SELECT * FROM tbl_registro WHERE `Correo Electrónico` = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();
            
            if ($usuario) {
                // Hash de la contraseña (recomendado para producción)
                // $hash_contraseña = password_hash($nueva_contraseña, PASSWORD_DEFAULT);
                
                // Actualizar contraseña (sin hash para compatibilidad con sistema actual)
                // Usando backticks para columnas con espacios
                $stmt = $pdo->prepare("UPDATE tbl_registro SET `Contraseña` = ? WHERE `Correo Electrónico` = ?");
                $stmt->execute([$nueva_contraseña, $email]);
                
                $_SESSION['mensaje'] = "Contraseña actualizada correctamente.";
                $_SESSION['tipo_mensaje'] = "success";
                
                // Enviar correo de confirmación
                $asunto = "Contraseña Actualizada - Sistema Ruta de Atención DDHH";
                $mensaje = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                        <h2 style='color: #27ae60;'>Contraseña Actualizada</h2>
                        <p>Hola <strong>{$usuario['Nombre Usuario']}</strong>,</p>
                        <p>Tu contraseña ha sido actualizada exitosamente.</p>
                        <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                            <p><strong>Correo:</strong> $email</p>
                            <p><strong>Fecha de actualización:</strong> " . date('d/m/Y H:i:s') . "</p>
                        </div>
                        <p>Si no realizaste esta acción, por favor contacta al administrador del sistema inmediatamente.</p>
                        <br>
                        <p style='color: #7f8c8d;'>Saludos,<br><strong>Sistema de Información Ruta de Atención DDHH</strong></p>
                    </div>
                ";
                
                enviarCorreo($email, $asunto, $mensaje);
            } else {
                $_SESSION['mensaje'] = "No existe una cuenta asociada a este correo electrónico.";
                $_SESSION['tipo_mensaje'] = "error";
            }
        } catch(PDOException $e) {
            error_log("Error al actualizar contraseña: " . $e->getMessage());
            $_SESSION['mensaje'] = "Error al actualizar la contraseña. Por favor, intente nuevamente.";
            $_SESSION['tipo_mensaje'] = "error";
        }
    } else {
        $_SESSION['mensaje'] = implode("<br>", $errores);
        $_SESSION['tipo_mensaje'] = "error";
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - Sistema Ruta de Atención DDHH</title>
    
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
            display: flex;
            align-items: center;
            padding: 20px;
        }
        
        .login-container {
            max-width: 550px;
            width: 100%;
            margin: 0 auto;
        }
        
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(2, 6, 100, 0.88);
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
        
        .form-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            border: 1px solid #e9ecef84;
            border-radius: 10px;
            background: #ecf1f4ff;
        }
        
        .form-section h3 {
            color: var(--secondary-color);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 0.5rem;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .alert {
            border-radius: 8px;
            border: none;
            padding: 1rem 1.5rem;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .strength-weak {
            background-color: var(--danger-color);
            width: 25%;
        }
        
        .strength-medium {
            background-color: var(--warning-color);
            width: 50%;
        }
        
        .strength-strong {
            background-color: var(--success-color);
            width: 100%;
        }
        
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 576px) {
            .card-body {
                padding: 1.5rem;
            }
            
            .form-section {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-card">
                <div class="card-header">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-key me-2"></i>Gestión de Contraseñas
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
                    
                    <!-- Sección para recuperar contraseña -->
                    <div class="form-section">
                        <h3><i class="fas fa-envelope me-2"></i>Recuperar Contraseña</h3>
                        <form method="POST" action="" id="formRecuperar">
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" required placeholder="usuario@ejemplo.com">
                                </div>
                                <div class="form-text">Te enviaremos un enlace para restablecer tu contraseña.</div>
                            </div>
                            <button type="submit" name="recuperar" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-2"></i>Enviar Enlace de Recuperación
                            </button>
                        </form>
                    </div>
                    
                    <!-- Sección para actualizar contraseña -->
                    <div class="form-section">
                        <h3><i class="fas fa-lock me-2"></i>Actualizar Contraseña</h3>
                        <form method="POST" action="" id="formActualizar">
                            <div class="mb-3">
                                <label for="email_actualizar" class="form-label">Correo Electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" id="email_actualizar" name="email_actualizar" required placeholder="usuario@ejemplo.com">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nueva_contraseña" class="form-label">Nueva Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="nueva_contraseña" name="nueva_contraseña" required minlength="8">
                                    <button type="button" class="btn btn-outline-secondary toggle-password" data-target="nueva_contraseña">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="password-strength mt-2" id="passwordStrength"></div>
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
                            
                            <button type="submit" name="actualizar" class="btn btn-primary w-100" id="btnActualizar">
                                <i class="fas fa-sync-alt me-2"></i>Actualizar Contraseña
                            </button>
                        </form>
                    </div>
                    
                    <div class="login-link">
                        <a href="index.php">
                            <i class="fas fa-arrow-left me-1"></i>Volver al Inicio de Sesión
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mostrar/ocultar contraseña
            document.querySelectorAll('.toggle-password').forEach(button => {
                button.addEventListener('click', function() {
                    const target = this.getAttribute('data-target');
                    const input = document.getElementById(target);
                    const icon = this.querySelector('i');
                    
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });
            
            // Validar fortaleza de contraseña
            const passwordInput = document.getElementById('nueva_contraseña');
            const passwordStrength = document.getElementById('passwordStrength');
            const confirmPassword = document.getElementById('confirmar_contraseña');
            const passwordMatch = document.getElementById('passwordMatch');
            const btnActualizar = document.getElementById('btnActualizar');
            
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                if (password.length >= 8) strength++;
                if (password.match(/[a-z]+/)) strength++;
                if (password.match(/[A-Z]+/)) strength++;
                if (password.match(/[0-9]+/)) strength++;
                if (password.match(/[!@#$%^&*(),.?":{}|<>]+/)) strength++;
                
                passwordStrength.className = 'password-strength';
                
                if (password.length === 0) {
                    passwordStrength.style.width = '0';
                } else if (strength < 2) {
                    passwordStrength.className += ' strength-weak';
                } else if (strength < 4) {
                    passwordStrength.className += ' strength-medium';
                } else {
                    passwordStrength.className += ' strength-strong';
                }
            });
            
            // Validar coincidencia de contraseñas
            function validatePasswords() {
                const password = passwordInput.value;
                const confirm = confirmPassword.value;
                
                if (confirm.length === 0) {
                    passwordMatch.textContent = '';
                    passwordMatch.className = 'form-text';
                    btnActualizar.disabled = false;
                } else if (password === confirm) {
                    passwordMatch.textContent = 'Las contraseñas coinciden';
                    passwordMatch.className = 'form-text text-success';
                    btnActualizar.disabled = false;
                } else {
                    passwordMatch.textContent = 'Las contraseñas no coinciden';
                    passwordMatch.className = 'form-text text-danger';
                    btnActualizar.disabled = true;
                }
            }
            
            passwordInput.addEventListener('input', validatePasswords);
            confirmPassword.addEventListener('input', validatePasswords);
            
            // Validación de formularios
            document.getElementById('formRecuperar').addEventListener('submit', function(e) {
                const email = document.getElementById('email').value;
                if (!email) {
                    e.preventDefault();
                    alert('Por favor, ingresa tu correo electrónico.');
                }
            });
            
            document.getElementById('formActualizar').addEventListener('submit', function(e) {
                const password = passwordInput.value;
                const confirm = confirmPassword.value;
                
                if (password.length < 8) {
                    e.preventDefault();
                    alert('La contraseña debe tener al menos 8 caracteres.');
                    return;
                }
                
                if (password !== confirm) {
                    e.preventDefault();
                    alert('Las contraseñas no coinciden.');
                    return;
                }
            });
        });
    </script>
</body>
</html>