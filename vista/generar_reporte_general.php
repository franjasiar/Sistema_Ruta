<?php
require('../fpdf/fpdf.php');
include 'db.php';

$imagenes = json_decode($_POST['imagenes'], true);

$variables_barra = ['fecha_recepcion', 'comuna'];
$variables_torta = ['estado_civil', 'grupo_etnico', 'discapacidad', 'presuntos_autores', 'presencia_en_territorio', 'remision_caso', 'entidad_remision', 'orientacion_psicosocial'];

class PDF extends FPDF {
    // Encabezado
    function Header() {
        // El encabezado solo se muestra a partir de la segunda página.
        if ($this->PageNo() > 1) {
            $this->SetFont('Arial', 'B', 14);
            $this->SetTextColor(0, 102, 204);
            $this->Cell(0, 10, utf8_decode('Reporte General - Secretaría de Paz y Cultura Ciudadana'), 0, 1, 'C');
            $this->Ln(5);
        }
    }

    // Pie de página
    function Footer() {
        $this->SetY(-20); // Posición a 20 mm del final
        $this->SetFont('Arial', 'I', 9);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(0, 10, utf8_decode('Sistema de Reportes - Generado automáticamente'), 0, 0, 'C');
        $this->SetY(-15);
        // Número de página
        $this->Cell(0, 10, utf8_decode('Página '.$this->PageNo().' de {nb}'), 0, 0, 'C');
    }
}

// Inicializar PDF
$pdf = new PDF('P', 'mm', 'Letter');
$pdf->AliasNbPages(); // Necesario para el conteo total de páginas

// ====== PORTADA ======
$pdf->AddPage();
// Insertar logo de la secretaría
$pdf->Image(__DIR__.'/LOGO_SPCC.png', 55, 40, 100); // Se ajusta el tamaño y la posición para que quede centrado y más visible
$pdf->Ln(120); // Espacio después del logo
$pdf->SetFont('Arial', 'B', 24);
$pdf->SetTextColor(0, 51, 102);
$pdf->Cell(0, 15, utf8_decode('REPORTE GENERAL'), 0, 1, 'C');
$pdf->SetFont('Arial', '', 16);
$pdf->Cell(0, 10, utf8_decode('Secretaría de Paz y Cultura Ciudadana'), 0, 1, 'C');
$pdf->Ln(20);
$pdf->SetFont('Arial', 'I', 12);
$pdf->Cell(0, 10, utf8_decode('Fecha de generación: '.date('d/m/Y')), 0, 1, 'C');


// ====== FUNCIÓN PARA AGREGAR VARIABLES ======
function agregarVariable($pdf, $conn, $variable, $imagenBase64){
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetTextColor(0, 102, 204);
    $pdf->Cell(0, 10, utf8_decode("Análisis: ".ucwords(str_replace('_',' ',$variable))), 0, 1, 'C');
    $pdf->Ln(5);

    // Insertar gráfico (se ajusta la posición para mejor visualización)
    $imgData = base64_decode(str_replace('data:image/png;base64,','',$imagenBase64));
    $tmpImg = tempnam(sys_get_temp_dir(), 'chart_').'.png';
    file_put_contents($tmpImg, $imgData);
    $pdf->Image($tmpImg, 30, 40, 150, 90);
    unlink($tmpImg);

    $pdf->Ln(100); // Espacio después del gráfico

    // Consulta de datos con porcentajes
    $sql = "SELECT $variable as categoria, COUNT(*) as total FROM formulario GROUP BY categoria";
    $res = $conn->query($sql);
    $totalGeneral = 0;
    $datos = [];
    while($row = $res->fetch_assoc()){
        $totalGeneral += $row['total'];
        $datos[] = $row;
    }

    $pdf->SetFont('Arial', '', 11);
    $pdf->Ln(5);
    foreach($datos as $row){
        $porcentaje = round(($row['total']/$totalGeneral)*100, 2);
        $pdf->Cell(0, 8, utf8_decode($row['categoria'].": ".$row['total']." (".$porcentaje."%)"), 0, 1, 'C');
    }
}

// ====== GENERAR PDF ======
// Generar gráficos de barra
foreach($variables_barra as $v){
    agregarVariable($pdf, $conn, $v, $imagenes[$v]);
}
// Generar gráficos de torta
foreach($variables_torta as $v){
    agregarVariable($pdf, $conn, $v, $imagenes[$v]);
}

$pdf->Output('I', 'Reporte_General.pdf');
?>