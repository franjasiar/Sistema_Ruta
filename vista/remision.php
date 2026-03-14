<?php
session_start(); // INICIO DE SESIÓN

// VERIFICAR SI EL USUARIO ESTÁ AUTENTICADO
if (!isset($_SESSION['usuario_id'])) {
    // Si no hay sesión activa, redirigir al login
    header("Location: login.php");
    exit();
}

// CAPTURAR DATOS DEL USUARIO AUTENTICADO
$usuario_registro_id = $_SESSION['usuario_id'];
$usuario_registro_nombre = $_SESSION['nombre_usuario'];
$usuario_registro_rol = $_SESSION['rol'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario de Remisión - Sistema de Información</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --color-primary: #1a4569;
      --color-secondary: #2c3e50;
      --color-accent: #ffc60a;
      --color-success: #28a745;
      --color-info: #17a2b8;
      --color-light: #f8f9fa;
      --color-dark: #343a40;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #e3e7f0 100%);
      min-height: 100vh;
      padding: 20px;
    }
    
    .main-header {
      background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
      color: white;
      padding: 1rem 0;
      border-radius: 10px 10px 0 0;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      margin-bottom: 25px;
    }
    
    .main-header .logo {
      font-size: 1.5rem;
      font-weight: 600;
      color: white;
      text-decoration: none;
    }
    
    .form-container {
      background: white;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
    }
    
    .form-title {
      color: var(--color-primary);
      border-bottom: 3px solid var(--color-accent);
      padding-bottom: 10px;
      margin-bottom: 25px;
      font-weight: 600;
    }
    
    .section-title {
      color: var(--color-secondary);
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      padding: 12px 20px;
      border-radius: 8px;
      margin: 25px 0 15px 0;
      border-left: 5px solid var(--color-primary);
      font-weight: 600;
    }
    
    .form-control, .form-select {
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      padding: 10px 15px;
      transition: all 0.3s;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--color-accent);
      box-shadow: 0 0 0 0.25rem rgba(255, 198, 10, 0.25);
    }
    
    .form-label {
      font-weight: 500;
      color: var(--color-secondary);
      margin-bottom: 8px;
    }
    
    .required-field::after {
      content: " *";
      color: #dc3545;
    }
    
    .btn-primary-custom {
      background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
      border: none;
      padding: 12px 30px;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s;
      color: white;
    }
    
    .btn-primary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(26, 69, 105, 0.3);
      color: white;
    }
    
    .btn-accent {
      background: linear-gradient(135deg, var(--color-accent) 0%, #e6a500 100%);
      border: none;
      color: #333;
      padding: 12px 25px;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s;
    }
    
    .btn-accent:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(255, 198, 10, 0.3);
      color: #333;
    }
    
    .input-group-icon {
      position: relative;
    }
    
    .input-group-icon .form-control {
      padding-left: 45px;
    }
    
    .input-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #666;
      z-index: 3;
    }
    
    .user-info-card {
      background: white;
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 20px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
      border-left: 4px solid var(--color-accent);
    }
    
    .user-avatar {
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, var(--color-accent) 0%, #e6a500 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 1.2rem;
    }
    
    .file-upload-container {
      border: 2px dashed #ddd;
      border-radius: 8px;
      padding: 20px;
      text-align: center;
      transition: all 0.3s;
      cursor: pointer;
    }
    
    .file-upload-container:hover {
      border-color: var(--color-accent);
      background-color: rgba(255, 198, 10, 0.05);
    }
    
    .file-upload-container.dragover {
      border-color: var(--color-primary);
      background-color: rgba(26, 69, 105, 0.05);
    }
    
    .file-upload-icon {
      font-size: 3rem;
      color: var(--color-accent);
      margin-bottom: 10px;
    }
    
    .form-step-indicator {
      display: flex;
      justify-content: space-between;
      margin-bottom: 30px;
      position: relative;
    }
    
    .form-step-indicator::before {
      content: '';
      position: absolute;
      top: 15px;
      left: 0;
      right: 0;
      height: 2px;
      background: #e0e0e0;
      z-index: 1;
    }
    
    .step {
      position: relative;
      z-index: 2;
      text-align: center;
      flex: 1;
    }
    
    .step-circle {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: #e0e0e0;
      color: #666;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 8px auto;
      font-weight: 600;
      transition: all 0.3s;
    }
    
    .step.active .step-circle {
      background: var(--color-accent);
      color: #333;
    }
    
    .step-label {
      font-size: 0.85rem;
      color: #666;
      font-weight: 500;
    }
    
    .step.active .step-label {
      color: var(--color-primary);
      font-weight: 600;
    }
    
    .footer-custom {
      background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
      color: white;
      padding: 20px 0;
      margin-top: 30px;
      border-radius: 10px;
    }
    
    @media (max-width: 768px) {
      .form-container {
        padding: 20px;
      }
      
      .form-step-indicator {
        flex-wrap: wrap;
        gap: 10px;
      }
      
      .step {
        flex: 0 0 calc(50% - 10px);
      }
    }
  </style>
</head>
<body>
  <!-- CABECERA PRINCIPAL -->
  <header class="main-header">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <a href="index.php" class="logo">
          <i class="fas fa-share-square me-2"></i>Sistema de Remisión Psicosocial
        </a>
        <div class="d-flex align-items-center">
          <div class="user-avatar me-2">
            <?php echo strtoupper(substr($usuario_registro_nombre, 0, 1)); ?>
          </div>
          <div class="text-white">
            <div class="fw-bold"><?php echo htmlspecialchars($usuario_registro_nombre); ?></div>
            <small class="opacity-75"><?php echo htmlspecialchars($usuario_registro_rol); ?></small>
          </div>
          <a href="logout.php" class="btn btn-sm btn-light ms-3">
            <i class="fas fa-sign-out-alt me-1"></i> Salir
          </a>
        </div>
      </div>
    </div>
  </header>
  
  <div class="container">
    <!-- INFORMACIÓN DEL REGISTRADOR -->
    <div class="user-info-card">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="d-flex align-items-center">
            <div class="user-avatar me-3">
              <i class="fas fa-file-contract"></i>
            </div>
            <div>
              <h6 class="mb-1">Formulario de Remisión</h6>
              <h5 class="mb-0 text-primary">Completado por: <?php echo htmlspecialchars($usuario_registro_nombre); ?></h5>
              <small class="text-muted"><?php echo htmlspecialchars($usuario_registro_rol); ?></small>
            </div>
          </div>
        </div>
        <div class="col-md-6 text-md-end">
          <div class="text-muted">
            <i class="fas fa-calendar-alt me-1"></i>
            <strong>Fecha actual:</strong> <?php echo date('d/m/Y'); ?>
          </div>
          <div class="text-muted">
            <i class="fas fa-id-badge me-1"></i>
            <strong>ID Usuario:</strong> <?php echo $usuario_registro_id; ?>
          </div>
        </div>
      </div>
    </div>
    
    <!-- FORMULARIO -->
    <div class="form-container">
      <h1 class="form-title">
        <i class="fas fa-file-medical-alt me-2"></i>Formato de Remisión Psicosocial
      </h1>
      
      <!-- INDICADOR DE PASOS -->
      <div class="form-step-indicator">
        <div class="step active">
          <div class="step-circle">1</div>
          <div class="step-label">Datos Personales</div>
        </div>
        <div class="step">
          <div class="step-circle">2</div>
          <div class="step-label">Información Médica</div>
        </div>
        <div class="step">
          <div class="step-circle">3</div>
          <div class="step-label">Evaluación</div>
        </div>
        <div class="step">
          <div class="step-circle">4</div>
          <div class="step-label">Firma</div>
        </div>
      </div>
      
      <form action="procesar_remision.php" method="POST" enctype="multipart/form-data">
        <!-- Campo oculto para el ID del usuario -->
        <input type="hidden" name="usuario_id" value="<?php echo $usuario_registro_id; ?>">
        <input type="hidden" name="usuario_nombre" value="<?php echo $usuario_registro_nombre; ?>">
        
        <!-- SECCIÓN 1: DATOS PERSONALES -->
        <div class="section-title">
          <i class="fas fa-user-circle me-2"></i>Datos Personales del Paciente
        </div>
        
        <div class="row g-3">
          <div class="col-md-4">
            <label for="fecha" class="form-label required-field">
              <i class="fas fa-calendar-day me-1"></i>Fecha de Remisión
            </label>
            <div class="input-group-icon">
              <input type="date" id="fecha" name="fecha" class="form-control" required>
              <i class="fas fa-calendar input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-8">
            <label for="nombre_completo" class="form-label required-field">
              <i class="fas fa-user me-1"></i>Nombre Completo
            </label>
            <div class="input-group-icon">
              <input type="text" id="nombre_completo" name="nombre_completo" class="form-control" required>
              <i class="fas fa-id-card input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-3">
            <label for="edad" class="form-label required-field">
              <i class="fas fa-birthday-cake me-1"></i>Edad
            </label>
            <div class="input-group-icon">
              <input type="number" id="edad" name="edad" class="form-control" min="0" max="120" required>
              <i class="fas fa-user-clock input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-5">
            <label for="fecha_nacimiento" class="form-label required-field">
              <i class="fas fa-birthday-cake me-1"></i>Fecha de Nacimiento
            </label>
            <div class="input-group-icon">
              <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control" required>
              <i class="fas fa-calendar-alt input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-4">
            <label for="sexo" class="form-label required-field">
              <i class="fas fa-venus-mars me-1"></i>Sexo
            </label>
            <select id="sexo" name="sexo" class="form-select" required>
              <option value="">Seleccione...</option>
              <option value="Masculino">Masculino</option>
              <option value="Femenino">Femenino</option>
              <option value="Otro">Otro</option>
            </select>
          </div>
          
          <div class="col-md-6">
            <label for="ocupacion" class="form-label required-field">
              <i class="fas fa-briefcase me-1"></i>Ocupación
            </label>
            <div class="input-group-icon">
              <input type="text" id="ocupacion" name="ocupacion" class="form-control" required>
              <i class="fas fa-user-tie input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-6">
            <label for="numero_identificacion" class="form-label required-field">
              <i class="fas fa-id-card me-1"></i>Número de Identificación
            </label>
            <div class="input-group-icon">
              <input type="text" id="numero_identificacion" name="numero_identificacion" class="form-control" required>
              <i class="fas fa-address-card input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-12">
            <label for="direccion" class="form-label required-field">
              <i class="fas fa-map-marker-alt me-1"></i>Dirección
            </label>
            <div class="input-group-icon">
              <input type="text" id="direccion" name="direccion" class="form-control" required>
              <i class="fas fa-home input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-4">
            <label for="barrio" class="form-label required-field">
              <i class="fas fa-map-pin me-1"></i>Barrio
            </label>
            <input type="text" id="barrio" name="barrio" class="form-control" required>
          </div>
          
          <div class="col-md-4">
            <label for="comuna" class="form-label required-field">
              <i class="fas fa-map-marked-alt me-1"></i>Comuna
            </label>
            <select id="comuna" name="comuna" class="form-select" required>
              <option value="">Seleccione...</option>
              <option>Comuna 1</option>
              <option>Comuna 2</option>
              <option>Comuna 3</option>
              <option>Comuna 4</option>
              <option>Comuna 5</option>
              <option>Comuna 6</option>
              <option>Comuna 7</option>
              <option>Comuna 8</option>
              <option>Comuna 9</option>
              <option>Comuna 10</option>
              <option>Comuna 11</option>
              <option>Comuna 12</option>
              <option>Comuna 13</option>
              <option>Comuna 14</option>
              <option>Comuna 15</option>
              <option>Comuna 16</option>
              <option>Comuna 17</option>
              <option>Comuna 18</option>
              <option>Comuna 19</option>
              <option>Comuna 20</option>
              <option>Comuna 21</option>
              <option>Comuna 22</option>
              <option>AEU (Área de Expanción Urbana)</option>
              <option>Navarro</option>
              <option>El hormiguero</option>
              <option>Pance</option>
              <option>La Buitrera</option>
              <option>Villacarmelo</option>
              <option>Los Ándes</option>
              <option>Pichindé</option>
              <option>La Leonera</option>
              <option>Felidia</option>
              <option>El Saladito</option>
              <option>La Elvira</option>
              <option>La Castilla</option>
              <option>La Paz</option>
              <option>Montebello</option>
              <option>Golondrinas</option>
              <option>Área de Protección</option>
            </select>
          </div>
          
          <div class="col-md-4">
            <label for="telefono_contacto" class="form-label required-field">
              <i class="fas fa-phone-alt me-1"></i>Teléfono de Contacto
            </label>
            <div class="input-group-icon">
              <input type="tel" id="telefono_contacto" name="telefono_contacto" class="form-control" required>
              <i class="fas fa-mobile-alt input-icon"></i>
            </div>
          </div>
        </div>
        
        <!-- SECCIÓN 2: INFORMACIÓN MÉDICA -->
        <div class="section-title mt-4">
          <i class="fas fa-heartbeat me-2"></i>Información Médica y Salud
        </div>
        
        <div class="row g-3">
          <div class="col-md-4">
            <label for="afiliacion_salud" class="form-label required-field">
              <i class="fas fa-hospital me-1"></i>Afiliación a Salud
            </label>
            <select id="afiliacion_salud" name="afiliacion_salud" class="form-select" required>
              <option value="">Seleccione...</option>
              <option value="1">Sí</option>
              <option value="0">No</option>
            </select>
          </div>
          
          <div class="col-md-4">
            <label for="eps" class="form-label required-field">
              <i class="fas fa-clinic-medical me-1"></i>EPS
            </label>
            <input type="text" id="eps" name="eps" class="form-control" required>
          </div>
          
          <div class="col-md-4">
            <label for="ips" class="form-label required-field">
              <i class="fas fa-stethoscope me-1"></i>IPS
            </label>
            <input type="text" id="ips" name="ips" class="form-control" required>
          </div>
          
          <div class="col-md-12">
            <label for="entidad" class="form-label required-field">
              <i class="fas fa-building me-1"></i>Entidad de Remisión
            </label>
            <div class="input-group-icon">
              <input type="text" id="entidad" name="entidad" class="form-control" required>
              <i class="fas fa-university input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-12">
            <label for="descripcion" class="form-label required-field">
              <i class="fas fa-file-medical me-1"></i>Descripción del Caso
            </label>
            <textarea id="descripcion" name="descripcion" class="form-control" rows="4" required></textarea>
          </div>
        </div>
        
        <!-- SECCIÓN 3: EVALUACIÓN -->
        <div class="section-title mt-4">
          <i class="fas fa-clipboard-check me-2"></i>Evaluación Psicosocial
        </div>
        
        <div class="row g-3">
          <div class="col-md-6">
            <label for="orientacion_psicosocial" class="form-label required-field">
              <i class="fas fa-brain me-1"></i>Orientación Psicosocial
            </label>
            <select id="orientacion_psicosocial" name="orientacion_psicosocial" class="form-select" required>
              <option value="">Seleccione...</option>
              <option value="1">Sí</option>
              <option value="0">No</option>
            </select>
          </div>
          
          <div class="col-md-6">
            <label for="compromiso" class="form-label required-field">
              <i class="fas fa-handshake me-1"></i>Compromiso
            </label>
            <select id="compromiso" name="compromiso" class="form-select" required>
              <option value="">Seleccione...</option>
              <option value="1">Sí</option>
              <option value="0">No</option>
            </select>
          </div>
          
          <div class="col-md-6">
            <label for="nombre_psicosocial" class="form-label required-field">
              <i class="fas fa-user-md me-1"></i>Nombre del Psicosocial
            </label>
            <div class="input-group-icon">
              <input type="text" id="nombre_psicosocial" name="nombre_psicosocial" class="form-control" required>
              <i class="fas fa-user-nurse input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-6">
            <label for="tp" class="form-label required-field">
              <i class="fas fa-id-badge me-1"></i>T.P. (Tarjeta Profesional)
            </label>
            <div class="input-group-icon">
              <input type="text" id="tp" name="tp" class="form-control" required>
              <i class="fas fa-id-badge input-icon"></i>
            </div>
          </div>
        </div>
        
        <!-- SECCIÓN 4: FIRMA DIGITAL -->
        <div class="section-title mt-4">
          <i class="fas fa-signature me-2"></i>Firma Digital
        </div>
        
        <div class="row g-3">
          <div class="col-md-12">
            <label class="form-label required-field">
              <i class="fas fa-file-signature me-1"></i>Firma Psicosocial (Archivo .jpg)
            </label>
            <div class="file-upload-container" id="fileUploadContainer">
              <div class="file-upload-icon">
                <i class="fas fa-cloud-upload-alt"></i>
              </div>
              <p class="mb-2">Arrastre y suelte el archivo aquí o haga clic para seleccionar</p>
              <p class="text-muted small">Solo se permiten archivos .jpg (Máximo 5MB)</p>
              <input type="file" id="firma" name="firma" class="form-control d-none" accept=".jpg,.jpeg" required>
              <button type="button" class="btn btn-accent btn-sm mt-2" onclick="document.getElementById('firma').click()">
                <i class="fas fa-folder-open me-1"></i>Seleccionar Archivo
              </button>
              <div id="fileName" class="mt-3 fw-bold text-primary"></div>
            </div>
          </div>
          
          <div class="col-md-12 mt-3">
            <div class="alert alert-info">
              <i class="fas fa-info-circle me-2"></i>
              <strong>Importante:</strong> La firma debe estar en formato JPG y no superar los 5MB de tamaño.
            </div>
          </div>
        </div>
        
        <!-- BOTONES DE ACCIÓN -->
        <div class="row mt-5">
          <div class="col-md-6">
            <div class="d-grid gap-2 d-md-flex">
              <a href="formulario_psicosocial.php" class="btn btn-accent">
                <i class="fas fa-arrow-left me-2"></i>Volver al Formulario
              </a>
              <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-home me-2"></i>Ir al Inicio
              </a>
            </div>
          </div>
          <div class="col-md-6">
            <button type="submit" class="btn btn-primary-custom w-100">
              <i class="fas fa-paper-plane me-2"></i>Enviar Remisión
            </button>
          </div>
        </div>
      </form>
    </div>
    
    <!-- PIE DE PÁGINA -->
    <footer class="footer-custom text-center">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <p class="mb-1">
              <i class="fas fa-shield-alt me-2"></i>
              <strong>Sistema de Información de la Ruta Distrital</strong>
            </p>
            <p class="mb-1">Atención, Prevención y Protección de DDHH - Formulario de Remisión</p>
            <p class="mb-0">
              <small><em>© Secretaría de Paz y Cultura Ciudadana</em></small>
            </p>
          </div>
        </div>
      </div>
    </footer>
  </div>
  
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Establecer fecha actual por defecto
    document.getElementById('fecha').valueAsDate = new Date();
    
    // Manejar la subida de archivos con arrastrar y soltar
    const fileInput = document.getElementById('firma');
    const fileUploadContainer = document.getElementById('fileUploadContainer');
    const fileNameDisplay = document.getElementById('fileName');
    
    // Click en el contenedor
    fileUploadContainer.addEventListener('click', () => {
      fileInput.click();
    });
    
    // Cambio en el input de archivo
    fileInput.addEventListener('change', function() {
      if (this.files && this.files[0]) {
        const file = this.files[0];
        
        // Validar tipo de archivo
        const validTypes = ['image/jpeg', 'image/jpg'];
        if (!validTypes.includes(file.type)) {
          alert('Error: Solo se permiten archivos JPG.');
          this.value = '';
          fileNameDisplay.textContent = '';
          return;
        }
        
        // Validar tamaño (5MB)
        const maxSize = 5 * 1024 * 1024; // 5MB en bytes
        if (file.size > maxSize) {
          alert('Error: El archivo es demasiado grande. Máximo 5MB.');
          this.value = '';
          fileNameDisplay.textContent = '';
          return;
        }
        
        fileNameDisplay.textContent = `Archivo seleccionado: ${file.name} (${(file.size / 1024).toFixed(2)} KB)`;
        fileNameDisplay.classList.add('text-success');
      }
    });
    
    // Funcionalidad de arrastrar y soltar
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
      fileUploadContainer.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
      e.preventDefault();
      e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(eventName => {
      fileUploadContainer.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
      fileUploadContainer.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight() {
      fileUploadContainer.classList.add('dragover');
    }
    
    function unhighlight() {
      fileUploadContainer.classList.remove('dragover');
    }
    
    fileUploadContainer.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
      const dt = e.dataTransfer;
      const files = dt.files;
      
      if (files.length > 0) {
        fileInput.files = files;
        fileInput.dispatchEvent(new Event('change'));
      }
    }
    
    // Validación de edad automática basada en fecha de nacimiento
    document.getElementById('fecha_nacimiento').addEventListener('change', function() {
      const birthDate = new Date(this.value);
      const today = new Date();
      
      if (birthDate > today) {
        alert('Error: La fecha de nacimiento no puede ser futura.');
        this.value = '';
        document.getElementById('edad').value = '';
        return;
      }
      
      let age = today.getFullYear() - birthDate.getFullYear();
      const monthDiff = today.getMonth() - birthDate.getMonth();
      
      if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
      }
      
      if (age >= 0 && age <= 120) {
        document.getElementById('edad').value = age;
      }
    });
    
    // Actualizar indicador de pasos al hacer scroll
    window.addEventListener('scroll', function() {
      const sections = document.querySelectorAll('.section-title');
      const steps = document.querySelectorAll('.step');
      
      sections.forEach((section, index) => {
        const rect = section.getBoundingClientRect();
        if (rect.top <= 100 && rect.bottom >= 100) {
          steps.forEach(step => step.classList.remove('active'));
          steps[index].classList.add('active');
        }
      });
    });
    
    // Validación antes de enviar
    document.querySelector('form').addEventListener('submit', function(e) {
      const fileInput = document.getElementById('firma');
      
      if (!fileInput.files || fileInput.files.length === 0) {
        e.preventDefault();
        alert('Por favor, seleccione un archivo de firma antes de enviar.');
        fileUploadContainer.style.borderColor = '#dc3545';
        return;
      }
      
      // Mostrar confirmación
      if (!confirm('¿Está seguro de que desea enviar la remisión?')) {
        e.preventDefault();
      }
    });
  </script>
</body>
</html>