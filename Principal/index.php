<?php
session_start();
//include 'includes/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alcaldía de Cali - Subsecretaría de Derechos Humanos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
    <style>
        /* Estilos adicionales para garantizar la funcionalidad */
        .icon-circle {
            width: 80px;
            height: 80px;
            line-height: 80px;
            text-align: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #0055a4, #0093d7);
            color: white;
            margin: 0 auto 1rem;
            transition: all 0.4s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .icon-circle i {
            font-size: 2.5rem;
            line-height: 80px;
            color: white;
        }
        
        .card:hover .icon-circle {
            transform: scale(1.1) rotate(360deg);
            background: linear-gradient(135deg, #002d5a, #0055a4);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(0,85,164,0.1) 0%, transparent 70%);
            transform: rotate(45deg);
            transition: all 0.6s;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 25px rgba(0,85,164,0.2);
        }
        
        .stat-card:hover::before {
            transform: rotate(90deg) scale(1.2);
        }
        
        .stat-card i {
            font-size: 3rem;
            background: linear-gradient(135deg, #0055a4, #0093d7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }
        
        .stat-card h3 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #0055a4;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: #58595b;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0;
        }
        
        .banner-content .btn-light {
            background: white;
            color: #0055a4;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s;
        }
        
        .banner-content .btn-light:hover {
            background: #0093d7;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        /* Estilos para el reproductor de audio inclusivo */
        .audio-player-container {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 60px;
            padding: 12px 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            border: 1px solid rgba(0,85,164,0.2);
        }
        
        .audio-controls {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .audio-play-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0055a4, #0093d7);
            border: none;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0,85,164,0.3);
        }
        
        .audio-play-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 15px rgba(0,85,164,0.4);
        }
        
        .audio-play-btn.playing {
            background: linear-gradient(135deg, #28a745, #20c997);
        }
        
        .audio-info {
            flex: 1;
        }
        
        .audio-title {
            font-weight: 600;
            color: #0055a4;
            margin-bottom: 5px;
            font-size: 1rem;
        }
        
        .audio-progress {
            height: 8px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            position: relative;
        }
        
        .audio-progress-bar {
            height: 100%;
            background: linear-gradient(135deg, #0055a4, #0093d7);
            width: 0%;
            transition: width 0.1s linear;
        }
        
        .audio-time {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .audio-speed-select {
            border: 1px solid #0055a4;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 0.9rem;
            color: #0055a4;
            background: white;
            cursor: pointer;
            outline: none;
        }
        
        .audio-speed-select:hover {
            background: #f0f7ff;
        }
        
        .audio-volume {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .audio-volume i {
            color: #0055a4;
            font-size: 1.2rem;
            cursor: pointer;
        }
        
        .audio-volume-slider {
            width: 80px;
            height: 5px;
            -webkit-appearance: none;
            background: #e0e0e0;
            border-radius: 5px;
            outline: none;
        }
        
        .audio-volume-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: #0055a4;
            cursor: pointer;
        }
        
        /* Estilos para descripción de audio en tarjetas */
        .audio-desc-hint {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(0,85,164,0.1);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.85rem;
            color: #0055a4;
            margin-top: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .audio-desc-hint:hover {
            background: rgba(0,85,164,0.2);
            transform: translateX(5px);
        }
        
        .audio-desc-hint i {
            font-size: 1rem;
        }
        
        /* Mensaje de bienvenida auditivo oculto */
        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            margin: -1px;
            padding: 0;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Reproductor de Audio Inclusivo - Lenguaje Auditivo -->
<div class="container mt-4">
    <div class="audio-player-container">
        <div class="audio-controls">
            <button class="audio-play-btn" id="mainPlayBtn" onclick="toggleMainAudio()">
                <i class="bi bi-play-fill" id="mainPlayIcon"></i>
            </button>
            
            <div class="audio-info">
                <div class="audio-title">
                    <i class="bi bi-ear me-2"></i>Bienvenida auditiva - Subsecretaría de Derechos Humanos
                </div>
                <div class="audio-progress" id="mainProgress" onclick="seekMainAudio(event)">
                    <div class="audio-progress-bar" id="mainProgressBar"></div>
                </div>
                <div class="audio-time">
                    <span id="mainCurrentTime">0:00</span>
                    <span id="mainDuration">2:30</span>
                </div>
            </div>
            
            <div class="audio-volume">
                <i class="bi bi-volume-up" id="volumeIcon" onclick="toggleMute()"></i>
                <input type="range" class="audio-volume-slider" id="volumeSlider" min="0" max="1" step="0.1" value="1" onchange="changeVolume(this.value)">
            </div>
            
            <select class="audio-speed-select" id="speedSelect" onchange="changeSpeed(this.value)">
                <option value="0.5">0.5x</option>
                <option value="0.75">0.75x</option>
                <option value="1" selected>1x</option>
                <option value="1.25">1.25x</option>
                <option value="1.5">1.5x</option>
                <option value="2">2x</option>
            </select>
        </div>
    </div>
</div>

<!-- Audio oculto para reproducción -->
<audio id="mainAudio" preload="auto" style="display: none;">
    <source src="assets/audio/bienvenida-derechos-humanos.mp3" type="audio/mpeg">
    <!-- Si no hay archivo MP3, usamos síntesis de voz -->
    Tu navegador no soporta el elemento de audio.
</audio>

<!-- Mensaje de texto para síntesis de voz (fallback) -->
<div class="visually-hidden" id="speechText">
    Bienvenidos y bienvenidas a la Subsecretaría de Derechos Humanos de la Alcaldía de Santiago de Cali.
Este es un espacio inclusivo orientado a la promoción, prevención y protección frente a vulneraciones de derechos humanos que puedan afectar a líderes y lideresas, defensores y defensoras de derechos humanos, así como a organizaciones y movimientos colectivos en el territorio.
Navega por nuestras secciones para conocer más sobre rutas de atención, agendas, estadísticas y canales de contacto.
Si requieres acompañamiento accesible, puedes activar los audios descriptivos disponibles en cada sección haciendo clic en el ícono de audio.
</div>

<!-- Banner Interactivo Mejorado -->
<section class="banner-derechos">
    <!-- Indicador de audio descriptivo -->
    <div class="position-absolute top-0 end-0 m-3" style="z-index: 10;">
        <span class="audio-desc-hint" onclick="describeBanner()">
            <i class="bi bi-ear"></i> Escuchar descripción del banner
        </span>
    </div>
    
    <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="banner-content p-5" style="background: linear-gradient(135deg, #0055a4, #0093d7);">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2><i class="bi bi-heart-fill me-2"></i>Mecanismos de Autoprotección</h2>
                                <p class="lead">Promovemos una cultura de paz y respeto por la vida en todo el territorio caleño, mediante el fortalecimiento de mecanismos de autoprotección constitucional y el reconocimiento de los diversos enfoques culturales, con el propósito de contribuir a la reducción de las situaciones de vulneración de derechos en la ciudad.</p>
                                <button class="btn btn-light" onclick="mostrarInfo('Rutas')">
                                    <i class="bi bi-info-circle"></i> Conoce más
                                </button>
                                <button class="btn btn-outline-light ms-2" onclick="speakText('Mecanismos de Autoprotección. Promovemos una cultura de paz y respeto por la vida en todo el territorio caleño, mediante el fortalecimiento de mecanismos de autoprotección constitucional y el reconocimiento de los diversos enfoques culturales, con el propósito de contribuir a la reducción de las situaciones de vulneración de derechos en la ciudad..')">
                                    <i class="bi bi-ear"></i> Audio
                                </button>
                            </div>
                            <div class="col-md-4 text-center">
                                <i class="bi bi-shield-check display-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="banner-content p-5" style="background: linear-gradient(135deg, #0093d7, #17a2b8);">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2><i class="bi bi-people-fill me-2"></i>Ruta de Atención</h2>
                                <p class="lead">La Secretaría de Paz y Cultura Ciudadana, creada mediante el Decreto Extraordinario 
                                                No. 411.0.20.0516 de 2016, tiene como propósito diseñar e implementar políticas, programas y proyectos orientados a 
                                                la prevención de la violencia, la resolución pacífica de conflictos, la promoción y protección de los derechos humanos, 
                                                y el fortalecimiento de una cultura de paz y reconciliación. A través de la Subsecretaría de Derechos Humanos y Construcción de Paz, 
                                                lidera estrategias de promoción, divulgación y prevención de vulneraciones a los derechos humanos. En este sentido, se ha diseñado 
                                                una de ruta de prevención de violencias individuales y colectivas contra liderazgos sociales, así como el fortalecimiento de la 
                                                protección a lideresas frente a la feminización de las vulneraciones de derechos humanos y del derecho internacional humanitario
.</p>
                                <button class="btn btn-light" onclick="mostrarInfo('inclusion')">
                                    <i class="bi bi-info-circle"></i> Conoce más
                                </button>
                                <button class="btn btn-outline-light ms-2" onclick="speakText('Ruta de Atención. La Secretaría de Paz y Cultura Ciudadana, creada mediante el Decreto Extraordinario No. 411.0.20.0516 de 2016, tiene como propósito diseñar e implementar políticas, programas y proyectos orientados a la prevención de la violencia, la resolución pacífica de conflictos, la promoción y protección de los derechos humanos, y el fortalecimiento de una cultura de paz y reconciliación. A través de la Subsecretaría de Derechos Humanos y Construcción de Paz, lidera estrategias de promoción, divulgación y prevención de vulneraciones a los derechos humanos. En este sentido, se ha diseñado una de ruta de prevención de violencias individuales y colectivas contra liderazgos sociales, así como el fortalecimiento de la protección a lideresas frente a la feminización de las vulneraciones de derechos humanos y del derecho internacional humanitario.')">
                                    <i class="bi bi-ear"></i> Audio
                                </button>
                            </div>
                            <div class="col-md-4 text-center">
                                <i class="bi bi-globe-americas display-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="banner-content p-5" style="background: linear-gradient(135deg, #002d5a, #0055a4);">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2><i class="bi bi-shield-shaded me-2"></i>Protección a Líderes Sociales</h2>
                                <p class="lead">Los líderes y lideresas sociales en Santiago de Cali y el suroccidente del país han enfrentado graves 
                                    vulneraciones de derechos asociadas a su labor. Sin embargo, han resignificado estos escenarios de riesgo, impulsando 
                                    acciones colectivas orientadas a la transformación territorial, la construcción de paz y el reconocimiento de la diversidad 
                                    cultural, ambiental y social que caracteriza a la región.</p>
                                <button class="btn btn-light" onclick="mostrarInfo('proteccion')">
                                    <i class="bi bi-info-circle"></i> Conoce más
                                </button>
                                <button class="btn btn-outline-light ms-2" onclick="speakText('Protección a Líderes Sociales. Los líderes y lideresas sociales en Santiago de Cali y el suroccidente del país han enfrentado graves vulneraciones de derechos asociadas a su labor. Sin embargo, han resignificado estos escenarios de riesgo, impulsando acciones colectivas orientadas a la transformación territorial, la construcción de paz y el reconocimiento de la diversidad cultural, ambiental y social que caracteriza a la región.')">
                                    <i class="bi bi-ear"></i> Audio
                                </button>
                            </div>
                            <div class="col-md-4 text-center">
                                <i class="bi bi-shield-lock display-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>
</section>

<!-- Sección de Tarjetas de Servicios Mejoradas -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-primary">Nuestros Servicios</h2>
            <p class="lead text-secondary">Ruta de Atención a Violencias Individuales y Colectivas en contra de los Líderes, Lideresas, Defensores y Defensoras de Derechos Humanos, Organizaciones y Movimientos Sociales de Santiago de Cali</p>
            <!-- Botón para escuchar la descripción principal -->
            <button class="btn btn-outline-primary mt-2" onclick="speakText('Ruta de Atención a Violencias Individuales y Colectivas en contra de los Líderes, Lideresas, Defensores y Defensoras de Derechos Humanos, Organizaciones y Movimientos Sociales de Santiago de Cali. Explora nuestras tarjetas de servicios para más información.')">
                <i class="bi bi-ear me-2"></i>Escuchar descripción
            </button>
        </div>
        
        <div class="row">
            <!-- Tarjeta 1: Agenda con icono circular -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-primary">
                    <div class="card-body text-center p-4">
                        <div class="icon-circle">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <h4 class="card-title fw-bold mt-3">Consulta tu Agenda</h4>
                        <p class="card-text text-secondary mb-4">Revisa las citas y eventos programados con la Secretaría de Derechos Humanos.</p>
                        <div class="d-grid gap-2">
                            <a href="agenda.php" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-arrow-right-circle me-2"></i>Ver agenda
                            </a>
                        </div>
                        <!-- Audio descriptivo de la tarjeta -->
                        <div class="audio-desc-hint" onclick="speakText('Tarjeta de Consulta de Agenda. Revisa las citas y eventos programados con la Secretaría de Derechos Humanos. Hay 15 citas disponibles hoy. Haz clic en Ver agenda para más información.')">
                            <i class="bi bi-ear"></i> Escuchar descripción
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <small class="text-muted">
                            <i class="bi bi-clock-history me-1"></i> 15 citas disponibles hoy
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Tarjeta 2: Estadísticas con gradiente -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-info" style="background: linear-gradient(135deg, #0055a4, #0093d7);">
                    <div class="card-body text-center p-4">
                        <div class="icon-circle bg-white">
                            <i class="bi bi-graph-up-arrow" style="color: #0055a4;"></i>
                        </div>
                        <h4 class="card-title fw-bold mt-3 text-white">Estadísticas DH</h4>
                        <p class="card-text text-white-50 mb-4">Accede a datos actualizados sobre derechos humanos en Cali.</p>
                        <div class="d-grid gap-2">
                            <a href="/../Sistema_Ruta/vista/mapa_de_calor.php" class="btn btn-outline-light btn-lg">
                                <i class="bi bi-bar-chart me-2"></i>Ver estadísticas
                            </a>
                        </div>
                        <!-- Audio descriptivo de la tarjeta -->
                        <div class="audio-desc-hint text-white mt-3" onclick="speakText('Tarjeta de Estadísticas de Derechos Humanos. Accede a datos actualizados sobre derechos humanos en Cali. Información actualizada a 2026. Haz clic en Ver estadísticas para más detalles.')">
                            <i class="bi bi-ear"></i> Escuchar descripción
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <small class="text-white-50">
                            <i class="bi bi-pie-chart me-1"></i> Datos actualizados 2026
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Tarjeta 3: Chat con animación flotante -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-secondary">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-chat-dots-fill text-secondary float-animation" style="font-size: 4rem;"></i>
                        <h4 class="card-title fw-bold mt-3">Chat de Atención</h4>
                        <p class="card-text text-secondary mb-4">Comunícate con nuestros asesores para recibir orientación inmediata.</p>
                        <div class="d-grid gap-2">
                            <a href="chatbot.php" class="btn btn-outline-secondary btn-lg">
                                <i class="bi bi-chat me-2"></i>Iniciar chat
                            </a>
                        </div>
                        <!-- Audio descriptivo de la tarjeta -->
                        <div class="audio-desc-hint" onclick="speakText('Tarjeta de Chat de Atención. Comunícate con nuestros asesores para recibir orientación inmediata. Tiempo de respuesta promedio: 2 minutos. Haz clic en Iniciar chat para comenzar.')">
                            <i class="bi bi-ear"></i> Escuchar descripción
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <small class="text-muted">
                            <i class="bi bi-headset me-1"></i> Tiempo de respuesta: 2 min
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Tarjeta 4: Contacto con icono de ubicación -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-success">
                    <div class="card-body text-center p-4">
                        <div class="icon-circle" style="background: linear-gradient(135deg, #28a745, #20c997);">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h4 class="card-title fw-bold mt-3">Oficina Virtual</h4>
                        <p class="card-text text-secondary mb-4">Encuentra nuestras sedes y canales de atención presencial.</p>
                        <div class="d-grid gap-2">
                            <a href="contacto.php" class="btn btn-outline-success btn-lg">
                                <i class="bi bi-building me-2"></i>Ver ubicaciones
                            </a>
                        </div>
                        <!-- Audio descriptivo de la tarjeta -->
                        <div class="audio-desc-hint" onclick="speakText('Tarjeta de Oficina Virtual. Encuentra nuestras sedes y canales de atención presencial. Horario de atención: lunes a viernes de 8 de la mañana a 5 de la tarde. Haz clic en Ver ubicaciones para más información.')">
                            <i class="bi bi-ear"></i> Escuchar descripción
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i> Lun-Vie: 8am - 5pm
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Tarjeta 5: Registro de usuarios -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-warning">
                    <div class="card-body text-center p-4">
                        <div class="icon-circle" style="background: linear-gradient(135deg, #fd7e14, #ffc107);">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <h4 class="card-title fw-bold mt-3">Regístrate</h4>
                        <p class="card-text text-secondary mb-4">Crea tu cuenta para agendar citas y recibir atención personalizada.</p>
                        <div class="d-grid gap-2">
                            <?php if(isset($_SESSION['usuario'])): ?>
                                <a href="perfil.php" class="btn btn-outline-warning btn-lg">
                                    <i class="bi bi-person-circle me-2"></i>Mi perfil
                                </a>
                            <?php else: ?>
                                <a href="registro.php" class="btn btn-outline-warning btn-lg">
                                    <i class="bi bi-person-plus me-2"></i>Registrarse
                                </a>
                            <?php endif; ?>
                        </div>
                        <!-- Audio descriptivo de la tarjeta -->
                        <div class="audio-desc-hint" onclick="speakText('Tarjeta de Registro. Crea tu cuenta para agendar citas y recibir atención personalizada. Tus datos estarán seguros con nosotros. Haz clic en Registrarse para crear una cuenta nueva o en Mi perfil si ya tienes sesión iniciada.')">
                            <i class="bi bi-ear"></i> Escuchar descripción
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <small class="text-muted">
                            <i class="bi bi-shield-check me-1"></i> Datos seguros
                        </small>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 6: Información de contacto -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-warning">
                    <div class="card-body text-center p-4">
                        <div class="icon-circle" style="background: linear-gradient(135deg, #1673edd7, #1673edd7);">
                            <i class="bi bi-telephone-fill text-white float-animation" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="card-title fw-bold mt-3">Línea de Atención</h4>
                        <p class="card-text text-secondary mb-4">Recibe atención telefónica 24/7 +57 300 123 4567</p>
                        <div class="d-grid gap-2">
                            <a href="tel:018000123456" class="btn btn-light btn-lg">
                                <i class="bi bi-telephone me-2"></i>Llamar ahora
                            </a>
                        </div>
                        <!-- Audio descriptivo de la tarjeta -->
                        <div class="audio-desc-hint" onclick="speakText('Tarjeta de Línea de Atención. Recibe atención telefónica las 24 horas, los 7 días de la semana, en el número +57 300 123 4567. También disponible por WhatsApp en el mismo número. Haz clic en Llamar ahora para comunicarte.')">
                            <i class="bi bi-ear"></i> Escuchar descripción
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <small class="text-muted">
                            <i class="bi bi-whatsapp me-1"></i> WhatsApp: +57 300 123 4567
                        </small>
                    </div>
                </div>
            </div>  
        </div>
    </div>
</section>

<!-- Sección de Estadísticas Rápidas -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-primary">Impacto en la Comunidad</h2>
            <p class="lead text-secondary">Nuestro trabajo en números</p>
            <button class="btn btn-outline-primary mt-2" onclick="speakText('Sección de Impacto en la Comunidad. Nuestro trabajo en números. Hemos realizado más de 1250 atenciones, 450 asesorías jurídicas, 380 acompañamientos y 25 talleres.')">
                <i class="bi bi-ear me-2"></i>Escuchar estadísticas
            </button>
        </div>
        
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card" onmouseenter="speakText('Más de 1250 atenciones realizadas')">
                    <i class="bi bi-people-fill"></i>
                    <h3>1,250+</h3>
                    <p>Atenciones realizadas</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card" onmouseenter="speakText('450 asesorías jurídicas')">
                    <i class="bi bi-file-text-fill"></i>
                    <h3>450</h3>
                    <p>Asesorías jurídicas</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card" onmouseenter="speakText('380 acompañamientos')">
                    <i class="bi bi-heart-fill"></i>
                    <h3>380</h3>
                    <p>Acompañamientos</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card" onmouseenter="speakText('25 talleres realizados')">
                    <i class="bi bi-mortarboard-fill"></i>
                    <h3>25</h3>
                    <p>Talleres realizados</p>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Sección de Noticias y Eventos - Diseño Sobrio y Profesional -->
<section class="py-5 bg-light">
    <div class="container">
        <!-- Encabezado de sección sobrio -->
        <div class="text-center mb-5">
            <span class="text-primary text-uppercase small fw-semibold tracking-wide mb-2 d-block">
                <i class="bi bi-calendar3 me-1" style="font-size: 0.9rem;"></i>
                AGENDA RUTA DE ATENCIÓN 
            </span>
            <h2 class="fw-bold text-dark mb-0">Noticias y Eventos</h2>
            <div class="d-flex justify-content-center mt-3">
                <div style="width: 60px; height: 2px; background: linear-gradient(90deg, #0055a4, #0093d7);"></div>
            </div>
        </div>
        
        <!-- Tarjetas de noticias - Diseño sobrio -->
        <div class="row g-4">
            <!-- Tarjeta 1 - Evento -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <!-- Imagen minimalista -->
                    <div class="position-relative">
                        <img src="https://dummyimage.com/400x200/0055a4/ffffff&text=Evento+DH" 
                             class="card-img-top" 
                             alt="Evento DDHH"
                             style="height: 160px; object-fit: cover; border-radius: 12px 12px 0 0;">
                        
                    </div>
                    
                    <div class="card-body p-4">
                        <h5 class="card-title fw-semibold mb-3">Foro: Derechos Humanos en Cali</h5>
                        <p class="card-text text-secondary small mb-4">Participa en el foro sobre la situación actual de derechos humanos en nuestra ciudad.</p>
                        
                        <!-- Información en línea sutil -->
                        
                        
                        <!-- Acciones discretas -->
                        <div class="d-flex align-items-center justify-content-between">
                            <a href="#" class="text-decoration-none small fw-medium" style="color: #0055a4;">
                                Leer más 
                                <i class="bi bi-arrow-right ms-1" style="font-size: 0.8rem;"></i>
                            </a>
                            <button class="btn btn-link text-muted p-0 small" 
                                    onclick="speakText('Evento: Foro sobre Derechos Humanos en Cali, el 15 de febrero de 2026 a las 10 de la mañana. Participa en el foro sobre la situación actual de derechos humanos en nuestra ciudad.')">
                                <i class="bi bi-ear me-1" style="font-size: 0.9rem;"></i>
                                Audio
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tarjeta 2 - Taller -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="position-relative">
                        <img src="https://dummyimage.com/400x200/0093d7/ffffff&text=Taller" 
                             class="card-img-top" 
                             alt="Taller"
                             style="height: 160px; object-fit: cover; border-radius: 12px 12px 0 0;">
                        
                        
                        
                        
                    </div>
                    
                    <div class="card-body p-4">
                        <h5 class="card-title fw-semibold mb-3">Taller de No Discriminación</h5>
                        <p class="card-text text-secondary small mb-4">Aprende herramientas para prevenir y combatir la discriminación en tu comunidad.</p>
                        
                        
                        <div class="d-flex align-items-center justify-content-between">
                            <a href="#" class="text-decoration-none small fw-medium" style="color: #0093d7;">
                                Leer más 
                                <i class="bi bi-arrow-right ms-1" style="font-size: 0.8rem;"></i>
                            </a>
                            <button class="btn btn-link text-muted p-0 small" 
                                    onclick="speakText('Taller de No Discriminación, el 20 de febrero de 2026 a las 2 de la tarde. Aprende herramientas para prevenir y combatir la discriminación en tu comunidad.')">
                                <i class="bi bi-ear me-1" style="font-size: 0.9rem;"></i>
                                Audio
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tarjeta 3 - Capacitación -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="position-relative">
                        <img src="https://dummyimage.com/400x200/002d5a/ffffff&text=Capacitación" 
                             class="card-img-top" 
                             alt="Capacitación"
                             style="height: 160px; object-fit: cover; border-radius: 12px 12px 0 0;">
                        
                        
                    </div>
                    
                    <div class="card-body p-4">
                        <h5 class="card-title fw-semibold mb-3">Protección a Líderes Sociales</h5>
                        <p class="card-text text-secondary small mb-4">Capacitación sobre rutas de protección para defensores de derechos humanos.</p>
                        
                        <div class="d-flex align-items-center gap-3 mb-4">
                            
                        </div>
                        
                        <div class="d-flex align-items-center justify-content-between">
                            <a href="#" class="text-decoration-none small fw-medium" style="color: #6c757d;">
                                Leer más 
                                <i class="bi bi-arrow-right ms-1" style="font-size: 0.8rem;"></i>
                            </a>
                            <button class="btn btn-link text-muted p-0 small" 
                                    onclick="speakText('Capacitación sobre Protección a Líderes Sociales, el 25 de febrero de 2026 a las 4 de la tarde. Capacitación sobre rutas de protección para defensores de derechos humanos.')">
                                <i class="bi bi-ear me-1" style="font-size: 0.9rem;"></i>
                                Audio
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Botón Ver todos sobrio -->
        <div class="text-center mt-5">
            <a href="#" class="btn btn-outline-primary px-4 py-2 rounded-3 border-2 fw-medium small">
                <i class="bi bi-grid me-2" style="font-size: 0.9rem;"></i>
                Ver todos los eventos
            </a>
        </div>
    </div>
</section>

<!-- Estilos adicionales minimalistas -->
<style>
    /* Estilos sobrios para las tarjetas */
    .card-hover {
        transition: all 0.3s ease;
        border-radius: 16px !important;
        overflow: hidden;
    }
    
    .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
    }
    
    .card-hover:hover img {
        transform: scale(1.02);
        transition: transform 0.3s ease;
    }
    
    /* Tipografía sobria */
    .tracking-wide {
        letter-spacing: 1px;
    }
    
    /* Badges minimalistas */
    .badge {
        font-weight: 500;
        font-size: 0.75rem;
        border-radius: 8px !important;
    }
    
    /* Línea divisoria sutil */
    .section-divider {
        width: 60px;
        height: 2px;
        background: linear-gradient(90deg, #0055a4, #0093d7);
        margin: 1rem auto;
    }
    
    /* Enlaces discretos */
    .card a {
        transition: color 0.2s ease;
    }
    
    .card a:hover {
        opacity: 0.8;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .card-hover {
            margin-bottom: 1rem;
        }
        
        h2 {
            font-size: 1.8rem;
        }
    }
</style>





<!-- Botón de chat flotante -->
<div class="chat-float" onclick="window.location.href='chatbot.php'">
    <div class="robot-assistant">
        <div class="assistant-head">
            <div class="assistant-face">
                <div class="assistant-eyes">
                    <div class="assistant-eye"></div>
                    <div class="assistant-eye"></div>
                </div>
                <div class="assistant-smile"></div>
            </div>
            <div class="assistant-ear left"></div>
            <div class="assistant-ear right"></div>
        </div>
    </div>
</div>

<style>
.chat-float {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #3e8cf1ff, #3e8cf1ff);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 10px 25px rgba(110, 142, 251, 0.5);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    z-index: 1000;
}

.robot-assistant {
    width: 45px;
    height: 45px;
}

.assistant-head {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(5px);
    border: 3px solid white;
    border-radius: 50% 50% 40% 40%;
    position: relative;
}

.assistant-face {
    position: absolute;
    top: 10px;
    left: 5px;
    right: 5px;
}

.assistant-eyes {
    display: flex;
    justify-content: space-around;
    padding: 0 5px;
}

.assistant-eye {
    width: 8px;
    height: 8px;
    background: white;
    border-radius: 50%;
    animation: friendlyBlink 3s infinite;
}

@keyframes friendlyBlink {
    0%, 90%, 100% { transform: scaleY(1); }
    95% { transform: scaleY(0.1); }
}

.assistant-smile {
    width: 16px;
    height: 8px;
    border-bottom: 3px solid white;
    border-radius: 0 0 10px 10px;
    margin: 5px auto 0;
}

.assistant-ear {
    position: absolute;
    top: 12px;
    width: 8px;
    height: 12px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(5px);
    border: 3px solid white;
}

.assistant-ear.left {
    left: -8px;
    border-radius: 5px 0 0 5px;
}

.assistant-ear.right {
    right: -8px;
    border-radius: 0 5px 5px 0;
}

.chat-float:hover {
    transform: scale(1.15) translateY(-5px);
    box-shadow: 0 20px 35px rgba(110, 142, 251, 0.7);
}

.chat-float:hover .assistant-eye {
    animation: none;
    transform: scale(1.3);
    background: #ffd700;
}

.chat-float:hover .assistant-smile {
    border-bottom-color: #ffd700;
    width: 20px;
}
</style>

<?php include 'includes/footer.php'; ?>

<!-- Modal para información del banner -->
<div class="modal fade" id="infoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Información de Derechos Humanos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBodyContent">
                <!-- El contenido se llenará dinámicamente -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <a href="contacto.php" class="btn btn-primary">Contactar asesor</a>
                <button class="btn btn-outline-primary" onclick="speakText(document.getElementById('modalBodyContent').innerText)">
                    <i class="bi bi-ear"></i> Escuchar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Script para funcionalidad de audio -->
<script>
// Variables globales para el reproductor de audio
let mainAudio = null;
let isPlaying = false;
let speechSynthesis = window.speechSynthesis;
let currentUtterance = null;

// Inicializar audio cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    mainAudio = document.getElementById('mainAudio');
    
    // Intentar cargar el audio, si falla usar síntesis de voz
    mainAudio.addEventListener('error', function() {
        console.log('Usando síntesis de voz como fallback');
    });
    
    // Eventos del audio
    mainAudio.addEventListener('timeupdate', updateProgress);
    mainAudio.addEventListener('loadedmetadata', function() {
        document.getElementById('mainDuration').textContent = formatTime(mainAudio.duration);
    });
    mainAudio.addEventListener('ended', function() {
        isPlaying = false;
        document.getElementById('mainPlayIcon').className = 'bi bi-play-fill';
        document.getElementById('mainPlayBtn').classList.remove('playing');
    });
    
    // Configurar volumen inicial
    mainAudio.volume = 1;
});

// Función para alternar reproducción del audio principal
function toggleMainAudio() {
    if (!mainAudio) return;
    
    if (isPlaying) {
        mainAudio.pause();
        document.getElementById('mainPlayIcon').className = 'bi bi-play-fill';
        document.getElementById('mainPlayBtn').classList.remove('playing');
    } else {
        // Si no hay fuente de audio, usar síntesis de voz
        if (mainAudio.readyState === 0) {
            speakText(document.getElementById('speechText').innerText);
            return;
        }
        
        mainAudio.play();
        document.getElementById('mainPlayIcon').className = 'bi bi-pause-fill';
        document.getElementById('mainPlayBtn').classList.add('playing');
    }
    isPlaying = !isPlaying;
}

// Función para actualizar la barra de progreso
function updateProgress() {
    if (!mainAudio) return;
    const progress = (mainAudio.currentTime / mainAudio.duration) * 100;
    document.getElementById('mainProgressBar').style.width = progress + '%';
    document.getElementById('mainCurrentTime').textContent = formatTime(mainAudio.currentTime);
}

// Función para buscar en el audio
function seekMainAudio(event) {
    if (!mainAudio) return;
    const progress = document.getElementById('mainProgress');
    const rect = progress.getBoundingClientRect();
    const pos = (event.clientX - rect.left) / rect.width;
    mainAudio.currentTime = pos * mainAudio.duration;
}

// Función para cambiar velocidad
function changeSpeed(speed) {
    if (mainAudio) mainAudio.playbackRate = parseFloat(speed);
}

// Función para cambiar volumen
function changeVolume(volume) {
    if (mainAudio) {
        mainAudio.volume = parseFloat(volume);
        updateVolumeIcon(volume);
    }
}

// Función para silenciar/activar sonido
function toggleMute() {
    if (!mainAudio) return;
    mainAudio.muted = !mainAudio.muted;
    const icon = document.getElementById('volumeIcon');
    if (mainAudio.muted) {
        icon.className = 'bi bi-volume-mute';
        document.getElementById('volumeSlider').value = 0;
    } else {
        icon.className = 'bi bi-volume-up';
        document.getElementById('volumeSlider').value = mainAudio.volume;
    }
}

// Función para actualizar icono de volumen
function updateVolumeIcon(volume) {
    const icon = document.getElementById('volumeIcon');
    if (volume == 0) {
        icon.className = 'bi bi-volume-mute';
    } else if (volume < 0.5) {
        icon.className = 'bi bi-volume-down';
    } else {
        icon.className = 'bi bi-volume-up';
    }
}

// Función para formatear tiempo (segundos a MM:SS)
function formatTime(seconds) {
    if (isNaN(seconds)) return '0:00';
    const mins = Math.floor(seconds / 60);
    const secs = Math.floor(seconds % 60);
    return mins + ':' + (secs < 10 ? '0' : '') + secs;
}

// Función para usar síntesis de voz (Web Speech API)
function speakText(text) {
    // Detener cualquier reproducción actual
    if (currentUtterance) {
        speechSynthesis.cancel();
    }
    
    // Crear nuevo mensaje
    currentUtterance = new SpeechSynthesisUtterance(text);
    currentUtterance.lang = 'es-ES';
    currentUtterance.rate = 1;
    currentUtterance.pitch = 1;
    currentUtterance.volume = 1;
    
    // Seleccionar voz en español si está disponible
    const voices = speechSynthesis.getVoices();
    const spanishVoice = voices.find(voice => voice.lang.includes('es'));
    if (spanishVoice) {
        currentUtterance.voice = spanishVoice;
    }
    
    // Reproducir
    speechSynthesis.speak(currentUtterance);
}

// Función para describir el banner
function describeBanner() {
    const description = 'Banner principal con tres secciones: Mecanismos de Autoprotección, Ruta de Atención, y Protección a Líderes Sociales. Cada sección tiene información detallada disponible al hacer clic en los botones.';
    speakText(description);
}

// Cargar voces disponibles
if (speechSynthesis) {
    speechSynthesis.onvoiceschanged = function() {
        // Las voces están cargadas
    };
}

// Activar tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/funciones.js"></script>
<script>
function mostrarInfo(tipo) {
    let contenido = '';
    
    switch(tipo) {
        case 'Rutas':
            contenido = `
                <h4 class="text-primary">Derecho a la Vida y a la Integridad</h4>
                <p>La Alcaldía de Cali promueve activamente el derecho a la vida a través de programas de prevención de violencia y promoción de la convivencia pacífica.</p>
                <h5>Programas disponibles:</h5>
                <ul>
                    <li>Rutas de atención inmediata para la protección de vulneraciones de DDHH a líderes sociales</li>
                    <li>Acompañamiento jurídico</li>
                    <li>Acompañamiento psicosocial</li>
                    <li>Programas de prevención en comunas priorizadas</li>
                    <li>Línea de atención 24/7 Teléfonica/WhatsApp +57 300 242 6981</li>
                </ul>
                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle"></i> Si tú o alguien que conoces está en riesgo, contacta inmediatamente nuestras líneas de atención.
                </div>
            `;
            break;
        case 'inclusion':
            contenido = `
                <h4 class="text-primary">Inclusión y No Discriminación</h4>
                <p>Trabajamos por una Cali inclusiva donde todas las personas sean respetadas y valoradas.</p>
                <h5>Servicios de inclusión:</h5>
                <ul>
                    <li>Asesoría legal para víctimas de discriminación</li>
                    <li>Acompañamiento psicosocial</li>
                    <li>Programas para poblaciones vulnerables</li>
                    <li>Talleres de sensibilización en comunidades</li>
                </ul>
                <p><strong>Línea de atención 24/7 Teléfonica/WhatsApp </strong> +57 300 242 6981</p>
            `;
            break;
        case 'proteccion':
            contenido = `
                <h4 class="text-primary">Protección a Líderes Sociales</h4>
                <p>Implementamos medidas de protección para líderes sociales y defensores de derechos humanos.</p>
                <h5>Esquemas de protección:</h5>
                <ul>
                    <li>Acompañamiento permanente</li>
                    <li>Esquemas de seguridad individual y colectiva</li>
                    <li>Rutas de protección inmediata</li>
                    <li>Apoyo psicosocial</li>
                </ul>
                <p><strong>Línea de atención 24/7 Teléfonica/WhatsApp </strong> +57 300 242 6981</p>
            `;
            break;
    }
    
    document.getElementById('modalBodyContent').innerHTML = contenido;
    
    let modal = new bootstrap.Modal(document.getElementById('infoModal'));
    modal.show();
}
</script>
</body>
</html>