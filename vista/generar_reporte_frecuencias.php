<?php
require('../fpdf/fpdf.php');

// Conexión a la base de datos
$mysqli = new mysqli("localhost", "root", "", "juridico");
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Variables a analizar
$variables = [
    "territorio", "comuna", "genero", "grupo_etnico", "discapacidad",
    "victima", "situacion_riesgo", "remision_caso", "entidad_remision", "orientacion_psicosocial"
];

// Crear directorio si no existe
if (!is_dir('charts')) {
    mkdir('charts', 0777, true);
}

// Función para generar gráfico de barras y circular
function generarGraficos($campo, $datos) {
    $archivo_barra = "charts/bar_$campo.png";
    $archivo_pie   = "charts/pie_$campo.png";

    // ==== GRÁFICO DE BARRAS ====
    $width = 600; $height = 400;
    $im = imagecreate($width, $height);
    $bg = imagecolorallocate($im, 255, 255, 255);
    $verde = imagecolorallocate($im, 39, 125, 245); 
    $black = imagecolorallocate($im, 0, 0, 0);

    $max = max($datos);
    $barWidth = ($width - 100) / count($datos);
    $x = 50;
    $yBase = $height - 40;

    imagerectangle($im, 40, 20, $width - 10, $yBase, $black);
   imagettftext($im, 12, 0, 100, 25, $black, __DIR__.'/fuentes/Roboto-Regular.ttf', strtoupper(str_replace("_", " ", $campo)));


    foreach ($datos as $label => $val) {
        $barHeight = ($val / $max) * ($height - 100);
        imagefilledrectangle($im, $x, $yBase - $barHeight, $x + $barWidth - 10, $yBase, $verde);
        imagettftext($im, 8, 90, $x + 5, $yBase + 10, $black, __DIR__.'/fuentes/Roboto-Regular.ttf', substr($label, 0, 10));
        imagestring($im, 2, $x + 2, $yBase - $barHeight - 15, $val, $black);
        $x += $barWidth;
    }

    imagepng($im, $archivo_barra);
    imagedestroy($im);

  // ---- GRAFICO DE TORTA CON PORCENTAJES ----
$img = imagecreate(380, 380);
$white = imagecolorallocate($img, 255, 255, 255);
$black = imagecolorallocate($img, 0, 0, 0);

// Paleta de colores pastel
$colors = [
    imagecolorallocate($img, 39, 125, 245), // rosado pastel
    imagecolorallocate($img, 113, 201, 95), // durazno
    imagecolorallocate($img, 255, 255, 186), // amarillo pastel
    imagecolorallocate($img, 186, 255, 201), // verde menta
    imagecolorallocate($img, 186, 225, 255), // celeste pastel
    imagecolorallocate($img, 210, 180, 222), // lila pastel
    imagecolorallocate($img, 255, 204, 229), // rosa claro
    imagecolorallocate($img, 204, 255, 229), // aqua
    imagecolorallocate($img, 255, 250, 205), // crema
    imagecolorallocate($img, 200, 200, 255), // lavanda
];

$total = array_sum($datos);
$start = 0;
$i = 0;
$centerX = 150;
$centerY = 150;
$radius = 80;

foreach ($datos as $label => $val) {
    $angle = ($val / $total) * 360;
    $end = $start + $angle;

    // Dibujar la porción
    imagefilledarc($img, $centerX, $centerY, 200, 200, $start, $end, $colors[$i % count($colors)], IMG_ARC_PIE);

    // Porcentaje y su posición
    $percent = round(($val / $total) * 100);
    $midAngle = deg2rad(($start + $end) / 2);
    $textX = $centerX + cos($midAngle) * ($radius * 0.6);
    $textY = $centerY + sin($midAngle) * ($radius * 0.6);
    //imagestring($img, 2, $textX - 8, $textY - 6, "$percent%", $black);
    imagettftext($img, 10, 0, $textX - 8, $textY + 5, $black, __DIR__.'/fuentes/Roboto-Regular.ttf', "$percent%");


    $start = $end;
    $i++;
}

// ---- LEYENDA CON PORCENTAJE ----
$y = 10;
$i = 0;
foreach ($datos as $label => $val) {
    $percent = round(($val / $total) * 100);
    $legendText = substr($label, 0, 15) . " ($val - $percent%)";

    imagefilledrectangle($img, 10, $y, 20, $y + 10, $colors[$i % count($colors)]);
    imagettftext($img, 9, 0, 25, $y + 10, $black, __DIR__.'/fuentes/Roboto-Regular.ttf', $legendText);

    $y += 15;
    $i++;
}


    imagepng($img, $archivo_pie);
    imagedestroy($img);

    return [$archivo_barra, $archivo_pie];
}


// ---- Consultar y preparar datos ----
$frecuencias = [];
foreach ($variables as $var) {
    $query = "SELECT `$var` AS valor, COUNT(*) AS frecuencia FROM formulario WHERE `$var` != '' GROUP BY `$var` ORDER BY frecuencia DESC LIMIT 10";
    $res = $mysqli->query($query);
    $temp = [];
    while ($row = $res->fetch_assoc()) {
        $temp[$row['valor']] = $row['frecuencia'];
    }
    $frecuencias[$var] = $temp;
}

// ---- PDF ----
class PDF extends FPDF {
    function Header() {
        $this->Image('LOGO_SPCC.png', 10, 10, 30);
        $this->SetFont('Arial', 'B', 14);
        $this->SetTextColor(0, 102, 204);
        //$pdf->Cell(0, 10, mb_convert_encoding('Secretaría de Paz y Cultura Ciudadana', 'ISO-8859-1', from_encoding: 'UTF-8'), 0,  1 );
        // $pdf->Cell(0, 10, mb_convert_encoding('Reporte de Variables con Tablas y Gráficos', 'ISO-8859-1', from_encoding: 'UTF-8'), 0,  1 );
        $this->Cell(0, 10, utf8_decode('Secretaría de Paz y Cultura Ciudadana'), 0, 1, 'C');
        $this->Cell(0, 10, utf8_decode('Reporte Casos Atendidos Ruta de Atención'), 0, 1, 'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(128);
        //$pdf->Cell(0, 10, mb_convert_encoding('Página ', 'ISO-8859-1', from_encoding: 'UTF-8'),$this->PageNo(), 0,  0, 'C' );
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo(), 0, 0, 'C');
    }

    function TablaFrecuencia($campo, $datos) {
        $this->SetFont('Arial', 'B', 12);
        $this->SetFillColor(200, 220, 255);
        //$pdf->Cell(0, 10, mb_convert_encoding("Tabla de Frecuencia: " . ucwords(str_replace("_", " ", $campo))), 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1,'L');
       $this->Cell(0, 10, utf8_decode("Tabla de Frecuencia: " . ucwords(str_replace("_", " ", $campo))), 0, 1, 'L');

        $this->SetFont('Arial', 'B', 10);
        $this->Cell(90, 8, 'Valor', 1, 0, 'C', true);
        $this->Cell(30, 8, 'Frecuencia', 1, 1, 'C', true);

        $this->SetFont('Arial', '', 10);
        foreach ($datos as $k => $v) {
            //$pdf->Cell(0, 90, mb_convert_encoding($k, 'ISO-8859-1', from_encoding: 'UTF-8'), 1 );
            $this->Cell(90, 8, utf8_decode($k), 1);
            $this->Cell(30, 8, $v, 1, 1);
        }
        $this->Ln(5);
    }

    function InsertarGraficos($titulo, $img_bar, $img_pie) {
    $this->AddPage();
    $this->SetFont('Arial', 'B', 12);

    $this->Cell(0, 10, utf8_decode("Gráficos: " . ucwords(str_replace("_", " ", $titulo))), 0, 1, 'L');
    $this->Ln(5);

    // Gráfico de barras (centrado horizontalmente)
    $y_bar = $this->GetY();
    $this->Image($img_bar, 25, $y_bar, 160);
    $this->SetY($y_bar + 90); // Altura estimada del gráfico de barras + espacio

    // Espacio adicional antes del gráfico circular
    $this->Ln(10);

    // Gráfico de torta (centrado horizontalmente)
    $y_pie = $this->GetY();
    $this->Image($img_pie, 55, $y_pie, 100);
    $this->SetY($y_pie + 70); // Altura estimada del gráfico circular
}

}

$pdf = new PDF();
$pdf->AddPage();



foreach ($frecuencias as $var => $datos) {
    $pdf->TablaFrecuencia($var, $datos); // Página actual
list($img_bar, $img_pie) = generarGraficos($var, $datos);
$pdf->InsertarGraficos($var, $img_bar, $img_pie); // Nueva página

}

$pdf->Output('I', 'Reporte_Con_Graficos_y_Tablas.pdf');
?>
