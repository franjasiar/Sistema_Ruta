<?php
function asegurarseDirectorioExiste($path) {
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

function graficoBarras($tabla, $filename){
    $width = 600; $height = 400;
    $img = imagecreatetruecolor($width,$height);
    $bg = imagecolorallocate($img,240,248,255);
    $bar = imagecolorallocate($img,30,144,255);
    $text = imagecolorallocate($img,0,0,80);
    imagefill($img,0,0,$bg);
    $x=50; $max=0;
    foreach($tabla as $fila){ $max = max($max, array_sum($fila)); }
    foreach($tabla as $v1=>$cols){
        $valor = array_sum($cols);
        $h = ($valor/$max)*250;
        imagefilledrectangle($img,$x,$height-50-$h,$x+40,$height-50,$bar);
        imagestringup($img,3,$x,$height-10,$v1,$text);
        $x+=80;
    }

    asegurarseDirectorioExiste($filename);
    imagepng($img,$filename);
    imagedestroy($img);
}




function graficoTorta($tabla, $filename, $titulo = "Gráfico de Torta"){
    $width = 500; 
    $height = 500;
    $img = imagecreatetruecolor($width, $height);
    $bg = imagecolorallocate($img, 240, 248, 255);
    $textColor = imagecolorallocate($img, 0, 0, 80);
    imagefill($img, 0, 0, $bg);

    // Calcular total
    $total = 0;
    foreach($tabla as $fila){ 
        $total += array_sum($fila); 
    }

    $colors = [
        imagecolorallocate($img, 30,144,255),
        imagecolorallocate($img, 65,105,225),
        imagecolorallocate($img, 100,149,237),
        imagecolorallocate($img, 135,206,250),
        imagecolorallocate($img, 70,130,180),
        imagecolorallocate($img, 176,196,222)
    ];

    // Dibujar el título centrado arriba
    $titleFont = 5; 
    $titleWidth = imagefontwidth($titleFont) * strlen($titulo);
    $xTitle = ($width - $titleWidth) / 2;
    imagestring($img, $titleFont, $xTitle, 10, $titulo, $textColor);

    $start = 0;
    $i = 0;
    $centerX = $width/2;
    $centerY = $height/2 + 20; // bajar el centro para dejar espacio al título
    $radius = 150;

    foreach($tabla as $v1 => $cols){
        $valor = array_sum($cols);
        $porcentaje = ($valor/$total)*100;
        $end = $start + ($valor/$total)*360;
        $color = $colors[$i % count($colors)];

        // Dibujar la porción
        imagefilledarc($img, $centerX, $centerY, $radius*2, $radius*2, $start, $end, $color, IMG_ARC_PIE);

        // Calcular la posición para el texto del porcentaje
        $angle = deg2rad(($start + $end) / 2);
        $labelX = $centerX + cos($angle) * $radius * 0.6;
        $labelY = $centerY + sin($angle) * $radius * 0.6;

        $label = round($porcentaje, 1) . "%";
        imagestring($img, 3, $labelX - (imagefontwidth(3)*strlen($label))/2, $labelY - 7, $label, $textColor);

        $start = $end;
        $i++;
    }

    asegurarseDirectorioExiste($filename);
    imagepng($img, $filename);
    imagedestroy($img);
}

?>