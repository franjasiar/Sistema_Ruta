<?php
require('../../../Sistema_Ruta/fpdf/fpdf.php');
require('conexion.php');
require('funciones.php');
require('graficos.php');

$data = obtenerFormulario($pdo);
$resumen = generarResumenEjecutivo($data);

$analisis = [
    ['comuna','genero'],
    ['grupo_etnico','genero'],
    ['discapacidad','comuna'],
    ['situacion_riesgo','comuna'],
    ['presuntos_autores','comuna'],
    ['victima','comuna'],
    ['orientacion_psicosocial','comuna']
];

class PDF extends FPDF {
    /* ✅ Portada personalizada */
    function portada($logo){
        $this->AddPage();
        $this->SetFillColor(224,240,255);
        $this->Rect(0,0,210,297,'F');
        if(file_exists($logo)){
            $this->Image($logo,60,40,90);
        }
        $this->Ln(120);
        $this->SetFont('Arial','B',20);
        $this->SetTextColor(0,70,140);
        $this->Cell(0,10,utf8_decode('Informe Analitica de resultados de Casos Ruta Distrital'),0,1,'C');
        $this->Cell(0,10,utf8_decode('de Atención, Prevención y Protección de DDHH'),0,1,'C');
        $this->SetFont('Arial','B',16);
        $this->Cell(0,10,utf8_decode('Secretaría de Paz y Cultura Ciudadana de Cali'),0,1,'C');
        $this->Ln(20);
        $this->SetFont('Arial','I',12);
        $this->Cell(0,10,'Generado el '.date('d/m/Y'),0,1,'C');
    }

    function Header(){
        if($this->PageNo()>1){
            if(file_exists('LOGO_SPCC.png')){
                $this->Image('LOGO_SPCC.png',10,8,25);
            }
            $this->SetFont('Arial','B',14);
            $this->SetTextColor(0,85,170);
            $this->Cell(0,10,utf8_decode('Informe Analitica de resultados de Casos Ruta Distrital'),0,1,'C');
            $this->Cell(0,10,utf8_decode('de Atención, Prevención y Protección de DDHH'),0,1,'C');
            $this->Ln(3);
        }
    }

    function Footer(){
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->SetTextColor(100,100,100);
        $this->Cell(0,10,'Generado automáticamente Sistema de Información- Pag '.$this->PageNo(),0,0,'C');
    }
}

$pdf = new PDF();

/* ✅ Portada */
$pdf->portada('LOGO_SPCC.png');

/* ✅ Resumen Ejecutivo */
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->SetTextColor(0,70,140);
$pdf->Cell(0,10,'Resumen Ejecutivo',0,1,'C');
$pdf->Ln(5);
$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->MultiCell(0,8,utf8_decode($resumen));
$pdf->Ln(10);

/* ✅ Correlaciones con gráficos */
foreach($analisis as $vars){
    $tabla = tablaCruzada($data,$vars[0],$vars[1]);
    $texto = generarTexto($tabla,$vars[0],$vars[1]);

    $file_barras = "assets/graficos/{$vars[0]}_{$vars[1]}_barras.png";
    $file_torta = "assets/graficos/{$vars[0]}_{$vars[1]}_torta.png";
    graficoBarras($tabla,$file_barras);
    graficoTorta($tabla,$file_torta);

    $pdf->AddPage();
    $pdf->SetFont('Arial','B',14);
    $pdf->SetTextColor(0,85,170);
    $pdf->Cell(0,10,ucwords("$vars[0] por $vars[1]"),0,1);
    $pdf->SetFont('Arial','',11);
    $pdf->SetTextColor(0,0,0);
    $pdf->MultiCell(0,6,utf8_decode($texto));

    $y = $pdf->GetY()+5;
    $pdf->Image($file_barras,20,$y,80);
    $pdf->Image($file_torta,120,$y,70);
}

$pdf->Output('I','Informe_Ruta_Distrital_Sistema_Informacion.pdf');
?>