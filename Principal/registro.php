<?php
session_start();
include 'includes/conexion.php';

$errores = [];
$exito = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibir y limpiar datos
    $nombre_completo = trim($_POST['nombre_completo']);
    $tipo_documento = $_POST['tipo_documento'];
    $numero_documento = trim($_POST['numero_documento']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];
    $confirmar_password = $_POST['confirmar_password'];
    $terminos = isset($_POST['terminos']) ? true : false;
    
    // Validaciones
    if (empty($nombre_completo)) {
        $errores[] = "El nombre completo es obligatorio";
    }
    
    if (empty($numero_documento)) {
        $errores[] = "El número de documento es obligatorio";
    }
    
    if (empty($email)) {
        $errores[] = "El correo electrónico es obligatorio";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido";
    }
    
    if (empty($telefono)) {
        $errores[] = "El teléfono es obligatorio";
    } elseif (!preg_match('/^[0-9]{7,15}$/', $telefono)) {
        $errores[] = "El teléfono debe tener entre 7 y 15 dígitos";
    }
    
    if (empty($usuario)) {
        $errores[] = "El nombre de usuario es obligatorio";
    } elseif (strlen($usuario) < 4) {
        $errores[] = "El usuario debe tener al menos 4 caracteres";
    }
    
    if (empty($password)) {
        $errores[] = "La contraseña es obligatoria";
    } elseif (strlen($password) < 6) {
        $errores[] = "La contraseña debe tener al menos 6 caracteres";
    } elseif ($password != $confirmar_password) {
        $errores[] = "Las contraseñas no coinciden";
    }
    
    if (!$terminos) {
        $errores[] = "Debes aceptar los términos y condiciones";
    }
    
    // Validar que el usuario no exista
    if (empty($errores)) {
        // Verificar usuario
        $check_usuario = "SELECT id FROM ciudadanos WHERE usuario = '" . escapar($usuario) . "'";
        $result_usuario = $conexion->query($check_usuario);
        
        if ($result_usuario->num_rows > 0) {
            $errores[] = "El nombre de usuario ya está en uso";
        }
        
        // Verificar email
        $check_email = "SELECT id FROM usuarios WHERE email = '" . escapar($email) . "'";
        $result_email = $conexion->query($check_email);
        
        if ($result_email->num_rows > 0) {
            $errores[] = "El correo electrónico ya está registrado";
        }
        
        // Verificar documento
        $check_documento = "SELECT id FROM ciudadanos WHERE numero_documento = '" . escapar($numero_documento) . "'";
        $result_documento = $conexion->query($check_documento);
        
        if ($result_documento->num_rows > 0) {
            $errores[] = "El número de documento ya está registrado";
        }
    }
    
    // Si no hay errores, registrar usuario
    if (empty($errores)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO ciudadanos ( 
            nombre_completo, 
            tipo_documento, 
            numero_documento, 
            email, 
            telefono, 
            direccion, 
            fecha_nacimiento, 
            usuario, 
            password, 
            rol,
            fecha_registro
        ) VALUES (
            '" . escapar($nombre_completo) . "',
            '" . escapar($tipo_documento) . "',
            '" . escapar($numero_documento) . "',
            '" . escapar($email) . "',
            '" . escapar($telefono) . "',
            '" . escapar($direccion) . "',
            '" . escapar($fecha_nacimiento) . "',
            '" . escapar($usuario) . "',
            '" . escapar($password_hash) . "',
            'usuario',
            NOW()
        )";
        
        if ($conexion->query($sql)) {
            $usuario_id = $conexion->insert_id;
            $exito = "Registro exitoso. Ahora puedes iniciar sesión.";
            
            // Iniciar sesión automáticamente
            $_SESSION['usuario'] = $usuario;
            $_SESSION['usuario_id'] = $usuario_id;
            $_SESSION['usuario_nombre'] = $nombre_completo;
            $_SESSION['usuario_email'] = $email;
            $_SESSION['usuario_telefono'] = $telefono;
            
            // Redirigir después de 3 segundos
            header("refresh:3;url=agenda.php");
        } else {
            $errores[] = "Error al registrar: " . $conexion->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario - Alcaldía de Cali</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body class="bg-light">

<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-person-plus-fill me-2"></i>Registro de Ciudadano</h4>
                    <p class="small mb-0">Complete el formulario para agendar citas en la Secretaría de Derechos Humanos</p>
                </div>
                
                <div class="card-body p-4">
                    <?php if (!empty($errores)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errores as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($exito): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill"></i> <?php echo $exito; ?>
                            <br>Serás redirigido a la agenda en 3 segundos...
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" onsubmit="return validarFormularioRegistro()" id="formRegistro">
                        <!-- Información personal -->
                        <h5 class="text-primary mb-3"><i class="bi bi-person-badge"></i> Información personal</h5>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Nombre completo *</label>
                                <input type="text" class="form-control" name="nombre_completo" 
                                       value="<?php echo isset($_POST['nombre_completo']) ? htmlspecialchars($_POST['nombre_completo']) : ''; ?>" 
                                       required placeholder="Ingrese sus nombres y apellidos">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tipo de documento *</label>
                                <select class="form-select" name="tipo_documento" required>
                                    <option value="">Seleccione</option>
                                    <option value="CC" <?php echo (isset($_POST['tipo_documento']) && $_POST['tipo_documento'] == 'CC') ? 'selected' : ''; ?>>Cédula de Ciudadanía</option>
                                    <option value="CE" <?php echo (isset($_POST['tipo_documento']) && $_POST['tipo_documento'] == 'CE') ? 'selected' : ''; ?>>Cédula de Extranjería</option>
                                    <option value="TI" <?php echo (isset($_POST['tipo_documento']) && $_POST['tipo_documento'] == 'TI') ? 'selected' : ''; ?>>Tarjeta de Identidad</option>
                                    <option value="PAS" <?php echo (isset($_POST['tipo_documento']) && $_POST['tipo_documento'] == 'PAS') ? 'selected' : ''; ?>>Pasaporte</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Número de documento *</label>
                                <input type="text" class="form-control" name="numero_documento" 
                                       value="<?php echo isset($_POST['numero_documento']) ? htmlspecialchars($_POST['numero_documento']) : ''; ?>" 
                                       required placeholder="Sin puntos ni espacios">
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fecha de nacimiento</label>
                                <input type="date" class="form-control" name="fecha_nacimiento" 
                                       value="<?php echo isset($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : ''; ?>"
                                       max="<?php echo date('Y-m-d', strtotime('-18 years')); ?>">
                                <small class="text-muted">Debe ser mayor de 18 años</small>
                            </div>
                        </div>
                        
                        <!-- Información de contacto -->
                        <h5 class="text-primary mb-3 mt-4"><i class="bi bi-envelope"></i> Información de contacto</h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Correo electrónico *</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                       required placeholder="ejemplo@correo.com">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Teléfono *</label>
                                <input type="tel" class="form-control" name="telefono" 
                                       value="<?php echo isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : ''; ?>" 
                                       required placeholder="Ej: 3001234567">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Dirección</label>
                            <input type="text" class="form-control" name="direccion" 
                                   value="<?php echo isset($_POST['direccion']) ? htmlspecialchars($_POST['direccion']) : ''; ?>" 
                                   placeholder="Dirección de residencia">
                        </div>
                        
                        <!-- Información de acceso -->
                        <h5 class="text-primary mb-3 mt-4"><i class="bi bi-shield-lock"></i> Información de acceso</h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Usuario *</label>
                                <input type="text" class="form-control" name="usuario" 
                                       value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>" 
                                       required placeholder="Mínimo 4 caracteres" minlength="4">
                                <small class="text-muted">Nombre de usuario para iniciar sesión</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contraseña *</label>
                                <input type="password" class="form-control" name="password" 
                                       required placeholder="Mínimo 6 caracteres" minlength="6" id="password">
                                <small class="text-muted">Mínimo 6 caracteres</small>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Confirmar contraseña *</label>
                                <input type="password" class="form-control" name="confirmar_password" 
                                       required placeholder="Repita su contraseña" id="confirmar_password">
                            </div>
                        </div>
                        
                        <!-- Términos y condiciones -->
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="terminos" id="terminos" <?php echo isset($_POST['terminos']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="terminos">
                                Acepto los <a href="#" data-bs-toggle="modal" data-bs-target="#modalTerminos">términos y condiciones</a> y la política de tratamiento de datos
                            </label>
                        </div>
                        
                        <!-- Botones -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-person-check"></i> Registrarse
                            </button>
                            
                            <div class="text-center mt-3">
                                ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Términos y Condiciones -->
<div class="modal fade" id="modalTerminos" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Términos y Condiciones</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>1. Tratamiento de datos personales</h6>
                <p>La Alcaldía de Cali, a través de la Secretaría de Derechos Humanos, recopilará y tratará sus datos personales de acuerdo con la Ley 1581 de 2012 y el Decreto 1377 de 2013.</p>
                
                <h6>2. Finalidad del registro</h6>
                <p>Sus datos serán utilizados para:</p>
                <ul>
                    <li>Gestionar citas y atenciones en la Secretaría de Derechos Humanos</li>
                    <li>Enviar información relevante sobre sus procesos</li>
                    <li>Contactarlo en caso de emergencias o cambios en las citas</li>
                    <li>Generar estadísticas anonimizadas para mejorar los servicios</li>
                </ul>
                
                <h6>3. Responsabilidad del usuario</h6>
                <p>El usuario es responsable de la veracidad de la información proporcionada y de mantener la confidencialidad de sus credenciales de acceso.</p>
                
                <h6>4. Derechos del titular</h6>
                <p>Puede ejercer sus derechos de acceso, corrección, actualización y supresión de sus datos personales mediante solicitud escrita en nuestras oficinas o a través del correo electrónico datospersonales@cali.gov.co</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
function validarFormularioRegistro() {
    // Validar contraseñas
    const password = document.getElementById('password').value;
    const confirmar = document.getElementById('confirmar_password').value;
    
    if (password !== confirmar) {
        alert('Las contraseñas no coinciden');
        return false;
    }
    
    // Validar teléfono (solo números)
    const telefono = document.querySelector('input[name="telefono"]').value;
    const telefonoRegex = /^[0-9]{7,15}$/;
    if (!telefonoRegex.test(telefono)) {
        alert('El teléfono debe contener solo números y tener entre 7 y 15 dígitos');
        return false;
    }
    
    // Validar documento (solo números)
    const documento = document.querySelector('input[name="numero_documento"]').value;
    const documentoRegex = /^[0-9]{5,12}$/;
    if (!documentoRegex.test(documento)) {
        alert('El número de documento debe contener solo números y tener entre 5 y 12 dígitos');
        return false;
    }
    
    return true;
}

// Validación en tiempo real para el teléfono
document.querySelector('input[name="telefono"]').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});

document.querySelector('input[name="numero_documento"]').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>