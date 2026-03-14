<?php

require_once __DIR__ . '/TCPDF-main/tcpdf.php';


// Configuración de la base de datos
$host = 'localhost';
$dbname = 'juridico';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Función para obtener datos de la base de datos
function obtenerDatos($pdo, $query) {
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Consultas para obtener las estadísticas
$totalRegistros = $pdo->query("SELECT COUNT(*) as total FROM formulario")->fetch(PDO::FETCH_ASSOC)['total'];

// Comuna por género
$comunaGeneroQuery = "
    SELECT comuna, genero, COUNT(*) as cantidad 
    FROM formulario 
    WHERE comuna IS NOT NULL AND genero IS NOT NULL AND comuna != 'N/A'
    GROUP BY comuna, genero 
    ORDER BY comuna, genero
";
$comunaGenero = obtenerDatos($pdo, $comunaGeneroQuery);

// Grupo étnico por género
$etnicoGeneroQuery = "
    SELECT grupo_etnico, genero, COUNT(*) as cantidad 
    FROM formulario 
    WHERE grupo_etnico IS NOT NULL AND grupo_etnico != 'NO' AND grupo_etnico != 'N/A' AND genero IS NOT NULL 
    GROUP BY grupo_etnico, genero 
    ORDER BY grupo_etnico, genero
";
$etnicoGenero = obtenerDatos($pdo, $etnicoGeneroQuery);

// Discapacidad por comuna
$discapacidadComunaQuery = "
    SELECT comuna, discapacidad, COUNT(*) as cantidad 
    FROM formulario 
    WHERE comuna IS NOT NULL AND comuna != 'N/A' AND discapacidad IS NOT NULL AND discapacidad != 'NO' AND discapacidad != 'N/A'
    GROUP BY comuna, discapacidad 
    ORDER BY comuna, discapacidad
";
$discapacidadComuna = obtenerDatos($pdo, $discapacidadComunaQuery);

// Situación de riesgo por comuna
$riesgoComunaQuery = "
    SELECT comuna, situacion_riesgo, COUNT(*) as cantidad 
    FROM formulario 
    WHERE comuna IS NOT NULL AND comuna != 'N/A' AND situacion_riesgo IS NOT NULL AND situacion_riesgo != 'N/A'
    GROUP BY comuna, situacion_riesgo 
    ORDER BY comuna, situacion_riesgo
";
$riesgoComuna = obtenerDatos($pdo, $riesgoComunaQuery);

// Presuntos autores por comuna
$autoresComunaQuery = "
    SELECT comuna, presuntos_autores, COUNT(*) as cantidad 
    FROM formulario 
    WHERE comuna IS NOT NULL AND comuna != 'N/A' AND presuntos_autores IS NOT NULL AND presuntos_autores != 'No se tiene conocimiento' AND presuntos_autores != 'N/A'
    GROUP BY comuna, presuntos_autores 
    ORDER BY comuna, presuntos_autores
";
$autoresComuna = obtenerDatos($pdo, $autoresComunaQuery);

// Víctima por comuna
$victimaComunaQuery = "
    SELECT comuna, victima, COUNT(*) as cantidad 
    FROM formulario 
    WHERE comuna IS NOT NULL AND comuna != 'N/A' AND victima IS NOT NULL AND victima != 'NO' AND victima != 'N/A'
    GROUP BY comuna, victima 
    ORDER BY comuna, victima
";
$victimaComuna = obtenerDatos($pdo, $victimaComunaQuery);

// Orientación psicosocial por comuna
$psicosocialComunaQuery = "
    SELECT comuna, orientacion_psicosocial, COUNT(*) as cantidad 
    FROM formulario 
    WHERE comuna IS NOT NULL AND comuna != 'N/A' AND orientacion_psicosocial IS NOT NULL AND orientacion_psicosocial != 'NO' AND orientacion_psicosocial != 'N/A'
    GROUP BY comuna, orientacion_psicosocial 
    ORDER BY comuna, orientacion_psicosocial
";
$psicosocialComuna = obtenerDatos($pdo, $psicosocialComunaQuery);

// Crear el PDF
class MYPDF extends TCPDF {
    // Page header
    public function Header() {
        // Logo de la Secretaría
        $logo_file = 'logo_secretaria.jpg';
        if (file_exists($logo_file)) {
            $this->Image($logo_file, 10, 10, 30, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        }
        
        // Set font
        $this->SetFont('helvetica', 'B', 16);
        // Title
        $this->SetY(15);
        $this->Cell(0, 10, 'Secretaría de Paz y Cultura Ciudadana de Cali', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        $this->Ln(5);
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 10, 'Ruta Distrital de Atención, Prevención y Protección de DDHH', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        
        // Line separator
        $this->Line(10, 30, 200, 30);
    }

    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-25);
        
        // Firma del creador
        $firma_file = 'firma_creador.jpg';
        if (file_exists($firma_file)) {
            $this->Image($firma_file, 150, $this->GetY(), 40, 15, 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        }
        
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number and generation info
        $this->Cell(0, 10, 'Página '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        $this->Ln(5);
        $this->Cell(0, 10, 'Generado automáticamente desde el Sistema de Información - '.date('d/m/Y H:i:s'), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
    
    // Función para agregar tabla de datos
    public function agregarTabla($header, $data) {
        // Colores, ancho de línea y fuente en negrita
        $this->SetFillColor(255, 255, 255);
        $this->SetTextColor(0);
        $this->SetDrawColor(0, 0, 0);
        $this->SetLineWidth(0.1);
        $this->SetFont('', 'B');
        
        // Anchuras de las columnas
        $w = array(90, 50, 50);
        
        // Cabecera
        for($i = 0; $i < count($header); $i++) {
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
        }
        $this->Ln();
        
        // Restauración de colores y fuentes
        $this->SetFillColor(240, 240, 240);
        $this->SetTextColor(0);
        $this->SetFont('');
        
        // Datos
        $fill = false;
        foreach($data as $row) {
            $this->Cell($w[0], 6, $row[0], 'LR', 0, 'L', $fill);
            $this->Cell($w[1], 6, $row[1], 'LR', 0, 'C', $fill);
            $this->Cell($w[2], 6, $row[2], 'LR', 0, 'C', $fill);
            $this->Ln();
            $fill = !$fill;
        }
        
        // Línea de cierre
        $this->Cell(array_sum($w), 0, '', 'T');
        $this->Ln(10);
    }
}

// Crear nuevo documento PDF
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Establecer información del documento
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Secretaría de Paz y Cultura Ciudadana de Cali');
$pdf->SetTitle('Informe Analítica de Resultados');
$pdf->SetSubject('Reporte de casos Ruta Distrital de DDHH');
$pdf->SetKeywords('DDHH, Paz, Cultura Ciudadana, Cali');

// Establecer márgenes
$pdf->SetMargins(15, 35, 15);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(25);

// Establecer saltos de página automáticos
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Establecer factor de escala de imagen
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// ---------------------------------------------------------
// PORTADA
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 24);
$pdf->SetY(80);
$pdf->Cell(0, 15, 'Informe Analítica de Resultados', 0, 1, 'C');
$pdf->SetFont('helvetica', 'B', 20);
$pdf->Cell(0, 10, 'Ruta Distrital de Atención, Prevención', 0, 1, 'C');
$pdf->Cell(0, 10, 'y Protección de DDHH', 0, 1, 'C');
$pdf->SetFont('helvetica', 'B', 18);
$pdf->Cell(0, 15, 'Secretaría de Paz y Cultura Ciudadana de Cali', 0, 1, 'C');
$pdf->SetFont('helvetica', '', 14);
$pdf->Cell(0, 10, 'Fecha de creación: ' . date('d/m/Y'), 0, 1, 'C');

// Logo central en la portada
$logo_central = 'logo_secretaria.jpg';
if (file_exists($logo_central)) {
    $pdf->Image($logo_central, 75, 140, 60, 0, 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
}

// ---------------------------------------------------------
// RESUMEN EJECUTIVO
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'RESUMEN EJECUTIVO', 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 10, 'Total de registros en el sistema: ' . $totalRegistros, 0, 1);
$pdf->Ln(5);

// Estadísticas generales
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Estadísticas Generales', 0, 1);
$pdf->SetFont('helvetica', '', 12);

// Distribución por género
$generoQuery = "SELECT genero, COUNT(*) as cantidad FROM formulario WHERE genero IS NOT NULL AND genero != 'N/A' GROUP BY genero";
$generoData = obtenerDatos($pdo, $generoQuery);
$pdf->Cell(0, 10, 'Distribución por género:', 0, 1);
foreach ($generoData as $row) {
    $pdf->Cell(0, 10, ' - ' . $row['genero'] . ': ' . $row['cantidad'] . ' casos (' . round(($row['cantidad'] / $totalRegistros) * 100, 2) . '%)', 0, 1);
}

// Distribución por comuna
$comunaQuery = "SELECT comuna, COUNT(*) as cantidad FROM formulario WHERE comuna IS NOT NULL AND comuna != 'N/A' GROUP BY comuna ORDER BY cantidad DESC";
$comunaData = obtenerDatos($pdo, $comunaQuery);
$pdf->Ln(5);
$pdf->Cell(0, 10, 'Distribución por comuna (top 5):', 0, 1);
$count = 0;
foreach ($comunaData as $row) {
    if ($count < 5) {
        $pdf->Cell(0, 10, ' - ' . $row['comuna'] . ': ' . $row['cantidad'] . ' casos (' . round(($row['cantidad'] / $totalRegistros) * 100, 2) . '%)', 0, 1);
        $count++;
    }
}

// Gráfico simple (simulado con texto)
$pdf->Ln(10);
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Resumen Gráfico de Distribución', 0, 1);
$pdf->SetFont('helvetica', '', 10);
$pdf->MultiCell(0, 10, '[Aquí iría un gráfico circular que muestre la distribución de casos por comuna y género]', 1, 'C');

// ---------------------------------------------------------
// COMUNA POR GÉNERO
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'COMUNA POR GÉNERO', 0, 1, 'C');
$pdf->Ln(10);

// Preparar datos para la tabla
$tablaComunaGenero = array();
foreach ($comunaGenero as $row) {
    $tablaComunaGenero[] = array('Comuna ' . $row['comuna'], $row['genero'], $row['cantidad'] . ' casos');
}

// Encabezado de la tabla
$header = array('Comuna', 'Género', 'Cantidad');
$pdf->agregarTabla($header, $tablaComunaGenero);

// Gráfico simulado
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Gráfico: Comuna por Género', 0, 1);
$pdf->SetFont('helvetica', '', 10);
$pdf->MultiCell(0, 10, '[Aquí iría un gráfico de barras que muestre la distribución de género por comuna]', 1, 'C');

// ---------------------------------------------------------
// GRUPO ÉTNICO POR GÉNERO
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'GRUPO ÉTNICO POR GÉNERO', 0, 1, 'C');
$pdf->Ln(10);

// Preparar datos para la tabla
$tablaEtnicoGenero = array();
foreach ($etnicoGenero as $row) {
    $tablaEtnicoGenero[] = array($row['grupo_etnico'], $row['genero'], $row['cantidad'] . ' casos');
}

// Encabezado de la tabla
$header = array('Grupo Étnico', 'Género', 'Cantidad');
$pdf->agregarTabla($header, $tablaEtnicoGenero);

// Gráfico simulado
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Gráfico: Grupo Étnico por Género', 0, 1);
$pdf->SetFont('helvetica', '', 10);
$pdf->MultiCell(0, 10, '[Aquí iría un gráfico de barras que muestre la distribución de grupos étnicos por género]', 1, 'C');

// ---------------------------------------------------------
// DISCAPACIDAD POR COMUNA
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'DISCAPACIDAD POR COMUNA', 0, 1, 'C');
$pdf->Ln(10);

// Preparar datos para la tabla
$tablaDiscapacidadComuna = array();
foreach ($discapacidadComuna as $row) {
    $tablaDiscapacidadComuna[] = array('Comuna ' . $row['comuna'], $row['discapacidad'], $row['cantidad'] . ' casos');
}

// Encabezado de la tabla
$header = array('Comuna', 'Discapacidad', 'Cantidad');
$pdf->agregarTabla($header, $tablaDiscapacidadComuna);

// Gráfico simulado
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Gráfico: Discapacidad por Comuna', 0, 1);
$pdf->SetFont('helvetica', '', 10);
$pdf->MultiCell(0, 10, '[Aquí iría un gráfico de barras que muestre la distribución de tipos de discapacidad por comuna]', 1, 'C');

// ---------------------------------------------------------
// SITUACIÓN DE RIESGO POR COMUNA
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'SITUACIÓN DE RIESGO POR COMUNA', 0, 1, 'C');
$pdf->Ln(10);

// Preparar datos para la tabla
$tablaRiesgoComuna = array();
foreach ($riesgoComuna as $row) {
    // Acortar texto largo para la tabla
    $situacion = $row['situacion_riesgo'];
    if (strlen($situacion) > 30) {
        $situacion = substr($situacion, 0, 30) . '...';
    }
    $tablaRiesgoComuna[] = array('Comuna ' . $row['comuna'], $situacion, $row['cantidad'] . ' casos');
}

// Encabezado de la tabla
$header = array('Comuna', 'Situación de Riesgo', 'Cantidad');
$pdf->agregarTabla($header, $tablaRiesgoComuna);

// Gráfico simulado
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Gráfico: Situación de Riesgo por Comuna', 0, 1);
$pdf->SetFont('helvetica', '', 10);
$pdf->MultiCell(0, 10, '[Aquí iría un gráfico de barras que muestre la distribución de situaciones de riesgo por comuna]', 1, 'C');

// ---------------------------------------------------------
// PRESUNTOS AUTORES POR COMUNA
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'PRESUNTOS AUTORES POR COMUNA', 0, 1, 'C');
$pdf->Ln(10);

// Preparar datos para la tabla
$tablaAutoresComuna = array();
foreach ($autoresComuna as $row) {
    // Acortar texto largo para la tabla
    $autores = $row['presuntos_autores'];
    if (strlen($autores) > 30) {
        $autores = substr($autores, 0, 30) . '...';
    }
    $tablaAutoresComuna[] = array('Comuna ' . $row['comuna'], $autores, $row['cantidad'] . ' casos');
}

// Encabezado de la tabla
$header = array('Comuna', 'Presuntos Autores', 'Cantidad');
$pdf->agregarTabla($header, $tablaAutoresComuna);

// Gráfico simulado
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Gráfico: Presuntos Autores por Comuna', 0, 1);
$pdf->SetFont('helvetica', '', 10);
$pdf->MultiCell(0, 10, '[Aquí iría un gráfico de barras que muestre la distribución de presuntos autores por comuna]', 1, 'C');

// ---------------------------------------------------------
// VÍCTIMA POR COMUNA
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'VÍCTIMA POR COMUNA', 0, 1, 'C');
$pdf->Ln(10);

// Preparar datos para la tabla
$tablaVictimaComuna = array();
foreach ($victimaComuna as $row) {
    $tablaVictimaComuna[] = array('Comuna ' . $row['comuna'], $row['victima'], $row['cantidad'] . ' casos');
}

// Encabezado de la tabla
$header = array('Comuna', 'Víctima', 'Cantidad');
$pdf->agregarTabla($header, $tablaVictimaComuna);

// Gráfico simulado
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Gráfico: Víctima por Comuna', 0, 1);
$pdf->SetFont('helvetica', '', 10);
$pdf->MultiCell(0, 10, '[Aquí iría un gráfico de barras que muestre la distribución de víctimas por comuna]', 1, 'C');

// ---------------------------------------------------------
// ORIENTACIÓN PSICOSOCIAL POR COMUNA
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'ORIENTACIÓN PSICOSOCIAL POR COMUNA', 0, 1, 'C');
$pdf->Ln(10);

// Preparar datos para la tabla
$tablaPsicosocialComuna = array();
foreach ($psicosocialComuna as $row) {
    $tablaPsicosocialComuna[] = array('Comuna ' . $row['comuna'], $row['orientacion_psicosocial'], $row['cantidad'] . ' casos');
}

// Encabezado de la tabla
$header = array('Comuna', 'Orientación Psicosocial', 'Cantidad');
$pdf->agregarTabla($header, $tablaPsicosocialComuna);

// Gráfico simulado
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Gráfico: Orientación Psicosocial por Comuna', 0, 1);
$pdf->SetFont('helvetica', '', 10);
$pdf->MultiCell(0, 10, '[Aquí iría un gráfico de barras que muestre la distribución de orientación psicosocial por comuna]', 1, 'C');

// ---------------------------------------------------------
// PÁGINA FINAL - AGRADECIMIENTOS
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'AGRADECIMIENTOS', 0, 1, 'C');
$pdf->Ln(20);

$pdf->SetFont('helvetica', '', 14);
$pdf->MultiCell(0, 10, 'Agradecemos la utilización del Sistema de Información de la Ruta Distrital de Atención, Prevención y Protección de Derechos Humanos.', 0, 'C');
$pdf->Ln(10);
$pdf->MultiCell(0, 10, 'Este sistema ha sido diseñado para facilitar el registro, seguimiento y análisis de casos, contribuyendo a la protección efectiva de los derechos humanos en nuestra ciudad.', 0, 'C');
$pdf->Ln(10);
$pdf->MultiCell(0, 10, 'Para cualquier consulta o sugerencia, por favor contacte a la Secretaría de Paz y Cultura Ciudadana de Cali.', 0, 'C');
$pdf->Ln(20);
$pdf->SetFont('helvetica', 'I', 12);
$pdf->Cell(0, 10, 'Fecha de generación del reporte: ' . date('d/m/Y H:i:s'), 0, 1, 'C');

// Firma digital en la última página
$firma_digital = 'firma_creador.jpg';
if (file_exists($firma_digital)) {
    $pdf->Image($firma_digital, 75, $pdf->GetY() + 10, 60, 0, 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
    $pdf->Ln(40);
    $pdf->SetFont('helvetica', 'I', 10);
    $pdf->Cell(0, 10, 'Firma digital del creador del reporte', 0, 1, 'C');
}

// ---------------------------------------------------------
// Cerrar y generar PDF
$pdf->Output('informe_analitica_ddhh.pdf', 'I');

// Cerrar conexión a la base de datos
$pdo = null;
?>