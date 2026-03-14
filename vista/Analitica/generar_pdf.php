<?php
require('conexion.php');
require('../../../Sistema_Ruta/fpdf/fpdf.php');

// ✅ Verificar si hay imágenes en POST
$imagenes = isset($_POST['imagenes']) ? json_decode($_POST['imagenes'], true) : [];
if(empty($imagenes)){
    die("❌ No se recibieron imágenes para generar el PDF.");
}

// Variables
$variables_barra = ['fecha_recepcion','comuna'];
$variables_torta = ['estado_civil','grupo_etnico','discapacidad','presuntos_autores','presencia_en_territorio','remision_caso','entidad_remision','orientacion_psicosocial'];

class PDF extends FPDF {
    function Header(){
        $this->Image(__DIR__.'/LOGO_SPCC.png',10,8,30);
        $this->SetFont('Arial','B',14);
        $this->SetTextColor(0,102,204);
        $this->Cell(0,10,utf8_decode('Reporte General - Secretaría de Paz y Cultura de Cali'),0,1,'C');
        $this->Ln(3);
        $this->SetDrawColor(0,102,204);
        $this->Line(10,25,205,25);
        $this->Ln(2);
    }
    function Footer(){
        $this->SetY(-20);
        $this->Image(__DIR__.'/firma.png',10,250,20); 
        $this->SetFont('Arial','I',9);
        $this->SetTextColor(100,100,100);
        $this->Cell(0,10,utf8_decode('Sistema de Reportes - Generado automáticamente'),0,0,'C');
    }
}

function agregarVariable($pdf, $conn, $variable, $tipo, $imagenBase64){
    $pdf->AddPage();

    $pdf->SetFont('Arial','B',14);
    $pdf->SetTextColor(0,102,204);
    $pdf->Cell(0,10,utf8_decode("Variable: ".ucwords(str_replace('_',' ',$variable))),0,1,'C');
    $pdf->Ln(5);

    $imgData = base64_decode(str_replace('data:image/png;base64,','',$imagenBase64));
    $tmpImg = tempnam(sys_get_temp_dir(), 'chart_').'.png';
    file_put_contents($tmpImg, $imgData);
    $pdf->Image($tmpImg,30,40,150,90);
    unlink($tmpImg);
    $pdf->Ln(105);

    if($variable == 'fecha_recepcion'){
        $sql = "SELECT DATE_FORMAT(fecha_recepcion,'%Y-%m') as categoria, COUNT(*) as total FROM formulario GROUP BY categoria ORDER BY categoria";
    } else {
        $sql = "SELECT $variable as categoria, COUNT(*) as total FROM formulario GROUP BY $variable";
    }

    // ✅ Verificar si es PDO o MySQLi
    if($conn instanceof mysqli){
        $res = $conn->query($sql);
    } else {
        $res = $conn->query($sql); // Si es PDO, ajustar luego
    }

    $data = [];
    $total = 0;
    while($row = $res->fetch_assoc()){
        $cat = $row['categoria'] ?: 'Sin dato';
        $cant = (int)$row['total'];
        $data[] = ['categoria'=>$cat,'total'=>$cant];
        $total += $cant;
    }

    $pdf->SetFont('Arial','B',12);
    $pdf->SetFillColor(220,230,241);
    $pdf->Cell(120,10,'Categoría',1,0,'C',true);
    $pdf->Cell(50,10,($tipo=='pie'?'Porcentaje %':'Total'),1,1,'C',true);

    $pdf->SetFont('Arial','',11);
    foreach($data as $d){
        $pdf->Cell(120,8,utf8_decode($d['categoria']),1);
        if($tipo=='pie'){
            $porc = $total>0 ? round(($d['total']/$total)*100,2).'%' : '0%';
            $pdf->Cell(50,8,$porc,1,1,'C');
        } else {
            $pdf->Cell(50,8,$d['total'],1,1,'C');
        }
    }

    $pdf->Ln(5);
}

$pdf = new PDF('P','mm','Letter');

// ✅ Pasar conexión correcta
foreach($variables_barra as $var){
    agregarVariable($pdf,$conn,$var,'bar',$imagenes[$var]);
}
foreach($variables_torta as $var){
    agregarVariable($pdf,$conn,$var,'pie',$imagenes[$var]);
}

$pdf->Output('D','Reporte_General_Formulario.pdf');
