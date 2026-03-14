<?php
session_start();

// Configuración de la base de datos
$host = 'localhost';
$dbname = 'juridico';
$username = 'root';
$password = '';

// Inicializar variables
$error_message = '';

// Función para obtener la dirección IP del usuario
function obtenerIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

// Función para crear tabla de logs si no existe
function crearTablaLogSesiones($pdo) {
    try {
        $stmt = $pdo->prepare("
            CREATE TABLE IF NOT EXISTS `log_sesiones` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `nombre_usuario` VARCHAR(255) NOT NULL,
                `ip_address` VARCHAR(45) NOT NULL,
                `fecha_login` DATE NOT NULL,
                `hora_login` TIME NOT NULL,
                `rol` VARCHAR(50) NOT NULL,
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

// Función para registrar sesión en la base de datos
function registrarSesion($pdo, $nombre_usuario, $rol) {
    // Primero asegurarnos de que la tabla existe
    crearTablaLogSesiones($pdo);
    
    try {
        $ip = obtenerIP();
        $fecha_actual = date('Y-m-d');
        $hora_actual = date('H:i:s');
        
        $stmt = $pdo->prepare("
            INSERT INTO `log_sesiones` (`nombre_usuario`, `ip_address`, `fecha_login`, `hora_login`, `rol`)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$nombre_usuario, $ip, $fecha_actual, $hora_actual, $rol]);
        return true;
    } catch(PDOException $e) {
        error_log("Error al registrar sesión: " . $e->getMessage());
        return false;
    }
}

// Procesar formulario de login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bntingresar'])) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Sanitizar datos
        $email = filter_var($_POST['usuario'], FILTER_SANITIZE_EMAIL);
        $password = $_POST['contraseña'];
        $rol = htmlspecialchars($_POST['rol'], ENT_QUOTES, 'UTF-8');
        
        // Validar datos
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Correo electrónico inválido";
        } elseif (empty($password)) {
            $error_message = "La contraseña es obligatoria";
        } elseif (empty($rol)) {
            $error_message = "Debe seleccionar un rol";
        } else {
            // Verificar credenciales en la base de datos
            $stmt = $pdo->prepare("SELECT * FROM tbl_registro WHERE `Correo Electrónico` = ? AND `Rol` = ?");
            $stmt->execute([$email, $rol]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($usuario) {
                // Verificar contraseña (sin hash en el sistema actual)
                if ($password === $usuario['Contraseña']) {
                    // Login exitoso - Registrar la sesión en la tabla de logs
                    registrarSesion($pdo, $usuario['Nombre Usuario'], $usuario['Rol']);
                    
                    // Establecer todas las variables de sesión necesarias
                    $_SESSION['usuario_id'] = $usuario['Id_Registro'];
                    $_SESSION['nombre_usuario'] = $usuario['Nombre Usuario'];
                    $_SESSION['email'] = $usuario['Correo Electrónico'];
                    $_SESSION['rol'] = $usuario['Rol'];
                    $_SESSION['loggedin'] = true;
                    
                    // Redirigir a vista/index.php
                    header("Location: vista/index.php");
                    exit();
                } else {
                    $error_message = "Contraseña incorrecta";
                }
            } else {
                $error_message = "No se encontró un usuario con esas credenciales";
            }
        }
    } catch(PDOException $e) {
        error_log("Error de conexión: " . $e->getMessage());
        $error_message = "Error del sistema. Por favor, intente más tarde.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema de Información - Iniciar Sesión</title>
  <link rel="icon" type="image/x-icon" href="favicon.ico">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Estilos personalizados -->
  <style>
    :root {
      --primary-color: #4b6cb7;
      --secondary-color: #182848;
    }
    
    body {
      font-family: 'Source Sans Pro', sans-serif;
      background: linear-gradient(135deg, #ffffffff 0%, #0e79ecff 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
    }
    
    .login-container {
      max-width: 420px;
      width: 100%;
      margin: 0 auto;
    }
    
    .login-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 15px 35px rgba(65, 64, 40, 0.88);
      overflow: hidden;
      border: none;
    }
    
    .card-header {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      border-bottom: none;
      padding: 1.5rem 1rem;
    }
    
    .card-header a {
      color: white;
      text-decoration: none;
      font-size: 1.8rem;
    }
    
    .login-logo {
      margin-bottom: 0;
    }
    
    .input-group-text {
      background-color: #73a3ccff;
      border-right: 0;
    }
    
    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(0, 2, 7, 1);
    }
    
    .btn-primary {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      border: none;
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(245, 217, 2, 0.2);
    }

    .btn-success {
      background: linear-gradient(to right, #dc9703ff, #dc9703ff);
      border: none;
      transition: all 0.3s ease;
    }
    
    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(40, 167, 69, 0.2);
    }
    
   .footer {
  margin-top: 1.5rem;
  text-align: center;
  background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
  color: white !important;
  padding: 1rem;
  border-radius: 0 0 12px 12px;
}

.footer p,
.footer a {
  color: white !important;
  text-decoration: none;
}
    
    .error-message {
      color: #0b36a3d3;
      font-size: 0.875rem;
      margin-top: 0.25rem;
    }
    
    .form-group {
      margin-bottom: 1.2rem;
    }
    
    .custom-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(218, 211, 4, 0.25);
    }
    
    .alert {
      border-radius: 8px;
      border: none;
    }
    
    .is-valid {
      border-color: #5eca06ff;
      box-shadow: 0 0 0 0.2rem rgba(0, 249, 58, 0.29);
    }
    
    .is-invalid {
      border-color: #dcce35ff;
      box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 1);
    }
  </style>
</head>
<body>
<div class="container">
  <div class="login-container">
    <div class="card login-card">
      <div class="card-header text-center">
        <h1 class="login-logo">
          <a href="index.php" class="text-decoration-none">
            <i class="fas fa-user-shield me-2"></i><b>Sistema</b> de Información
          </a>
        </h1>
      </div>
      <div class="card-body">
        <p class="login-box-msg text-muted">Ingrese sus credenciales para acceder al sistema</p>

        <?php if (!empty($error_message)): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php endif; ?>

        <form action="" method="post" id="loginForm" novalidate>
          <div class="form-group">
            <div class="input-group">
              <input type="email" class="form-control" name="usuario" id="usuario" 
                     placeholder="Correo Electrónico" required value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>">
              <span class="input-group-text">
                <i class="fas fa-envelope"></i>
              </span>
            </div>
            <div class="error-message" id="emailError"></div>
          </div>

          <div class="form-group">
            <label for="rol" class="form-label">Rol <span class="text-danger">*</span></label>
            <select name="rol" id="rol" class="form-select" required>
              <option value="" selected disabled>Seleccione una opción</option>  
              <option value="Administrador" <?php echo (isset($_POST['rol']) && $_POST['rol'] == 'Administrador') ? 'selected' : ''; ?>>Administrador</option>
              <option value="Jurídico" <?php echo (isset($_POST['rol']) && $_POST['rol'] == 'Jurídico') ? 'selected' : ''; ?>>Jurídico</option>
              <option value="Psicosocial" <?php echo (isset($_POST['rol']) && $_POST['rol'] == 'Psicosocial') ? 'selected' : ''; ?>>Psicosocial</option>
              <option value="Mesa Interinstitucional" <?php echo (isset($_POST['rol']) && $_POST['rol'] == 'Mesa Interinstitucional') ? 'selected' : ''; ?>>Mesa Interinstitucional</option>
            </select>
            <div class="error-message" id="rolError"></div>
          </div>

          <div class="form-group">
            <div class="input-group">
              <input type="password" class="form-control" name="contraseña" id="contraseña" 
                     placeholder="Contraseña" required>
              <span class="input-group-text">
                <i class="fas fa-lock"></i>
              </span>
            </div>
            <div class="error-message" id="passwordError"></div>
          </div>

          <div class="row align-items-center mb-3">
            <div class="col-7">
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember" <?php echo (isset($_POST['remember'])) ? 'checked' : ''; ?>>
                <label class="form-check-label" for="remember">
                  Recordar sesión
                </label>
              </div>
            </div>
            <div class="col-5">
              <button type="submit" name="bntingresar" class="btn btn-primary btn-block w-100">
                <i class="fas fa-sign-in-alt me-1"></i> Iniciar
              </button>
            </div>
          </div>
        </form>

        <!-- Botón Mesa Interinstitucional -->
        

        <div class="mt-4">
          <div class="d-flex justify-content-between">
            <a href="index2.php" class="text-decoration-none">
              <i class="fas fa-key me-1"></i> Olvidé mi contraseña
            </a>
            <a href="registrar_usuario.php" class="text-decoration-none">
              <i class="fas fa-user-plus me-1"></i> Registrar usuario
            </a>
          </div>
        </div>
      </div>

      <div class="d-grid mb-3">
          <a href="../Mesa_Interinstitucional/index.php" class="btn btn-success btn-lg">
            <i class="fas fa-users me-2"></i> Mesa Interinstitucional
          </a>
        </div>
      
      <div class="card-footer text-center py-3">
        <div class="footer">
          <p class="mb-1 text-muted">
            <small>© Secretaría de Paz y Cultura Ciudadana</small>
            
          </p>
          <p class="mb-1 text-muted"></p>
          <small>Ruta de Atención, Prevención y Protección de DDHH</small>
          </p>
          <p class="mb-0 text-primary">
            <small><em>Desarrollado Por Mg. Francisco Javier Sinisterra A.</em></small>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Validación del formulario -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    const emailInput = document.getElementById('usuario');
    const passwordInput = document.getElementById('contraseña');
    const rolSelect = document.getElementById('rol');
    
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    const rolError = document.getElementById('rolError');
    
    // Validación en tiempo real
    emailInput.addEventListener('blur', validateEmail);
    passwordInput.addEventListener('blur', validatePassword);
    rolSelect.addEventListener('change', validateRol);
    
    // Validación al enviar el formulario
    form.addEventListener('submit', function(e) {
      let isValid = true;
      
      if (!validateEmail()) isValid = false;
      if (!validatePassword()) isValid = false;
      if (!validateRol()) isValid = false;
      
      if (!isValid) {
        e.preventDefault();
        // Mostrar mensaje general de error
        if (!document.querySelector('.alert')) {
          const alertDiv = document.createElement('div');
          alertDiv.className = 'alert alert-warning alert-dismissible fade show';
          alertDiv.innerHTML = `
            <i class="fas fa-exclamation-triangle me-2"></i>Por favor corrija los errores en el formulario
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          `;
          form.parentNode.insertBefore(alertDiv, form);
        }
      }
    });
    
    function validateEmail() {
      const email = emailInput.value.trim();
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      
      if (email === '') {
        emailError.textContent = 'El correo electrónico es obligatorio';
        emailInput.classList.add('is-invalid');
        emailInput.classList.remove('is-valid');
        return false;
      } else if (!emailRegex.test(email)) {
        emailError.textContent = 'Por favor ingrese un correo electrónico válido';
        emailInput.classList.add('is-invalid');
        emailInput.classList.remove('is-valid');
        return false;
      } else {
        emailError.textContent = '';
        emailInput.classList.remove('is-invalid');
        emailInput.classList.add('is-valid');
        return true;
      }
    }
    
    function validatePassword() {
      const password = passwordInput.value;
      
      if (password === '') {
        passwordError.textContent = 'La contraseña es obligatoria';
        passwordInput.classList.add('is-invalid');
        passwordInput.classList.remove('is-valid');
        return false;
      } else if (password.length < 6) {
        passwordError.textContent = 'La contraseña debe tener al menos 6 caracteres';
        passwordInput.classList.add('is-invalid');
        passwordInput.classList.remove('is-valid');
        return false;
      } else {
        passwordError.textContent = '';
        passwordInput.classList.remove('is-invalid');
        passwordInput.classList.add('is-valid');
        return true;
      }
    }
    
    function validateRol() {
      const rol = rolSelect.value;
      
      if (rol === '' || rol === null) {
        rolError.textContent = 'Debe seleccionar un rol';
        rolSelect.classList.add('is-invalid');
        rolSelect.classList.remove('is-valid');
        return false;
      } else {
        rolError.textContent = '';
        rolSelect.classList.remove('is-invalid');
        rolSelect.classList.add('is-valid');
        return true;
      }
    }
    
    // Validar campos al cargar la página si ya fueron modificados
    validateEmail();
    validatePassword();
    validateRol();
  });
</script>
</body>
</html>