<?php
session_start(); // INICIO DE SESIÓN

// VERIFICAR SI EL USUARIO ESTÁ AUTENTICADO
if (!isset($_SESSION['usuario_id'])) {
    // Si no hay sesión activa, redirigir al login
    header("Location: ../index.php");
    exit();
}

// CAPTURAR DATOS DEL USUARIO AUTENTICADO
$usuario_registro_id = $_SESSION['usuario_id'];
$usuario_registro_nombre = $_SESSION['nombre_usuario'] ?? 'Usuario';
$usuario_registro_rol = $_SESSION['rol'] ?? 'Usuario';
$usuario_email = $_SESSION['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-QWD0ZLZ0M9"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-QWD0ZLZ0M9');
    </script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Información - Ruta de Atención</title>
    <link rel="icon" type="image/x-icon" href="../../../Sistema_Ruta/favicon.ico">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="../plantilla/plugins/fontawesome-free/css/all.min.css">
    <!-- IonIcons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../plantilla/dist/css/adminlte.min.css">
    
    <!-- Bootstrap 5 para componentes adicionales -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Estilos del Banner -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">
    
    <style>
        /* Estilos del banner (mantenidos de tu código original pero mejor organizados) */
        .banner-container {
            max-width: 1800px;
            margin: 40px auto;
            padding: 30px;
            font-family: 'Arial', sans-serif;
        }

        .banner-title {
            text-align: center;
            font-size: 3rem;
            font-family: 'Poppins', 'Segoe UI', Roboto, sans-serif;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
            margin-bottom: 30px;
            position: relative;
            background: linear-gradient(90deg, #012c5bff, #036fecff, #65c8f3ff, #020d84ff);
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientMove 6s ease infinite;
            text-shadow: 0 2px 8px rgba(20, 21, 23, 0.98);
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .banner-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #0779f2ff, #2ecc71);
            margin: 15px auto;
            border-radius: 2px;
        }

        .banner-slider {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(70, 163, 244, 0.97);
            background: #f8f9fa;
        }

        .slider-track {
            display: flex;
            transition: transform 0.4s ease-in-out;
            height: 900px;
        }

        .slide {
            min-width: 100%;
            position: relative;
            overflow: hidden;
        }

        .slide-link {
            display: block;
            width: 100%;
            height: 100%;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
        }

        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .slide:hover img {
            transform: scale(1.05);
        }

        .slide-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            padding: 30px;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .slide:hover .slide-overlay {
            transform: translateY(0);
        }

        .slide-title {
            font-size: 1.5rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .slide-description {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .slider-nav {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
            padding: 0 20px;
            z-index: 10;
        }

        .nav-btn {
            background: rgba(255,255,255,0.8);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.2rem;
            color: #119bf7ff;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 20;
        }

        .nav-btn:hover {
            background: white;
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .slider-dots {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #bdc3c7;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dot.active {
            background: #fcfcfcff;
            transform: scale(1.2);
        }

        .dot:hover {
            background: #0e27a4ff;
        }

        .no-images {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
            font-size: 1.1rem;
        }
        
        /* Estilos para información de usuario */
        .user-info-container {
            background: linear-gradient(135deg, #1a4569 0%, #2c3e50 100%);
            color: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #f6f6f7ff 0%, #ffffffff 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            font-weight: bold;
            font-size: 1.5rem;
            margin-right: 15px;
        }
        
        .user-details {
            flex: 1;
        }
        
        .user-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .user-role {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .user-email {
            font-size: 0.85rem;
            opacity: 0.8;
        }
        
        .logout-btn {
            background: #ffffffff;
            color: #333333ff;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .logout-btn:hover {
            background: #0086e6ff;
            color: #333;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .welcome-message {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 5px solid #1a4569;
        }
        
        .welcome-title {
            color: #1a4569;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .welcome-text {
            color: #666;
            margin-bottom: 0;
        }
        
        .quick-access-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .quick-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            border-top: 4px solid #1a4569;
        }
        
        .quick-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            color: #1a4569;
        }
        
        .quick-card-icon {
            font-size: 2rem;
            color: #1a4569;
            margin-bottom: 10px;
        }
        
        .quick-card-title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .quick-card-desc {
            font-size: 0.85rem;
            color: #666;
        }

        @media (max-width: 768px) {
            .banner-title {
                font-size: 2rem;
            }
            
            .slider-track {
                height: 300px;
            }
            
            .nav-btn {
                width: 40px;
                height: 40px;
            }
            
            .quick-access-cards {
                grid-template-columns: 1fr;
            }
            
            .user-info-container {
                flex-direction: column;
                text-align: center;
            }
            
            .user-avatar {
                margin-right: 0;
                margin-bottom: 10px;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">
  
  <!-- Navbar Principal -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      
      <!-- Enlaces de navegación principal -->
      <li class="nav-item">
        <a href="contacto.php" class="nav-link">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-check" viewBox="0 0 16 16">
            <path d="M2 2a2 2 0 0 0-2 2v8.01A2 2 0 0 0 2 14h5.5a.5.5 0 0 0 0-1H2a1 1 0 0 1-.966-.741l5.64-3.471L8 9.583l7-4.2V8.5a.5.5 0 0 0 1 0V4a2 2 0 0 0-2-2zm3.708 6.208L1 11.105V5.383zM1 4.217V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v.217l-7 4.2z"/>
            <path d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0m-1.993-1.679a.5.5 0 0 0-.686.172l-1.17 1.95-.547-.547a.5.5 0 0 0-.708.708l.774.773a.75.75 0 0 0 1.174-.144l1.335-2.226a.5.5 0 0 0-.172-.686"/>
          </svg>
          <p>Contacto</p>
        </a>
      </li>

      <li class="nav-item">
        <a href="../vista/chat/index.php" class="nav-link">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chat-text" viewBox="0 0 16 16">
            <path d="M2.678 11.894a1 1 0 0 1 .287.801 11 11 0 0 1-.398 2c1.395-.323 2.247-.697 2.634-.893a1 1 0 0 1 .71-.074A8 8 0 0 0 8 14c3.996 0 7-2.807 7-6s-3.004-6-7-6-7 2.808-7 6c0 1.468.617 2.83 1.678 3.894m-.493 3.905a22 22 0 0 1-.713.129c-.2.032-.352-.176-.273-.362a10 10 0 0 0 .244-.637l.003-.01c.248-.72.45-1.548.524-2.319C.743 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7-3.582 7-8 7a9 9 0 0 1-2.347-.306c-.52.263-1.639.742-3.468 1.105"/>
            <path d="M4 5.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8m0 2.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5"/>
          </svg>
          <p>Chatbot Ruta Distrital</p>
        </a>
      </li>

      <li class="nav-item">
        <a href="video.php" class="nav-link">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-play-circle-fill" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.79 5.093A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z"/>
          </svg>
          <p>Video Ruta Distrital</p>
        </a>
      </li>

      <li class="nav-item">
        <a href="estadisticas.php" class="nav-link">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-graph-up-arrow" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M0 0h1v15h15v1H0zm10 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-1 0V4.9l-3.613 4.417a.5.5 0 0 1-.74.037L7.06 6.767l-3.656 5.027a.5.5 0 0 1-.808-.588l4-5.5a.5.5 0 0 1 .758-.06l2.609 2.61L13.445 4H10.5a.5.5 0 0 1-.5-.5"/>
          </svg>
          <p>Estadísticas - Interactivo</p>
        </a>
      </li>

      <li class="nav-item">
        <a href="../Agenda/index.php" class="nav-link">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar2-check-fill" viewBox="0 0 16 16">
            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5m9.954 3H2.545c-.3 0-.545.224-.545.5v1c0 .276.244.5.545.5h10.91c.3 0 .545-.224.545-.5v-1c0-.276-.244-.5-.546-.5m-2.6 5.854a.5.5 0 0 0-.708-.708L7.5 10.793 6.354 9.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0z"/>
          </svg>
          <p>Agenda</p>
        </a>
      </li>

      <!-- Notificaciones -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">MSN</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-header">Mensajes</span>
          <div class="dropdown-divider"></div>
          <a href="mensajes.php" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i> 
            Ver mensajes
          </a>
        </div>
      </li>

      <!-- Botones de utilidad -->
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li>
    </ul>
  </nav>

  <!-- Sidebar Principal -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
      <img src="../plantilla/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Ruta de Atención</span>
    </a>

    <div class="sidebar">
      <!-- Información del Usuario en Sidebar -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="info">
          <a href="#" class="d-block text-white">
            <i class="fas fa-user-circle mr-2"></i>
            <?php echo htmlspecialchars($usuario_registro_nombre); ?>
          </a>
          <span class="text-light" style="font-size: 0.85rem;">
            <i class="fas fa-user-tag mr-1"></i>
            <?php echo htmlspecialchars($usuario_registro_rol); ?>
          </span>
        </div>
      </div>
      
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          
          <!-- Gestión de Usuarios - Accesible para todos los roles -->
          <li class="nav-item">
            <a href="registro_usuarios.php" class="nav-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-people" viewBox="0 0 16 16">
                <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4"/>
              </svg>
              <p>Usuarios</p>
            </a>
          </li>

          <!-- Búsqueda - Accesible para todos los roles -->
          <li class="nav-item">
            <a href="buscador_act.php" class="nav-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-zoom-in" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M6.5 12a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11M13 6.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0"/>
                <path d="M10.344 11.742q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1 6.5 6.5 0 0 1-1.398 1.4z"/>
                <path fill-rule="evenodd" d="M6.5 3a.5.5 0 0 1 .5.5V6h2.5a.5.5 0 0 1 0 1H7v2.5a.5.5 0 0 1-1 0V7H3.5a.5.5 0 0 1 0-1H6V3.5a.5.5 0 0 1 .5-.5"/>
              </svg>
              <p>Buscador</p>
            </a>
          </li>

          <!-- Seguimientos - Solo Admin y Jurídico -->
          <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
          <li class="nav-item">
            <a href="consulta_y_seguimiento.php" class="nav-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-circle" viewBox="0 0 16 16">
                <path d="M2.5 8a5.5 5.5 0 0 1 8.25-4.764.5.5 0 0 0 .5-.866A6.5 6.5 0 1 0 14.5 8a.5.5 0 0 0-1 0 5.5 5.5 0 1 1-11 0"/>
                <path d="M15.354 3.354a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0z"/>
              </svg>
              <p>Consulta Seguimientos</p>
            </a>
          </li>
          <?php endif; ?>

          <!-- Actualizar Registro - Solo Admin y Jurídico -->
          <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
          <li class="nav-item">
            <a href="editar_formulario.php" class="nav-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-hand-thumbs-up" viewBox="0 0 16 16">
                <path d="M8.864.046C7.908-.193 7.02.53 6.956 1.466c-.072 1.051-.23 2.016-.428 2.59-.125.36-.479 1.013-1.04 1.639-.557.623-1.282 1.178-2.131 1.41C2.685 7.288 2 7.87 2 8.72v4.001c0 .845.682 1.464 1.448 1.545 1.07.114 1.564.415 2.068.723l.048.03c.272.165.578.348.97.484.397.136.861.217 1.466.217h3.5c.937 0 1.599-.477 1.934-1.064a1.86 1.86 0 0 0 .254-.912c0-.152-.023-.312-.077-.464.201-.263.38-.578.488-.901.11-.33.172-.762.004-1.149.069-.13.12-.269.159-.403.077-.27.113-.568.113-.857 0-.288-.036-.585-.113-.856a2 2 0 0 0-.138-.362 1.9 1.9 0 0 0 .234-1.734c-.206-.592-.682-1.1-1.2-1.272-.847-.282-1.803-.276-2.516-.211a10 10 0 0 0-.443.05 9.4 9.4 0 0 0-.062-4.509A1.38 1.38 0 0 0 9.125.111zM11.5 14.721H8c-.51 0-.863-.069-1.14-.164-.281-.097-.506-.228-.776-.393l-.04-.024c-.555-.339-1.198-.731-2.49-.868-.333-.036-.554-.29-.554-.55V8.72c0-.254.226-.543.62-.65 1.095-.3 1.977-.996 2.614-1.708.635-.71 1.064-1.475 1.238-1.978.243-.7.407-1.768.482-2.85.025-.362.36-.594.667-.518l.262.66c.16.04.258.143.288.255a8.34 8.34 0 0 1-.145 4.725.5.5 0 0 0 .595.644l.003-.001.014-.003.058-.014a9 9 0 0 1 1.036-.157c.663-.06 1.457-.054 2.11.164.175.058.45.3.57.65.107.308.087.67-.266 1.022l-.353.353.353.354c.043.043.105.141.154.315.048.167.075.37.075.581 0 .212-.027.414-.075.582-.05.174-.111.272-.154.315l-.353.353.353.354c.047.047.109.177.005.488a2.2 2.2 0 0 1-.505.805l-.353.353.353.354c.006.005.041.05.041.17a.9.9 0 0 1-.121.416c-.165.288-.503.56-1.066.56z"/>
              </svg>
              <p>Actualizar Registro</p>
            </a>
          </li>
          <?php endif; ?>

          <!-- Registrar Seguimiento - Solo Admin y Jurídico -->
          <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
          <li class="nav-item">
            <a href="buscar_y_registrar_seguimiento.php" class="nav-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-body-text" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M0 .5A.5.5 0 0 1 .5 0h4a.5.5 0 0 1 0 1h-4A.5.5 0 0 1 0 .5m0 2A.5.5 0 0 1 .5 2h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m9 0a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m-9 2A.5.5 0 0 1 .5 4h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5m5 0a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m7 0a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5m-12 2A.5.5 0 0 1 .5 6h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5m8 0a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m-8 2A.5.5 0 0 1 .5 8h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m7 0a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-7 2a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 0 1h-8a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5"/>
              </svg>
              <p>Registrar Seguimiento</p>
            </a>
          </li>
          <?php endif; ?>

          <!-- Casos - Solo Admin y Jurídico -->
          <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
          <li class="nav-item">
            <a href="datos1.php" class="nav-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-stickies" viewBox="0 0 16 16">
                <path d="M1.5 0A1.5 1.5 0 0 0 0 1.5V13a1 1 0 0 0 1 1V1.5a.5.5 0 0 1 .5-.5H14a1 1 0 0 0-1-1z"/>
                <path d="M3.5 2A1.5 1.5 0 0 0 2 3.5v11A1.5 1.5 0 0 0 3.5 16h6.086a1.5 1.5 0 0 0 1.06-.44l4.915-4.914A1.5 1.5 0 0 0 16 9.586V3.5A1.5 1.5 0 0 0 14.5 2zM3 3.5a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 .5.5V9h-4.5A1.5 1.5 0 0 0 9 10.5V15H3.5a.5.5 0 0 1-.5-.5zm7 11.293V10.5a.5.5 0 0 1 .5-.5h4.293z"/>
              </svg>
              <p>Casos 2024 - 2025</p>
            </a>
          </li>
          <?php endif; ?>

          <!-- Formatos -->
          <!-- Formato Jurídico - Solo Admin y Jurídico -->
          <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
          <li class="nav-item">
            <a href="formato_juridico.php" class="nav-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clipboard-check" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0"/>
                <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z"/>
                <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z"/>
              </svg>
              <p>Formato Jurídico</p>
            </a>
          </li>
          <?php endif; ?>

          <!-- Formato Psicosocial - Accesible para todos los roles -->
          <li class="nav-item">
            <a href="formulario_psicosocial.php" class="nav-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clipboard2-pulse" viewBox="0 0 16 16">
                <path d="M9.5 0a.5.5 0 0 1 .5.5.5.5 0 0 0 .5.5.5.5 0 0 1 .5.5V2a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 2v-.5a.5.5 0 0 1 .5-.5.5.5 0 0 0 .5-.5.5.5 0 0 1 .5-.5z"/>
                <path d="M3 2.5a.5.5 0 0 1 .5-.5H4a.5.5 0 0 0 0-1h-.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1H12a.5.5 0 0 0 0 1h.5a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z"/>
                <path d="M9.979 5.356a.5.5 0 0 0-.968.04L7.92 10.49l-.94-3.135a.5.5 0 0 0-.926-.08L4.69 10H4.5a.5.5 0 0 0 0 1H5a.5.5 0 0 0 .447-.276l.936-1.873 1.138 3.793a.5.5 0 0 0 .968-.04L9.58 7.51l.94 3.135A.5.5 0 0 0 11 11h.5a.5.5 0 0 0 0-1h-.128z"/>
              </svg>
              <p>Formato Psicosocial</p>
            </a>
          </li>

          <!-- Formato Otras Fuentes - Solo Admin y Jurídico -->
          <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
          <li class="nav-item">
            <a href="Fuentes.php" class="nav-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-journal-plus" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 5.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V10a.5.5 0 0 1-1 0V8.5H6a.5.5 0 0 1 0-1h1.5V6a.5.5 0 0 1 .5-.5"/>
                <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2"/>
                <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z"/>
              </svg>
              <p>Formato Otras Fuentes</p>
            </a>
          </li>
          <?php endif; ?>

          <!-- Submenú de Registros - Control por roles -->
          <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico' || $usuario_registro_rol === 'Psicosocial'): ?>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-folder"></i>
              <p>
                Registros
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <!-- Registros (Jurídico) - Solo Admin y Jurídico -->
              <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
              <li class="nav-item">
                <a href="registro_juridico_act.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar2-check" viewBox="0 0 16 16">
                    <path d="M10.854 8.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708 0"/>
                    <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M2 2a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1z"/>
                    <path d="M2.5 4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H3a.5.5 0 0 1-.5-.5z"/>
                  </svg>
                  <p>Registros (Jurídico)</p>
                </a>
              </li>
              <?php endif; ?>

              <!-- Registros (Psicosocial) - Accesible para todos los roles -->
              <li class="nav-item">
                <a href="registro_psicosocial_act.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clipboard2-pulse" viewBox="0 0 16 16">
                    <path d="M9.5 0a.5.5 0 0 1 .5.5.5.5 0 0 0 .5.5.5.5 0 0 1 .5.5V2a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 2v-.5a.5.5 0 0 1 .5-.5.5.5 0 0 0 .5-.5.5.5 0 0 1 .5-.5z"/>
                    <path d="M3 2.5a.5.5 0 0 1 .5-.5H4a.5.5 0 0 0 0-1h-.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1H12a.5.5 0 0 0 0 1h.5a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z"/>
                    <path d="M9.979 5.356a.5.5 0 0 0-.968.04L7.92 10.49l-.94-3.135a.5.5 0 0 0-.926-.08L4.69 10H4.5a.5.5 0 0 0 0 1H5a.5.5 0 0 0 .447-.276l.936-1.873 1.138 3.793a.5.5 0 0 0 .968-.04L9.58 7.51l.94 3.135A.5.5 0 0 0 11 11h.5a.5.5 0 0 0 0-1h-.128z"/>
                  </svg>
                  <p>Registros (Psicosocial)</p>
                </a>
              </li>

              <!-- Registros (Otras Fuentes) - Solo Admin y Jurídico -->
              <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
              <li class="nav-item">
                <a href="registros_fuentes_act.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-ruled" viewBox="0 0 16 16">
                    <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V9H3V2a1 1 0 0 1 1-1h5.5zM3 12v-2h2v2zm0 1h2v2H4a1 1 0 0 1-1-1zm3 2v-2h7v1a1 1 0 0 1-1 1zm7-3H6v-2h7z"/>
                  </svg>
                  <p>Registros (Otras Fuentes)</p>
                </a>
              </li>
              <?php endif; ?>

              <!-- Formatos de Compromiso - Solo Admin y Jurídico -->
              <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
              <li class="nav-item">
                <a href="registros_compromiso.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-ruled" viewBox="0 0 16 16">
                    <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V9H3V2a1 1 0 0 1 1-1h5.5zM3 12v-2h2v2zm0 1h2v2H4a1 1 0 0 1-1-1zm3 2v-2h7v1a1 1 0 0 1-1 1zm7-3H6v-2h7z"/>
                  </svg>
                  <p>Formatos de Compromiso</p>
                </a>
              </li>
              <?php endif; ?>

              <!-- Formatos de Remisión - Solo Admin y Jurídico -->
              <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
              <li class="nav-item">
                <a href="registros_remision.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-ruled" viewBox="0 0 16 16">
                    <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V9H3V2a1 1 0 0 1 1-1h5.5zM3 12v-2h2v2zm0 1h2v2H4a1 1 0 0 1-1-1zm3 2v-2h7v1a1 1 0 0 1-1 1zm7-3H6v-2h7z"/>
                  </svg>
                  <p>Formatos de Remisión</p>
                </a>
              </li>
              <?php endif; ?>
            </ul>
          </li>
          <?php endif; ?>

          <!-- Gráficos - Accesible para todos los roles -->
          <li class="nav-item">
            <a href="grafico_avanzado.php" class="nav-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bar-chart-line" viewBox="0 0 16 16">
                <path d="M11 2a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h1V7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7h1zm1 12h2V2h-2zm-3 0V7H7v7zm-5 0v-3H2v3z"/>
              </svg>
              <p>Gráficos</p>
            </a>
          </li>

          <!-- Dashboard - Accesible para todos los roles -->
          <li class="nav-item">
            <a href="grafico_act.php" class="nav-link">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bar-chart-line" viewBox="0 0 16 16">
                <path d="M11 2a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h1V7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7h1zm1 12h2V2h-2zm-3 0V7H7v7zm-5 0v-3H2v3z"/>
              </svg>
              <p>Dashboard</p>
            </a>
          </li>

          <!-- Cerrar Sesión - Siempre visible -->
          <li class="nav-item">
            <a href="logout.php" class="nav-link text-danger">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Cerrar Sesión</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Contenido Principal -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <!-- Información del Usuario en el Header -->
            <div class="d-flex align-items-center">
              <div class="user-info-container d-flex align-items-center">
                <div class="user-avatar">
                  <?php echo strtoupper(substr($usuario_registro_nombre, 0, 1)); ?>
                </div>
                <div class="user-details">
                  <div class="user-name"><?php echo htmlspecialchars($usuario_registro_nombre); ?></div>
                  <div class="user-role">
                    <i class="fas fa-user-tag me-1"></i>
                    <?php echo htmlspecialchars($usuario_registro_rol); ?>
                  </div>
                  <?php if ($usuario_email): ?>
                  <div class="user-email">
                    <i class="fas fa-envelope me-1"></i>
                    <?php echo htmlspecialchars($usuario_email); ?>
                  </div>
                  <?php endif; ?>
                </div>
                <div class="ml-auto">
                  <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Salir
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Inicio</a></li>
              <li class="breadcrumb-item active">Sistema de Información Ruta de Atención</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Mensaje de Bienvenida -->
    <section class="content">
      <div class="container-fluid">
        <div class="welcome-message">
          <h4 class="welcome-title">
            <i class="fas fa-home me-2"></i>Bienvenido al Sistema de Información
          </h4>
          <p class="welcome-text">
            Hola <strong><?php echo htmlspecialchars($usuario_registro_nombre); ?></strong>, 
            has iniciado sesión como <strong><?php echo htmlspecialchars($usuario_registro_rol); ?></strong>. 
            Bienvenido al Sistema de Información de la Ruta Distrital de Atención, Prevención y Protección de DDHH.
          </p>
        </div>
        
        <!-- Acceso Rápido -->
        <h5 class="mb-3"><i class="fas fa-bolt me-2"></i>Acceso Rápido</h5>
        <div class="quick-access-cards">
          <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
          <a href="formato_juridico.php" class="quick-card">
            <div class="quick-card-icon">
              <i class="fas fa-balance-scale"></i>
            </div>
            <div class="quick-card-title">Formato Jurídico</div>
            <div class="quick-card-desc">Registro de casos jurídicos</div>
          </a>
          <?php endif; ?>
          
          <a href="formulario_psicosocial.php" class="quick-card">
            <div class="quick-card-icon">
              <i class="fas fa-brain"></i>
            </div>
            <div class="quick-card-title">Formato Psicosocial</div>
            <div class="quick-card-desc">Atención y evaluación psicosocial</div>
          </a>
          
          <?php if ($usuario_registro_rol === 'Administrador' || $usuario_registro_rol === 'Jurídico'): ?>
          <a href="buscar_y_registrar_seguimiento.php" class="quick-card">
            <div class="quick-card-icon">
              <i class="fas fa-tasks"></i>
            </div>
            <div class="quick-card-title">Registrar Seguimiento</div>
            <div class="quick-card-desc">Seguimiento de casos activos</div>
          </a>
          
          <a href="consulta_y_seguimiento.php" class="quick-card">
            <div class="quick-card-icon">
              <i class="fas fa-search"></i>
            </div>
            <div class="quick-card-title">Consultar Seguimientos</div>
            <div class="quick-card-desc">Consulta de historial de casos</div>
          </a>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Banner Interactivo -->
    <?php
    // Configuración del banner
    $banner_title = "Ruta Distrital de Atención, Prevención y Proteccion de DDHH";
    $images = [
        [
            'src' => 'images/uno.jpg',
            'alt' => 'Descripción imagen 1',
            'title' => 'Imagen 1',
            'link' => 'buscar_y_registrar_seguimiento.php'  
        ],
        [
            'src' => 'images/dos.jpg',
            'alt' => 'Descripción imagen 2',
            'title' => 'Imagen 2',
            'link' => 'formato_juridico.php'
        ],
        [
            'src' => 'images/tres.jpg',
            'alt' => 'Descripción imagen 3',
            'title' => 'Imagen 3',
            'link' => '#'
        ],
        [
            'src' => 'images/cuatro.jpg',
            'alt' => 'Descripción imagen 4',
            'title' => 'Imagen 4',
            'link' => '../vista/chat/index.php'
        ],
        [
            'src' => 'images/cinco.jpg',
            'alt' => 'Descripción imagen 5',
            'title' => 'Imagen 5',
            'link' => 'grafico_act.php'
        ],
        [
            'src' => 'images/seis.jpg',
            'alt' => 'Descripción imagen 6',
            'title' => 'Imagen 6',
            'link' => 'video.php'
        ],
        [
            'src' => 'images/siete.jpg',
            'alt' => 'Descripción imagen 7',
            'title' => 'Imagen 7',
            'link' => '#'
        ],
        [
            'src' => 'images/ocho.jpg',
            'alt' => 'Descripción imagen 8',
            'title' => 'Imagen 8',
            'link' => '#'
        ],
        [
            'src' => 'images/nueve.jpg',
            'alt' => 'Descripción imagen 9',
            'title' => 'Imagen 9',
            'link' => 'contacto.php'
        ],
        [
            'src' => 'images/diez.jpg',
            'alt' => 'Descripción imagen 10',
            'title' => 'Imagen 10',
            'link' => '#'
        ]
    ];

    $has_images = !empty($images);
    ?>

    <div class="banner-container">
        <h1 class="banner-title"><?php echo htmlspecialchars($banner_title); ?></h1>
        
        <div class="banner-slider">
            <?php if ($has_images): ?>
                <div class="slider-track" id="sliderTrack">
                    <?php foreach ($images as $index => $image): ?>
                        <div class="slide">
                            <a href="<?php echo htmlspecialchars($image['link']); ?>" class="slide-link" target="_blank">
                                <img src="<?php echo htmlspecialchars($image['src']); ?>" 
                                     alt="<?php echo htmlspecialchars($image['alt']); ?>">
                                <div class="slide-overlay">
                                    <h3 class="slide-title"><?php echo htmlspecialchars($image['title']); ?></h3>
                                    <p class="slide-description"><?php echo htmlspecialchars($image['alt']); ?></p>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="slider-nav">
                    <button class="nav-btn" id="prevBtn">‹</button>
                    <button class="nav-btn" id="nextBtn">›</button>
                </div>
                
                <div class="slider-dots" id="sliderDots">
                    <?php foreach ($images as $index => $image): ?>
                        <div class="dot <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>"></div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-images">
                    <p>No hay imágenes disponibles para mostrar</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="main-footer">
    <div class="container">
      <div class="row">
        <div class="col-12 text-center">
          <p>Sistema de Información - Ruta Distrital de Atención</p>
          <p class="small text-muted">Usuario conectado: <?php echo htmlspecialchars($usuario_registro_nombre); ?> | Rol: <?php echo htmlspecialchars($usuario_registro_rol); ?></p>
        </div>
      </div>
    </div>
  </footer>
</div>

<!-- Scripts -->
<script src="../plantilla/plugins/jquery/jquery.min.js"></script>
<script src="../plantilla/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../plantilla/dist/js/adminlte.js"></script>
<script src="../plantilla/plugins/chart.js/Chart.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Slider del Banner
class BannerSlider {
    constructor() {
        this.track = document.getElementById('sliderTrack');
        this.slides = document.querySelectorAll('.slide');
        this.dots = document.querySelectorAll('.dot');
        this.prevBtn = document.getElementById('prevBtn');
        this.nextBtn = document.getElementById('nextBtn');
        
        this.currentIndex = 0;
        this.slideCount = this.slides.length;
        this.autoSlideInterval = null;
        this.autoSlideDelay = 4000;
        
        this.init();
    }
    
    init() {
        this.prevBtn.addEventListener('click', () => this.prevSlide());
        this.nextBtn.addEventListener('click', () => this.nextSlide());
        
        this.dots.forEach(dot => {
            dot.addEventListener('click', (e) => {
                const index = parseInt(e.target.getAttribute('data-index'));
                this.goToSlide(index);
            });
        });
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') this.prevSlide();
            if (e.key === 'ArrowRight') this.nextSlide();
        });
        
        this.startAutoSlide();
        
        this.track.addEventListener('mouseenter', () => this.stopAutoSlide());
        this.track.addEventListener('mouseleave', () => this.startAutoSlide());
        
        this.setupTouchEvents();
        this.preventLinkActivation();
    }
    
    preventLinkActivation() {
        this.prevBtn.addEventListener('click', (e) => e.stopPropagation());
        this.nextBtn.addEventListener('click', (e) => e.stopPropagation());
        this.dots.forEach(dot => {
            dot.addEventListener('click', (e) => e.stopPropagation());
        });
    }
    
    updateSlider() {
        this.track.style.transform = `translateX(-${this.currentIndex * 100}%)`;
        
        this.dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === this.currentIndex);
        });
    }
    
    nextSlide() {
        this.currentIndex = (this.currentIndex + 1) % this.slideCount;
        this.updateSlider();
        this.resetAutoSlide();
    }
    
    prevSlide() {
        this.currentIndex = (this.currentIndex - 1 + this.slideCount) % this.slideCount;
        this.updateSlider();
        this.resetAutoSlide();
    }
    
    goToSlide(index) {
        this.currentIndex = index;
        this.updateSlider();
        this.resetAutoSlide();
    }
    
    startAutoSlide() {
        this.autoSlideInterval = setInterval(() => {
            this.nextSlide();
        }, this.autoSlideDelay);
    }
    
    stopAutoSlide() {
        if (this.autoSlideInterval) {
            clearInterval(this.autoSlideInterval);
            this.autoSlideInterval = null;
        }
    }
    
    resetAutoSlide() {
        this.stopAutoSlide();
        this.startAutoSlide();
    }
    
    setupTouchEvents() {
        let startX = 0;
        let endX = 0;
        
        this.track.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            this.stopAutoSlide();
        });
        
        this.track.addEventListener('touchmove', (e) => {
            endX = e.touches[0].clientX;
        });
        
        this.track.addEventListener('touchend', () => {
            const diff = startX - endX;
            const threshold = 50;
            
            if (Math.abs(diff) > threshold) {
                if (diff > 0) {
                    this.nextSlide();
                } else {
                    this.prevSlide();
                }
            }
            this.startAutoSlide();
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new BannerSlider();
    
    // Mostrar hora actual en tiempo real
    function updateTime() {
        const now = new Date();
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };
        const timeString = now.toLocaleDateString('es-ES', options);
        
        const timeElement = document.getElementById('currentTime');
        if (timeElement) {
            timeElement.textContent = timeString;
        }
    }
    
    // Crear elemento para mostrar la hora
    const timeContainer = document.createElement('div');
    timeContainer.className = 'text-center text-muted small mt-3';
    timeContainer.innerHTML = '<i class="fas fa-clock me-1"></i> <span id="currentTime"></span>';
    document.querySelector('.welcome-message').appendChild(timeContainer);
    
    updateTime();
    setInterval(updateTime, 1000);
});
</script>

</body>
</html>