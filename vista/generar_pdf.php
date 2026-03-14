<?php
require_once __DIR__ . '/TCPDF-main/tcpdf.php';

// Recibir datos del formulario
$tab = $_POST['tab'];
$title = $_POST['title'];
$data = json_decode($_POST['data'], true);

// Crear nuevo documento PDF con orientación horizontal para mejor visualización de tablas
$pdf = new TCPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Establecer información del documento
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Secretaría de Paz y Cultura Ciudadana de Cali');
$pdf->SetTitle('Reporte Ejecutivo - ' . $title);
$pdf->SetSubject('Reporte de datos');

// Establecer márgenes
$pdf->SetMargins(20, 40, 20);
$pdf->SetHeaderMargin(15);
$pdf->SetFooterMargin(25);

// Establecer saltos de página automáticos
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Establecer factor de escala de imagen
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Configurar fuente por defecto
$pdf->SetFont('helvetica', '', 10);

// Agregar una página
$pdf->AddPage();

// ---------------------------------------------------------
// ENCABEZADO
// ---------------------------------------------------------

// Logo
$logo = 'logo_secretaria.jpg';
if (file_exists($logo)) {
    $pdf->Image($logo, 20, 15, 25, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
}

// Título de la institución
$pdf->SetFont('helvetica', 'B', 16);
$pdf->SetXY(50, 15);
$pdf->Cell(0, 10, 'SECRETARÍA DE PAZ Y CULTURA CIUDADANA DE CALI', 0, 1, 'L');

$pdf->SetFont('helvetica', '', 12);
$pdf->SetXY(50, 23);
$pdf->Cell(0, 10, 'Ruta Distrital de Atención, Prevención y Protección de DDHH', 0, 1, 'L');

// Línea separadora
$pdf->Line(20, 35, 270, 35);

// ---------------------------------------------------------
// TÍTULO DEL REPORTE
// ---------------------------------------------------------

$pdf->SetFont('helvetica', 'B', 18);
$pdf->SetY(45);
$pdf->Cell(0, 15, 'INFORME EJECUTIVO', 0, 1, 'C');

$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, $title, 0, 1, 'C');

$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 10, 'Fecha de generación: ' . date('d/m/Y H:i:s'), 0, 1, 'C');

// ---------------------------------------------------------
// RESUMEN EJECUTIVO
// ---------------------------------------------------------

$pdf->SetY(80);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetFillColor(240, 240, 240);
$pdf->Cell(0, 8, 'RESUMEN EJECUTIVO', 0, 1, 'L', true);
$pdf->Ln(2);

$pdf->SetFont('helvetica', '', 10);
$total_casos = array_sum(array_column($data, 'total'));

// Texto del resumen ejecutivo según el tipo de datos
switch($tab) {
    case 'tab1': // Comuna por Género
        $resumen = "Este informe presenta la distribución de casos por comuna y género, mostrando un total de $total_casos registros. El análisis permite identificar patrones demográficos en la afectación de derechos humanos en el distrito.";
        break;
    case 'tab2': // Grupo Étnico por Género
        $resumen = "El presente reporte ejecutivo detalla la distribución de casos por grupo étnico y género, con un total de $total_casos registros. Esta información es crucial para diseñar políticas públicas con enfoque diferencial.";
        break;
    case 'tab3': // Discapacidad por Comuna
        $resumen = "Análisis de la distribución de casos con discapacidad por comuna, totalizando $total_casos registros. Estos datos permiten identificar necesidades específicas de atención en el territorio.";
        break;
    case 'tab4': // Situación de Riesgo por Comuna
        $resumen = "Reporte de situaciones de riesgo por comuna, con un total de $total_casos registros. La información presentada es fundamental para la focalización de acciones preventivas.";
        break;
    case 'tab5': // Presuntos Autores por Comuna
        $resumen = "Distribución de presuntos autores de vulneraciones por comuna, totalizando $total_casos registros. Este análisis contribuye a la identificación de patrones delictivos en el territorio.";
        break;
    case 'tab6': // Víctima por Comuna
        $resumen = "Informe de distribución de víctimas por comuna, con $total_casos registros. Los datos presentados permiten orientar las acciones de protección y atención a víctimas.";
        break;
    case 'tab7': // Orientación Psicosocial por Comuna
        $resumen = "Reporte de orientación psicosocial proporcionada por comuna, totalizando $total_casos registros. Esta información es vital para evaluar la cobertura de los servicios de apoyo psicosocial.";
        break;
    default:
        $resumen = "Informe ejecutivo de los datos del sistema, con $total_casos registros. Los datos presentados permiten el análisis y la toma de decisiones informadas.";
}

$pdf->MultiCell(0, 8, $resumen, 0, 'J');
$pdf->Ln(8);

// ---------------------------------------------------------
// DATOS ESTADÍSTICOS DESTACADOS
// ---------------------------------------------------------

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 8, 'DATOS DESTACADOS', 0, 1, 'L', true);
$pdf->Ln(2);

$pdf->SetFont('helvetica', '', 10);

// Obtener datos destacados según el tipo de informe
switch($tab) {
    case 'tab1': // Comuna por Género
        $comunas = array_unique(array_column($data, 'comuna'));
        $pdf->Cell(0, 8, 'Número de comunas con registros: ' . count($comunas), 0, 1);
        
        // Encontrar la comuna con más casos
        $comuna_totales = [];
        foreach ($data as $row) {
            if (!isset($comuna_totales[$row['comuna']])) {
                $comuna_totales[$row['comuna']] = 0;
            }
            $comuna_totales[$row['comuna']] += $row['total'];
        }
        arsort($comuna_totales);
        $comuna_max = key($comuna_totales);
        $pdf->Cell(0, 8, 'Comuna con mayor número de casos: ' . $comuna_max . ' (' . $comuna_totales[$comuna_max] . ' casos)', 0, 1);
        break;
        
    case 'tab2': // Grupo Étnico por Género
        $grupos = array_unique(array_column($data, 'grupo_etnico'));
        $pdf->Cell(0, 8, 'Grupos étnicos identificados: ' . count($grupos), 0, 1);
        break;
        
    case 'tab3': // Discapacidad por Comuna
        $tipos_discapacidad = array_unique(array_column($data, 'discapacidad'));
        $pdf->Cell(0, 8, 'Tipos de discapacidad registrados: ' . count($tipos_discapacidad), 0, 1);
        break;
        
    default:
        $pdf->Cell(0, 8, 'Total de registros en el reporte: ' . $total_casos, 0, 1);
}

$pdf->Ln(8);

// ---------------------------------------------------------
// TABLA DE DATOS
// ---------------------------------------------------------

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 8, 'DETALLE DE DATOS', 0, 1, 'L', true);
$pdf->Ln(2);

// Determinar las columnas según el tipo de datos
switch($tab) {
    case 'tab1': // Comuna por Género
        $header = array('Comuna', 'Género', 'Cantidad', 'Porcentaje');
        $col_widths = array(70, 50, 40, 40);
        break;
    case 'tab2': // Grupo Étnico por Género
        $header = array('Grupo Étnico', 'Género', 'Cantidad', 'Porcentaje');
        $col_widths = array(70, 50, 40, 40);
        break;
    case 'tab3': // Discapacidad por Comuna
        $header = array('Comuna', 'Discapacidad', 'Cantidad', 'Porcentaje');
        $col_widths = array(70, 70, 40, 40);
        break;
    case 'tab4': // Situación de Riesgo por Comuna
        $header = array('Comuna', 'Situación de Riesgo', 'Cantidad', 'Porcentaje');
        $col_widths = array(60, 90, 40, 40);
        break;
    case 'tab5': // Presuntos Autores por Comuna
        $header = array('Comuna', 'Presuntos Autores', 'Cantidad', 'Porcentaje');
        $col_widths = array(60, 90, 40, 40);
        break;
    case 'tab6': // Víctima por Comuna
        $header = array('Comuna', 'Víctima', 'Cantidad', 'Porcentaje');
        $col_widths = array(70, 70, 40, 40);
        break;
    case 'tab7': // Orientación Psicosocial por Comuna
        $header = array('Comuna', 'Orientación Psicosocial', 'Cantidad', 'Porcentaje');
        $col_widths = array(60, 90, 40, 40);
        break;
    default:
        $header = array('Campo 1', 'Campo 2', 'Cantidad', 'Porcentaje');
        $col_widths = array(70, 70, 40, 40);
}

// Crear encabezado de la tabla
$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetFillColor(220, 220, 220);
for ($i = 0; $i < count($header); $i++) {
    $pdf->Cell($col_widths[$i], 8, $header[$i], 1, 0, 'C', true);
}
$pdf->Ln();

// Llenar la tabla con datos
$pdf->SetFont('helvetica', '', 9);
$fill = false;
$fill_color = array(240, 240, 240);

foreach ($data as $row) {
    // Alternar color de fondo para mejor legibilidad
    if ($fill) {
        $pdf->SetFillColor($fill_color[0], $fill_color[1], $fill_color[2]);
    } else {
        $pdf->SetFillColor(255, 255, 255);
    }
    
    // Calcular porcentaje
    $porcentaje = round(($row['total'] / $total_casos) * 100, 2) . '%';
    
    // Determinar qué campos mostrar según el tipo de datos
    switch($tab) {
        case 'tab1': // Comuna por Género
            $pdf->Cell($col_widths[0], 8, $row['comuna'], 1, 0, 'L', $fill);
            $pdf->Cell($col_widths[1], 8, $row['genero'], 1, 0, 'L', $fill);
            break;
        case 'tab2': // Grupo Étnico por Género
            $pdf->Cell($col_widths[0], 8, $row['grupo_etnico'], 1, 0, 'L', $fill);
            $pdf->Cell($col_widths[1], 8, $row['genero'], 1, 0, 'L', $fill);
            break;
        case 'tab3': // Discapacidad por Comuna
            $pdf->Cell($col_widths[0], 8, $row['comuna'], 1, 0, 'L', $fill);
            $pdf->Cell($col_widths[1], 8, $row['discapacidad'], 1, 0, 'L', $fill);
            break;
        case 'tab4': // Situación de Riesgo por Comuna
            $pdf->Cell($col_widths[0], 8, $row['comuna'], 1, 0, 'L', $fill);
            $pdf->Cell($col_widths[1], 8, $row['situacion_riesgo'], 1, 0, 'L', $fill);
            break;
        case 'tab5': // Presuntos Autores por Comuna
            $pdf->Cell($col_widths[0], 8, $row['comuna'], 1, 0, 'L', $fill);
            $pdf->Cell($col_widths[1], 8, $row['presuntos_autores'], 1, 0, 'L', $fill);
            break;
        case 'tab6': // Víctima por Comuna
            $pdf->Cell($col_widths[0], 8, $row['comuna'], 1, 0, 'L', $fill);
            $pdf->Cell($col_widths[1], 8, $row['victima'], 1, 0, 'L', $fill);
            break;
        case 'tab7': // Orientación Psicosocial por Comuna
            $pdf->Cell($col_widths[0], 8, $row['comuna'], 1, 0, 'L', $fill);
            $pdf->Cell($col_widths[1], 8, $row['orientacion_psicosocial'], 1, 0, 'L', $fill);
            break;
        default:
            $pdf->Cell($col_widths[0], 8, $row[0], 1, 0, 'L', $fill);
            $pdf->Cell($col_widths[1], 8, $row[1], 1, 0, 'L', $fill);
    }
    
    $pdf->Cell($col_widths[2], 8, $row['total'], 1, 0, 'C', $fill);
    $pdf->Cell($col_widths[3], 8, $porcentaje, 1, 0, 'C', $fill);
    $pdf->Ln();
    
    $fill = !$fill;
}

// ---------------------------------------------------------
// OBSERVACIONES FINALES
// ---------------------------------------------------------

// Verificar si necesitamos una nueva página para las observaciones
if ($pdf->GetY() > 180) {
    $pdf->AddPage();
}

$pdf->SetY($pdf->GetY() + 10);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 8, 'OBSERVACIONES', 0, 1, 'L', true);
$pdf->Ln(2);

$pdf->SetFont('helvetica', '', 10);
$observaciones = "Los datos presentados en este informe corresponden a los registros del Sistema de Información de la Ruta Distrital de Atención, Prevención y Protección de DDHH. Este reporte ha sido generado automáticamente y debe ser utilizado como herramienta de análisis para la toma de decisiones informadas en materia de derechos humanos.";

$pdf->MultiCell(0, 8, $observaciones, 0, 'J');

// ---------------------------------------------------------
// PIE DE PÁGINA PERSONALIZADO
// ---------------------------------------------------------

// Función para personalizar el pie de página

class MYPDF extends TCPDF {
    // Encabezado
    public function Header() {
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'Sistema de Información de la Ruta Distrital de Atención, Prevención y Protección de DDHH- Secretaría de Paz y Cultura Ciudadana', 0, 1, 'C');
    }

    // Pie de página
    public function Footer() {
        $this->SetY(-15); // Posición 15 mm desde abajo
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(
            0,
            10,
            'Página ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(),
            0,
            0,
            'C'
        );
    }
}

// ---------------------------------------------------------
// Cerrar y generar PDF
// ---------------------------------------------------------

$pdf->Output('reporte_ejecutivo_' . $tab . '.pdf', 'D');
?>