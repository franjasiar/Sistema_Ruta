<?php
session_start();

include 'includes/conexion.php';

$error = '';

if(isset($_POST['login'])){
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    
    // Buscar usuario en la base de datos
    $sql = "SELECT id, usuario, password, nombre_completo, email, telefono, activo 
            FROM usuarios 
            WHERE (usuario = '" . escapar($usuario) . "' OR email = '" . escapar($usuario) . "') 
            AND activo = 1";
    
    $result = $conexion->query($sql);
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nombre'] = $user['nombre_completo'];
            $_SESSION['usuario_email'] = $user['email'];
            $_SESSION['usuario_telefono'] = $user['telefono'];
            
            // Actualizar último acceso
            $update_sql = "UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = " . $user['id'];
            $conexion->query($update_sql);
            
            // Redirigir
            if(isset($_SESSION['redirect_after_login'])) {
                $redirect = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                header("Location: $redirect");
            } else {
                header("Location: agenda.php");
            }
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos";
        }
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}

// Guardar la página de origen
if(isset($_SERVER['HTTP_REFERER']) && !strpos($_SERVER['HTTP_REFERER'], 'login.php') && !strpos($_SERVER['HTTP_REFERER'], 'registro.php')) {
    $_SESSION['redirect_after_login'] = $_SERVER['HTTP_REFERER'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Alcaldía de Cali</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
    <style>
        /* Estilos personalizados para iconos y tarjetas */
        .icono-grande {
            font-size: 3rem; /* Tamaño mediano para el icono principal */
        }
        
        .icono-mediano {
            font-size: 1rem; /* Tamaño pequeño para iconos de input */
        }
        
        .icono-boton {
            font-size: 0.9rem; /* Tamaño pequeño para iconos de botones */
            margin-right: 5px;
        }
        
        /* Ajustes de la tarjeta */
        .card-custom {
            max-width: 400px; /* Ancho máximo reducido */
            margin: 0 auto;
            border-radius: 15px; /* Bordes redondeados */
            box-shadow: 0 5px 20px rgba(0,0,0,0.1) !important; /* Sombra más sutil */
        }
        
        /* Header de la tarjeta */
        .card-header-custom {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            border-radius: 15px 15px 0 0 !important;
            padding: 1.2rem 1rem !important; /* Padding reducido */
        }
        
        /* Ajuste de inputs más pequeños */
        .input-group-custom .input-group-text {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 0.3rem 0.8rem; /* Padding reducido */
            font-size: 0.9rem;
        }
        
        .input-group-custom .form-control {
            background-color: #f8f9fa;
            padding: 0.3rem 0.8rem; /* Inputs más pequeños */
            font-size: 0.9rem;
            height: auto; /* Altura automática */
            border: 1px solid #dee2e6;
        }
        
        .input-group-custom .form-control:focus {
            background-color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
            border-color: #86b7fe;
        }
        
        /* Labels más pequeños */
        .form-label {
            font-size: 0.85rem;
            margin-bottom: 0.2rem;
            font-weight: 500;
            color: #495057;
        }
        
        /* Botón principal más pequeño */
        .btn-login {
            padding: 0.4rem 1rem !important; /* Botón más pequeño */
            font-size: 0.9rem;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(13, 110, 253, 0.2);
        }
        
        /* Botón de registro más pequeño */
        .btn-registro {
            padding: 0.4rem 1rem !important;
            font-size: 0.9rem;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        
        .btn-registro:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(25, 135, 84, 0.2);
        }
        
        /* Títulos más pequeños */
        .titulo-card {
            font-size: 1.2rem;
            font-weight: 600;
            margin-top: 5px;
            margin-bottom: 0.2rem;
        }
        
        .subtitulo-card {
            font-size: 0.75rem;
            opacity: 0.9;
        }
        
        /* Espaciado general reducido */
        .card-body-custom {
            padding: 1.2rem !important;
        }
        
        /* Separador más delgado */
        hr {
            margin: 1rem 0;
            opacity: 0.5;
        }
        
        /* Alert más pequeño */
        .alert {
            padding: 0.5rem 1rem;
            margin-bottom: 1rem;
            font-size: 0.85rem;
        }
        
        /* Enlace de olvidé contraseña más pequeño */
        .small {
            font-size: 0.75rem;
        }
        
        /* Espaciado entre elementos */
        .mb-4 {
            margin-bottom: 0.8rem !important;
        }
        
        .mt-4 {
            margin-top: 0.8rem !important;
        }
        
        .my-4 {
            margin-top: 0.8rem !important;
            margin-bottom: 0.8rem !important;
        }
        
        /* Texto del párrafo más pequeño */
        p {
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="card shadow-lg border-0 card-custom">
                    <div class="card-header bg-primary text-white text-center card-header-custom">
                        <i class="bi bi-shield-lock-fill icono-grande"></i>
                        <h4 class="mb-0 titulo-card">Sistema de Gestión</h4>
                        <p class="small mb-0 subtitulo-card">Ruta de Atención Subsecretaría de Derechos Humanos</p>
                    </div>
                    <div class="card-body card-body-custom">
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-4">
                                <label class="form-label">Usuario o Email</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text"><i class="bi bi-person icono-mediano"></i></span>
                                    <input type="text" class="form-control" name="usuario" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Contraseña</label>
                                <div class="input-group input-group-custom">
                                    <span class="input-group-text"><i class="bi bi-lock icono-mediano"></i></span>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                            </div>
                            <button type="submit" name="login" class="btn btn-primary w-100 btn-login">
                                <i class="bi bi-box-arrow-in-right icono-boton"></i> Acceder al sistema
                            </button>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-center">
                            <p class="mb-2 fw-bold">¿No tienes cuenta?</p>
                            <a href="registro.php" class="btn btn-outline-success w-100 btn-registro">
                                <i class="bi bi-person-plus icono-boton"></i> Registrarse
                            </a>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <a href="#" class="text-muted small">¿Olvidaste tu contraseña?</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>