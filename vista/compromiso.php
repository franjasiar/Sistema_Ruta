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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require('../fpdf/fpdf.php');

    // CONEXIÓN A BASE DE DATOS
    $conexion = new mysqli("localhost", "root", "", "juridico");
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // CAPTURAR DATOS DEL FORMULARIO
    $campos = [
        'Fecha', 'Nombre_Completo', 'Edad', 'Fecha_de_Nacimiento', 'Ocupacion',
        'Documento', 'Sexo', 'Direccion', 'Barrio', 'Comuna', 'Telefono',
        'Afiliacion', 'EPS', 'IPS', 'Compromiso', 'Lider', 'Psicosocial', 'TP'
    ];
    foreach ($campos as $campo) {
        $valores[$campo] = $_POST[$campo] ?? '';
    }

    // Agregar usuario que registra
    $valores['usuario_registro_id'] = $usuario_registro_id;
    $valores['usuario_registro_nombre'] = $usuario_registro_nombre;

    // INSERTAR EN LA BASE DE DATOS
    $stmt = $conexion->prepare("INSERT INTO tbl_compromiso 
    (Fecha, `Nombre Completo`, Edad, `Fecha de Nacimiento`, Ocupación, `Número Documento Identidad`, 
     Sexo, Dirección, Barrio, Comuna, `Teléfono Contacto`, `Afiliación Salud`, EPS, IPS, Compromiso, 
     Líder, Psicosocial, `T.P.`, usuario_registro_id, usuario_registro_nombre) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssisssssssisisssssis", 
        $valores['Fecha'], $valores['Nombre_Completo'], $valores['Edad'], $valores['Fecha_de_Nacimiento'],
        $valores['Ocupacion'], $valores['Documento'], $valores['Sexo'], $valores['Direccion'], 
        $valores['Barrio'], $valores['Comuna'], $valores['Telefono'], $valores['Afiliacion'], 
        $valores['EPS'], $valores['IPS'], $valores['Compromiso'], $valores['Lider'], 
        $valores['Psicosocial'], $valores['TP'], $valores['usuario_registro_id'], $valores['usuario_registro_nombre']
    );
    $stmt->execute();

    // Generar PDF
    class PDF extends FPDF {
        function Header() {
            // Configurar márgenes
            $this->SetMargins(20, 20, 20);
            
            // Encabezado con logo y título
            $this->SetFont('Arial', 'B', 16);
            $this->SetTextColor(26, 69, 105); // Color azul institucional
            
            // Logo (ajustar la ruta según sea necesario)
            $logoPath = __DIR__ . '/LOGO_SPCC.png';
            if (file_exists($logoPath)) {
                $this->Image($logoPath, 20, 15, 30);
            }
            
            $this->SetY(15);
            $this->Cell(0, 10, mb_convert_encoding("SECRETARÍA DE PAZ Y CULTURA CIUDADANA", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
            $this->SetFont('Arial', 'B', 14);
            $this->Cell(0, 10, mb_convert_encoding("ALCALDÍA DE SANTIAGO DE CALI", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
            
            $this->Ln(10);
            
            // Título principal
            $this->SetFont('Arial', 'B', 18);
            $this->SetTextColor(255, 198, 10); // Color amarillo institucional
            $this->Cell(0, 10, mb_convert_encoding("FORMATO DE COMPROMISO", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
            $this->SetTextColor(26, 69, 105);
            $this->SetFont('Arial', '', 10);
            $this->Cell(0, 5, mb_convert_encoding("Sistema de Información - Ruta de Atención, Prevención y Protección de DDHH", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
            
            $this->Ln(15);
            
            // Línea decorativa
            $this->SetDrawColor(255, 198, 10);
            $this->SetLineWidth(1);
            $this->Line(20, $this->GetY(), 190, $this->GetY());
            $this->Ln(10);
        }

        function Footer() {
            $this->SetY(-25);
            $this->SetFont('Arial', 'I', 8);
            $this->SetTextColor(100, 100, 100);
            
            // Línea superior del pie
            $this->SetDrawColor(200, 200, 200);
            $this->SetLineWidth(0.3);
            $this->Line(20, $this->GetY(), 190, $this->GetY());
            $this->Ln(5);
            
            $this->Cell(0, 5, mb_convert_encoding("Documento generado automáticamente por el Sistema de Información", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
            $this->Cell(0, 5, mb_convert_encoding("Secretaría de Paz y Cultura Ciudadana - Alcaldía de Santiago de Cali", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
            $this->Cell(0, 5, mb_convert_encoding("Fecha de generación: " . date('d/m/Y H:i:s'), 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
            $this->Cell(0, 5, mb_convert_encoding("Página " . $this->PageNo() . " de {nb}", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
        }
        
        function ChapterTitle($num, $label) {
            $this->SetFont('Arial', 'B', 12);
            $this->SetFillColor(240, 240, 240);
            $this->SetTextColor(26, 69, 105);
            $this->Cell(0, 6, mb_convert_encoding("$label", 'ISO-8859-1', 'UTF-8'), 0, 1, 'L', true);
            $this->Ln(1);
        }
        
        function ChapterBody($content) {
            $this->SetFont('Arial', '', 11);
            $this->SetTextColor(60, 60, 60);
            $this->MultiCell(0, 6, mb_convert_encoding($content, 'ISO-8859-1', 'UTF-8'));
            $this->Ln();
        }
        
        function FieldLabel($label) {
            $this->SetFont('Arial', 'B', 11);
            $this->SetTextColor(26, 69, 105);
            $this->Cell(60, 8, mb_convert_encoding("$label:", 'ISO-8859-1', 'UTF-8'), 0, 0);
        }
        
        function FieldValue($value) {
            $this->SetFont('Arial', '', 11);
            $this->SetTextColor(60, 60, 60);
            $this->MultiCell(0, 8, mb_convert_encoding($value, 'ISO-8859-1', 'UTF-8'), 0, 'L');
            $this->Ln(2);
        }
    }

    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(true, 25);
    
    // Información del registro
    $pdf->ChapterTitle(1, "INFORMACIÓN DEL REGISTRO");
    $pdf->FieldLabel("Fecha de Registro");
    $pdf->FieldValue($valores['Fecha']);
    $pdf->FieldLabel("Registrado por");
    $pdf->FieldValue($valores['usuario_registro_nombre']);
    $pdf->Ln(10);
    
    // Información personal
    $pdf->ChapterTitle(2, "INFORMACIÓN PERSONAL");
    $pdf->FieldLabel("Nombre Completo");
    $pdf->FieldValue($valores['Nombre_Completo']);
    $pdf->FieldLabel("Edad");
    $pdf->FieldValue($valores['Edad'] . " años");
    $pdf->FieldLabel("Fecha de Nacimiento");
    $pdf->FieldValue($valores['Fecha_de_Nacimiento']);
    $pdf->FieldLabel("Sexo");
    $pdf->FieldValue($valores['Sexo']);
    $pdf->FieldLabel("Ocupación");
    $pdf->FieldValue($valores['Ocupacion']);
    $pdf->FieldLabel("Documento de Identidad");
    $pdf->FieldValue($valores['Documento']);
    $pdf->Ln(10);
    
    // Información de contacto
    $pdf->ChapterTitle(3, "INFORMACIÓN DE CONTACTO");
    $pdf->FieldLabel("Dirección");
    $pdf->FieldValue($valores['Direccion']);
    $pdf->FieldLabel("Barrio");
    $pdf->FieldValue($valores['Barrio']);
    $pdf->FieldLabel("Comuna");
    $pdf->FieldValue($valores['Comuna']);
    $pdf->FieldLabel("Teléfono de Contacto");
    $pdf->FieldValue($valores['Telefono']);
    $pdf->Ln(10);
    
    // Información de salud
    $pdf->ChapterTitle(4, "INFORMACIÓN DE SALUD");
    $pdf->FieldLabel("Afiliación a Salud");
    $pdf->FieldValue($valores['Afiliacion']);
    $pdf->FieldLabel("EPS");
    $pdf->FieldValue($valores['EPS']);
    $pdf->FieldLabel("IPS");
    $pdf->FieldValue($valores['IPS']);
    $pdf->Ln(10);
    
    // Detalles del compromiso
    $pdf->ChapterTitle(5, "DETALLES DEL COMPROMISO");
    $pdf->FieldLabel("Compromiso Acordado");
    $pdf->FieldValue($valores['Compromiso']);
    $pdf->Ln(10);
    
    // Información del profesional
    $pdf->ChapterTitle(6, "INFORMACIÓN DEL PROFESIONAL");
    $pdf->FieldLabel("Líder/Responsable");
    $pdf->FieldValue($valores['Lider']);
    $pdf->FieldLabel("Profesional Psicosocial");
    $pdf->FieldValue($valores['Psicosocial']);
    $pdf->FieldLabel("Tarjeta Profesional (T.P.)");
    $pdf->FieldValue($valores['TP']);
    $pdf->Ln(15);
    
    // Firma y aceptación
    $pdf->ChapterTitle(7, "FIRMA Y ACEPTACIÓN");
    $pdf->SetFont('Arial', '', 11);
    $pdf->MultiCell(0, 8, mb_convert_encoding("Yo, " . $valores['Nombre_Completo'] . ", manifiesto mi conformidad con los términos del presente compromiso y me comprometo a cumplir con lo establecido en el mismo.", 'ISO-8859-1', 'UTF-8'));
    $pdf->Ln(10);
    
    // Espacios para firmas
    $pdf->Cell(90, 40, '', 1, 0, 'C');
    $pdf->Cell(10, 40, '', 0, 0);
    $pdf->Cell(90, 40, '', 1, 0, 'C');
    $pdf->Ln(45);
    
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(90, 5, mb_convert_encoding("Firma del Beneficiario", 'ISO-8859-1', 'UTF-8'), 0, 0, 'C');
    $pdf->Cell(10, 5, '', 0, 0);
    $pdf->Cell(90, 5, mb_convert_encoding("Firma del Profesional", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
    $pdf->Ln(5);
    
    $pdf->Cell(90, 5, mb_convert_encoding("C.C. " . $valores['Documento'], 'ISO-8859-1', 'UTF-8'), 0, 0, 'C');
    $pdf->Cell(10, 5, '', 0, 0);
    $pdf->Cell(90, 5, mb_convert_encoding("T.P. " . $valores['TP'], 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');

    $nombreArchivo = 'compromiso_' . date('Ymd_His') . '_' . str_replace(' ', '_', $valores['Nombre_Completo']) . '.pdf';
    $pdf->Output('I', $nombreArchivo);

    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario de Compromiso - Sistema de Información</title>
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
    
    .form-control, .form-select, textarea.form-control {
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      padding: 10px 15px;
      transition: all 0.3s;
    }
    
    .form-control:focus, .form-select:focus, textarea.form-control:focus {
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
    
    textarea.form-control {
      min-height: 120px;
      resize: vertical;
    }
    
    .pdf-preview {
      border: 2px dashed var(--color-accent);
      border-radius: 10px;
      padding: 20px;
      background: #f8f9fa;
      text-align: center;
      margin-bottom: 20px;
    }
    
    .pdf-preview-icon {
      font-size: 4rem;
      color: var(--color-accent);
      margin-bottom: 15px;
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
          <i class="fas fa-handshake me-2"></i>Sistema de Compromiso Psicosocial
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
              <h6 class="mb-1">Formulario de Compromiso</h6>
              <h5 class="mb-0 text-primary">Generado por: <?php echo htmlspecialchars($usuario_registro_nombre); ?></h5>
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
    
    <!-- PREVIEW DE PDF -->
    <div class="pdf-preview">
      <div class="pdf-preview-icon">
        <i class="fas fa-file-pdf"></i>
      </div>
      <h5 class="text-primary">Vista Previa del Documento</h5>
      <p class="text-muted">Al enviar este formulario, se generará automáticamente un documento PDF de compromiso con toda la información proporcionada.</p>
      <div class="d-flex justify-content-center gap-2">
        <span class="badge bg-primary"><i class="fas fa-check me-1"></i> Información Personal</span>
        <span class="badge bg-primary"><i class="fas fa-check me-1"></i> Contacto</span>
        <span class="badge bg-primary"><i class="fas fa-check me-1"></i> Compromiso</span>
        <span class="badge bg-primary"><i class="fas fa-check me-1"></i> Firmas</span>
      </div>
    </div>
    
    <!-- FORMULARIO -->
    <div class="form-container">
      <h1 class="form-title">
        <i class="fas fa-file-signature me-2"></i>Formulario de Compromiso Psicosocial
      </h1>
      
      <!-- INDICADOR DE PASOS -->
      <div class="form-step-indicator">
        <div class="step active">
          <div class="step-circle">1</div>
          <div class="step-label">Datos Personales</div>
        </div>
        <div class="step">
          <div class="step-circle">2</div>
          <div class="step-label">Contacto</div>
        </div>
        <div class="step">
          <div class="step-circle">3</div>
          <div class="step-label">Salud</div>
        </div>
        <div class="step">
          <div class="step-circle">4</div>
          <div class="step-label">Compromiso</div>
        </div>
        <div class="step">
          <div class="step-circle">5</div>
          <div class="step-label">Profesional</div>
        </div>
      </div>
      
      <form method="POST">
        <!-- Campo oculto para el ID del usuario -->
        <input type="hidden" name="usuario_id" value="<?php echo $usuario_registro_id; ?>">
        
        <!-- SECCIÓN 1: DATOS PERSONALES -->
        <div class="section-title">
          <i class="fas fa-user-circle me-2"></i>Datos Personales del Beneficiario
        </div>
        
        <div class="row g-3">
          <div class="col-md-4">
            <label for="Fecha" class="form-label required-field">
              <i class="fas fa-calendar-day me-1"></i>Fecha de Compromiso
            </label>
            <div class="input-group-icon">
              <input type="date" id="Fecha" name="Fecha" class="form-control" required>
              <i class="fas fa-calendar input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-8">
            <label for="Nombre_Completo" class="form-label required-field">
              <i class="fas fa-user me-1"></i>Nombre Completo
            </label>
            <div class="input-group-icon">
              <input type="text" id="Nombre_Completo" name="Nombre_Completo" class="form-control" required>
              <i class="fas fa-id-card input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-3">
            <label for="Edad" class="form-label required-field">
              <i class="fas fa-birthday-cake me-1"></i>Edad
            </label>
            <div class="input-group-icon">
              <input type="number" id="Edad" name="Edad" class="form-control" min="0" max="120" required>
              <i class="fas fa-user-clock input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-5">
            <label for="Fecha_de_Nacimiento" class="form-label required-field">
              <i class="fas fa-birthday-cake me-1"></i>Fecha de Nacimiento
            </label>
            <div class="input-group-icon">
              <input type="date" id="Fecha_de_Nacimiento" name="Fecha_de_Nacimiento" class="form-control" required>
              <i class="fas fa-calendar-alt input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-4">
            <label for="Sexo" class="form-label required-field">
              <i class="fas fa-venus-mars me-1"></i>Sexo
            </label>
            <select id="Sexo" name="Sexo" class="form-select" required>
              <option value="">Seleccione...</option>
              <option value="Masculino">Masculino</option>
              <option value="Femenino">Femenino</option>
              <option value="Otro">Otro</option>
            </select>
          </div>
          
          <div class="col-md-6">
            <label for="Ocupacion" class="form-label required-field">
              <i class="fas fa-briefcase me-1"></i>Ocupación
            </label>
            <div class="input-group-icon">
              <input type="text" id="Ocupacion" name="Ocupacion" class="form-control" required>
              <i class="fas fa-user-tie input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-6">
            <label for="Documento" class="form-label required-field">
              <i class="fas fa-id-card me-1"></i>Número Documento Identidad
            </label>
            <div class="input-group-icon">
              <input type="text" id="Documento" name="Documento" class="form-control" required>
              <i class="fas fa-address-card input-icon"></i>
            </div>
          </div>
        </div>
        
        <!-- SECCIÓN 2: INFORMACIÓN DE CONTACTO -->
        <div class="section-title mt-4">
          <i class="fas fa-address-book me-2"></i>Información de Contacto
        </div>
        
        <div class="row g-3">
          <div class="col-md-12">
            <label for="Direccion" class="form-label required-field">
              <i class="fas fa-map-marker-alt me-1"></i>Dirección
            </label>
            <div class="input-group-icon">
              <input type="text" id="Direccion" name="Direccion" class="form-control" required>
              <i class="fas fa-home input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-6">
            <label for="Barrio" class="form-label required-field">
              <i class="fas fa-map-pin me-1"></i>Barrio
            </label>
            <input type="text" id="Barrio" name="Barrio" class="form-control" required>
          </div>
          
          <div class="col-md-6">
            <label for="Comuna" class="form-label required-field">
              <i class="fas fa-map-marked-alt me-1"></i>Comuna
            </label>
            <select id="Comuna" name="Comuna" class="form-select" required>
              <option selected disabled>Seleccione la opción</option>
              <option>1</option>
              <option>2</option>
              <option>3</option>
              <option>4</option>
              <option>5</option>
              <option>6</option>
              <option>7</option>
              <option>8</option>
              <option>9</option>
              <option>10</option>
              <option>11</option>
              <option>12</option>
              <option>13</option>
              <option>14</option>
              <option>15</option>
              <option>16</option>
              <option>17</option>
              <option>18</option>
              <option>19</option>
              <option>20</option>
              <option>21</option>
              <option>22</option>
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
          
          <div class="col-md-12">
            <label for="Telefono" class="form-label required-field">
              <i class="fas fa-phone-alt me-1"></i>Teléfono Contacto
            </label>
            <div class="input-group-icon">
              <input type="tel" id="Telefono" name="Telefono" class="form-control" required>
              <i class="fas fa-mobile-alt input-icon"></i>
            </div>
          </div>
        </div>
        
        <!-- SECCIÓN 3: INFORMACIÓN DE SALUD -->
        <div class="section-title mt-4">
          <i class="fas fa-heartbeat me-2"></i>Información de Salud
        </div>
        
        <div class="row g-3">
          <div class="col-md-4">
            <label for="Afiliacion" class="form-label required-field">
              <i class="fas fa-hospital me-1"></i>Afiliación Salud
            </label>
            <input type="text" id="Afiliacion" name="Afiliacion" class="form-control" required>
          </div>
          
          <div class="col-md-4">
            <label for="EPS" class="form-label required-field">
              <i class="fas fa-clinic-medical me-1"></i>EPS
            </label>
            <input type="text" id="EPS" name="EPS" class="form-control" required>
          </div>
          
          <div class="col-md-4">
            <label for="IPS" class="form-label required-field">
              <i class="fas fa-stethoscope me-1"></i>IPS
            </label>
            <input type="text" id="IPS" name="IPS" class="form-control" required>
          </div>
        </div>
        
        <!-- SECCIÓN 4: COMPROMISO -->
        <div class="section-title mt-4">
          <i class="fas fa-handshake me-2"></i>Acuerdo de Compromiso
        </div>
        
        <div class="row g-3">
          <div class="col-md-12">
            <label for="Compromiso" class="form-label required-field">
              <i class="fas fa-file-contract me-1"></i>Descripción del Compromiso
            </label>
            <textarea id="Compromiso" name="Compromiso" class="form-control" rows="6" required 
                      placeholder="Describa detalladamente el compromiso acordado, incluyendo fechas, responsabilidades y condiciones..."></textarea>
            <small class="text-muted">Este texto aparecerá en el documento PDF como el acuerdo formal de compromiso.</small>
          </div>
        </div>
        
        <!-- SECCIÓN 5: INFORMACIÓN DEL PROFESIONAL -->
        <div class="section-title mt-4">
          <i class="fas fa-user-md me-2"></i>Información del Profesional
        </div>
        
        <div class="row g-3">
          <div class="col-md-6">
            <label for="Lider" class="form-label required-field">
              <i class="fas fa-users me-1"></i>Líder / Responsable
            </label>
            <div class="input-group-icon">
              <input type="text" id="Lider" name="Lider" class="form-control" required>
              <i class="fas fa-user-tie input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-6">
            <label for="Psicosocial" class="form-label required-field">
              <i class="fas fa-user-md me-1"></i>Profesional Psicosocial
            </label>
            <div class="input-group-icon">
              <input type="text" id="Psicosocial" name="Psicosocial" class="form-control" required>
              <i class="fas fa-user-nurse input-icon"></i>
            </div>
          </div>
          
          <div class="col-md-12">
            <label for="TP" class="form-label required-field">
              <i class="fas fa-id-badge me-1"></i>T.P. (Tarjeta Profesional)
            </label>
            <div class="input-group-icon">
              <input type="text" id="TP" name="TP" class="form-control" required>
              <i class="fas fa-id-badge input-icon"></i>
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
              <i class="fas fa-file-pdf me-2"></i>Generar y Guardar PDF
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
            <p class="mb-1">Atención, Prevención y Protección de DDHH - Formulario de Compromiso</p>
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
    document.getElementById('Fecha').valueAsDate = new Date();
    
    // Calcular edad automáticamente desde fecha de nacimiento
    document.getElementById('Fecha_de_Nacimiento').addEventListener('change', function() {
      const birthDate = new Date(this.value);
      const today = new Date();
      
      if (birthDate > today) {
        alert('Error: La fecha de nacimiento no puede ser futura.');
        this.value = '';
        document.getElementById('Edad').value = '';
        return;
      }
      
      let age = today.getFullYear() - birthDate.getFullYear();
      const monthDiff = today.getMonth() - birthDate.getMonth();
      
      if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
      }
      
      if (age >= 0 && age <= 120) {
        document.getElementById('Edad').value = age;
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
    
    // Confirmación antes de enviar
    document.querySelector('form').addEventListener('submit', function(e) {
      if (!confirm('¿Está seguro de que desea generar el documento de compromiso?\n\nSe guardará en la base de datos y se generará un PDF para descargar.')) {
        e.preventDefault();
      }
    });
    
    // Validar documento solo números
    document.getElementById('Documento').addEventListener('input', function() {
      this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Validar teléfono solo números
    document.getElementById('Telefono').addEventListener('input', function() {
      this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Validar edad entre 0 y 120
    document.getElementById('Edad').addEventListener('input', function() {
      if (this.value < 0) this.value = 0;
      if (this.value > 120) this.value = 120;
    });
    
    // Efecto de scroll suave para las secciones
    document.querySelectorAll('.section-title').forEach(title => {
      title.addEventListener('click', function() {
        const section = this.nextElementSibling;
        section.scrollIntoView({ behavior: 'smooth' });
      });
    });
  </script>
</body>
</html>