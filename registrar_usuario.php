<?php
session_start();

// Configuración de la base de datos
$host = 'localhost';
$dbname = 'juridico';
$username = 'root';
$password = '';

// Procesar registro de usuario
//if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['registrar'])) {
if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST") {
    // Procesar formulario


    // Sanitizar datos
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $rol = $_POST['rol'];
    $contraseña = $_POST['contraseña'];
    $rcontraseña = $_POST['rcontraseña'];
    $terminos = isset($_POST['terminos']) ? 'Sí' : 'No';
    
    // Validaciones
    $errores = [];
    
    if (empty($nombre)) {
        $errores[] = "El nombre completo es obligatorio.";
    }
    
    if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Debe ingresar un correo electrónico válido.";
    }
    
    if (empty($rol) || $rol == "Seleccione el Rol") {
        $errores[] = "Debe seleccionar un rol.";
    }
    
    if (strlen($contraseña) < 8) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres.";
    }
    
    if ($contraseña !== $rcontraseña) {
        $errores[] = "Las contraseñas no coinciden.";
    }
    
    if (!isset($_POST['terminos'])) {
        $errores[] = "Debe aceptar los términos y condiciones.";
    }
    
    if (empty($errores)) {
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Verificar si el correo ya existe en tbl_registro
            $stmt = $pdo->prepare("SELECT * FROM tbl_registro WHERE `Correo Electrónico` = ?");
            $stmt->execute([$correo]);
            $usuario_existente = $stmt->fetch();
            
            if ($usuario_existente) {
                $_SESSION['mensaje'] = "Ya existe un usuario registrado con este correo electrónico.";
                $_SESSION['tipo_mensaje'] = "error";
            } else {
                // Encriptar contraseña
                $contraseña_hash = password_hash($contraseña, PASSWORD_DEFAULT);
                
                // Insertar nuevo usuario en tbl_registro
                $sql = "INSERT INTO tbl_registro (`Nombre Usuario`, `Correo Electrónico`, `Rol`, `Contraseña`) VALUES (?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                
                // Ejecutar la inserción
                $resultado = $stmt->execute([$nombre, $correo, $rol, $contraseña_hash]);
                
                if ($resultado) {
                    $_SESSION['mensaje'] = "✅ Usuario registrado correctamente. Ahora puede iniciar sesión.";
                    $_SESSION['tipo_mensaje'] = "success";
                    
                    // Redirigir al login después de registro exitoso
                    header("Location: registrar_usuario.php");
                    exit();
                } else {
                    $_SESSION['mensaje'] = "❌ Error al registrar el usuario. Por favor, intente nuevamente.";
                    $_SESSION['tipo_mensaje'] = "error";
                }
            }
        } catch(PDOException $e) {
            error_log("Error en registro: " . $e->getMessage());
            $_SESSION['mensaje'] = "❌ Error en el sistema: " . $e->getMessage() . ". Por favor, intente más tarde.";
            $_SESSION['tipo_mensaje'] = "error";
        }
    } else {
        $_SESSION['mensaje'] = implode("<br>", $errores);
        $_SESSION['tipo_mensaje'] = "error";
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Verificar estructura de la tabla para debugging
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Obtener estructura de la tabla
    $stmt = $pdo->query("DESCRIBE tbl_registro");
    $estructura = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Guardar para debugging
    $_SESSION['debug_estructura'] = $estructura;
    
} catch(PDOException $e) {
    error_log("Error al obtener estructura: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registro - Sistema Ruta de Atención DDHH</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../Sistema_Ruta/plantilla/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="../Sistema_Ruta/plantilla/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../Sistema_Ruta/plantilla/dist/css/adminlte.min.css">
  
  <!-- Estilos personalizados -->
  <style>
    :root {
      
       --primary-color: #4b6cb7;
      --secondary-color: #182848;
      --success-color: #27ae60;
      --danger-color: #e74c3c;
    }
    
    .register-page {
      background: linear-gradient(135deg, #ffffffff 0%, #3598eaff 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      padding: 20px;
    }
    
    .register-box {
      width: 100%;
      max-width: 480px;
    }
    
    .card {
      box-shadow: 0 15px 35px rgba(2, 6, 100, 0.88);
      border: none;
      border-radius: 15px;
      overflow: hidden;
    }
    
    .card-header {
      background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
      border-bottom: none;
      padding: 2rem 1rem;
    }
    
    .card-header a {
      color: white;
      text-decoration: none;
      font-size: 2rem;
    }
    
    .card-body {
      padding: 2rem;
    }
    
    .login-box-msg {
      font-size: 1.1rem;
      margin-bottom: 1.5rem;
      color: var(--secondary-color);
    }
    
    .input-group-text {
      background-color: #f8f9fa;
      border-right: 0;
    }
    
    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }
    
    .custom-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }
    
    .btn-primary {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      border: none;
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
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
      background-color: #f39c12;
      width: 50%;
    }
    
    .strength-strong {
      background-color: var(--success-color);
      width: 100%;
    }
    
    .terms-link {
      color: var(--primary-color);
      text-decoration: none;
      cursor: pointer;
    }
    
    .terms-link:hover {
      text-decoration: underline;
      color: var(--secondary-color);
    }
    
    .alert {
      border-radius: 8px;
      border: none;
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
    
    .toggle-password {
      cursor: pointer;
      border-left: 0;
      background-color: #f8f9fa;
    }
    
    .debug-info {
      background: #f8f9fa;
      border-left: 4px solid var(--primary-color);
      padding: 10px;
      margin: 10px 0;
      font-size: 12px;
    }
  </style>
</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="index.php" class="h1">
        <i class="fas fa-user-plus me-2"></i><b>Registro</b>
      </a>
      <p class="mb-0 mt-2 text-white-50">Sistema de Información Ruta de Atención DDHH</p>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Crear una nueva cuenta de usuario</p>
      
      <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?php echo $_SESSION['tipo_mensaje'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
          <div class="d-flex align-items-center">
            <i class="fas fa-<?php echo $_SESSION['tipo_mensaje'] === 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
            <div><?php echo $_SESSION['mensaje']; ?></div>
          </div>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <?php 
        // Mostrar información de debug si hay error
        if ($_SESSION['tipo_mensaje'] === 'error' && isset($_SESSION['debug_estructura'])): 
        ?>
          <div class="debug-info">
            <strong>Debug - Estructura de tabla:</strong><br>
            <?php 
            foreach ($_SESSION['debug_estructura'] as $campo) {
                echo "Campo: {$campo['Field']} - Tipo: {$campo['Type']} - Null: {$campo['Null']}<br>";
            }
            ?>
          </div>
        <?php endif; ?>
        <?php 
        unset($_SESSION['mensaje']);
        unset($_SESSION['tipo_mensaje']);
        unset($_SESSION['debug_estructura']);
        ?>
      <?php endif; ?>

      <form method="post" id="registroForm">
        <div class="form-group">
          <div class="input-group">
            <input type="text" name="nombre" class="form-control" placeholder="Nombre completo" required value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>
          <div class="form-text text-muted" id="nombreError"></div>
        </div>

        <div class="form-group">
          <div class="input-group">
            <input type="email" name="correo" class="form-control" placeholder="Correo electrónico" required value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
          </div>
          <div class="form-text text-muted" id="emailError"></div>
        </div>

        <div class="form-group">
          <label for="rol" class="font-weight-normal">Rol <span class="text-danger">*</span></label>
          <select name="rol" class="form-control custom-select" required id="rol">
            <option value="" selected disabled>Seleccione el Rol</option>
            <option value="Administrador" <?php echo (isset($_POST['rol']) && $_POST['rol'] == 'Administrador') ? 'selected' : ''; ?>>Administrador</option>
            <option value="Jurídico" <?php echo (isset($_POST['rol']) && $_POST['rol'] == 'Jurídico') ? 'selected' : ''; ?>>Jurídico</option>
            <option value="Psicosocial" <?php echo (isset($_POST['rol']) && $_POST['rol'] == 'Psicosocial') ? 'selected' : ''; ?>>Psicosocial</option>
          </select>
          <div class="form-text text-muted" id="rolError"></div>
        </div>

        <div class="form-group">
          <div class="input-group">
            <input type="password" name="contraseña" class="form-control" placeholder="Contraseña" required id="contraseña" minlength="8">
            <div class="input-group-append">
              <div class="input-group-text toggle-password" data-target="contraseña">
                <span class="fas fa-eye"></span>
              </div>
            </div>
          </div>
          <div class="password-strength mt-2" id="passwordStrength"></div>
          <div class="form-text text-muted">La contraseña debe tener al menos 8 caracteres.</div>
        </div>

        <div class="form-group">
          <div class="input-group">
            <input type="password" name="rcontraseña" class="form-control" placeholder="Repita contraseña" required id="rcontraseña" minlength="8">
            <div class="input-group-append">
              <div class="input-group-text toggle-password" data-target="rcontraseña">
                <span class="fas fa-eye"></span>
              </div>
            </div>
          </div>
          <div class="form-text text-muted" id="passwordMatch"></div>
        </div>

        <div class="form-group">
          <div class="icheck-primary">
            <input type="checkbox" id="agreeTerms" name="terminos" value="1" required <?php echo (isset($_POST['terminos'])) ? 'checked' : ''; ?>>
            <label for="agreeTerms">
             Acepto los <a href="#" class="terms-link" data-toggle="modal" data-target="#termsModal">términos y condiciones</a>
            </label>
          </div>
          <div class="form-text text-muted" id="termsError"></div>
        </div>

        <div class="row">
          <div class="col-8">
            <div class="d-flex align-items-center h-100">
              <a href="index.php" class="text-primary">
                <i class="fas fa-arrow-left me-1"></i> Volver al login
              </a>
            </div>
          </div>
          <div class="col-4">
            <button type="submit" name="registrar" class="btn btn-primary btn-block" id="btnRegistrar">
              <i class="fas fa-user-plus me-1"></i> Registrar
            </button>
          </div>
        </div>
      </form>

      <!-- Información de debug para desarrollo -->
      
    </div>
  </div>
</div>

<!-- Modal Términos y Condiciones -->
<div class="modal fade" id="termsModal" tabindex="-1" role="dialog" aria-labelledby="termsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="termsModalLabel">
          <i class="fas fa-file-contract me-2"></i>Términos y Condiciones
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="terms-content">
          <h6 class="text-primary">1. Aceptación de los Términos</h6>
          <p>Al registrarse en el Sistema de Información Ruta de Atención, Prevención y Protección de DDHH, usted acepta cumplir con estos términos y condiciones.</p>
          
          <h6 class="text-primary">2. Uso del Sistema</h6>
          <p>El usuario se compromete a utilizar el sistema de manera responsable y ética, respetando la confidencialidad de la información.</p>
          
          <h6 class="text-primary">3. Protección de Datos</h6>
          <p>La información personal será tratada de acuerdo con la ley de protección de datos personales y solo será utilizada para los fines del sistema.</p>
          
          <h6 class="text-primary">4. Responsabilidades</h6>
          <p>El usuario es responsable de mantener la confidencialidad de su contraseña y de todas las actividades que ocurran bajo su cuenta.</p>
          
          <h6 class="text-primary">5. Modificaciones</h6>
          <p>Nos reservamos el derecho de modificar estos términos en cualquier momento. Los cambios serán notificados a los usuarios.</p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          <i class="fas fa-times me-1"></i>Cerrar
        </button>
        <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="document.getElementById('agreeTerms').checked = true;">
          <i class="fas fa-check me-1"></i>Aceptar Términos
        </button>
      </div>
    </div>
  </div>
</div>

<!-- jQuery -->
<script src="../Sistema_Ruta/plantilla/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../Sistema_Ruta/plantilla/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../Sistema_Ruta/plantilla/dist/js/adminlte.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    console.log('Página de registro cargada');

    // Mostrar/ocultar contraseña
    document.querySelectorAll('.toggle-password').forEach(button => {
      button.addEventListener('click', function() {
        const target = this.getAttribute('data-target');
        const input = document.getElementById(target);
        const icon = this.querySelector('span');
        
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
    const passwordInput = document.getElementById('contraseña');
    const confirmPassword = document.getElementById('rcontraseña');
    const passwordStrength = document.getElementById('passwordStrength');
    const passwordMatch = document.getElementById('passwordMatch');
    const btnRegistrar = document.getElementById('btnRegistrar');
    const form = document.getElementById('registroForm');
    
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
        passwordStrength.style.display = 'none';
      } else {
        passwordStrength.style.display = 'block';
        if (strength < 2) {
          passwordStrength.className += ' strength-weak';
        } else if (strength < 4) {
          passwordStrength.className += ' strength-medium';
        } else {
          passwordStrength.className += ' strength-strong';
        }
      }
      
      validatePasswordMatch();
    });
    
    // Validar coincidencia de contraseñas
    function validatePasswordMatch() {
      const password = passwordInput.value;
      const confirm = confirmPassword.value;
      
      if (confirm.length === 0) {
        passwordMatch.textContent = '';
        passwordMatch.className = 'form-text text-muted';
        btnRegistrar.disabled = false;
      } else if (password === confirm) {
        passwordMatch.textContent = '✓ Las contraseñas coinciden';
        passwordMatch.className = 'form-text text-success';
        btnRegistrar.disabled = false;
      } else {
        passwordMatch.textContent = '✗ Las contraseñas no coinciden';
        passwordMatch.className = 'form-text text-danger';
        btnRegistrar.disabled = true;
      }
    }
    
    confirmPassword.addEventListener('input', validatePasswordMatch);
    
    // Validación del formulario en el cliente
    form.addEventListener('submit', function(e) {
      let isValid = true;
      const errors = [];
      
      // Validar nombre
      const nombre = document.querySelector('input[name="nombre"]').value.trim();
      if (nombre.length < 2) {
        document.getElementById('nombreError').textContent = 'El nombre debe tener al menos 2 caracteres';
        document.getElementById('nombreError').className = 'form-text text-danger';
        isValid = false;
        errors.push('Nombre muy corto');
      } else {
        document.getElementById('nombreError').textContent = '';
        document.getElementById('nombreError').className = 'form-text text-muted';
      }
      
      // Validar email
      const email = document.querySelector('input[name="correo"]').value;
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        document.getElementById('emailError').textContent = 'Ingrese un correo electrónico válido';
        document.getElementById('emailError').className = 'form-text text-danger';
        isValid = false;
        errors.push('Email inválido');
      } else {
        document.getElementById('emailError').textContent = '';
        document.getElementById('emailError').className = 'form-text text-muted';
      }
      
      // Validar rol
      const rol = document.getElementById('rol').value;
      if (!rol) {
        document.getElementById('rolError').textContent = 'Debe seleccionar un rol';
        document.getElementById('rolError').className = 'form-text text-danger';
        isValid = false;
        errors.push('Rol no seleccionado');
      } else {
        document.getElementById('rolError').textContent = '';
        document.getElementById('rolError').className = 'form-text text-muted';
      }
      
      // Validar contraseña
      if (passwordInput.value.length < 8) {
        isValid = false;
        errors.push('Contraseña muy corta');
      }
      
      // Validar términos
      const terms = document.getElementById('agreeTerms').checked;
      if (!terms) {
        document.getElementById('termsError').textContent = 'Debe aceptar los términos y condiciones';
        document.getElementById('termsError').className = 'form-text text-danger';
        isValid = false;
        errors.push('Términos no aceptados');
      } else {
        document.getElementById('termsError').textContent = '';
        document.getElementById('termsError').className = 'form-text text-muted';
      }
      
      if (!isValid) {
        e.preventDefault();
        console.log('Errores de validación:', errors);
        alert('Por favor, corrija los errores en el formulario:\n- ' + errors.join('\n- '));
      } else {
        console.log('Formulario válido, enviando...');
        btnRegistrar.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Registrando...';
        btnRegistrar.disabled = true;
      }
    });
  });
</script>
</body>
</html>