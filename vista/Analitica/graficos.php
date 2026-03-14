<?php
function graficoBarras($tabla, $outputFile){
    $width = 600;
    $height = 400;
    $image = imagecreatetruecolor($width, $height);

    $white = imagecolorallocate($image, 255, 255, 255);
    $blue  = imagecolorallocate($image, 0, 102, 204);
    $black = imagecolorallocate($image, 0, 0, 0);

    imagefilledrectangle($image, 0, 0, $width, $height, $white);

    $x = 50;
    $barWidth = 40;
    $maxHeight = 300;

    // Calcular valor máximo
    $maxValue = 0;
    foreach($tabla as $row){
        $valor = isset($row['total']) ? $row['total'] : 0;
        $maxValue = max($maxValue, $valor);
    }

    // Dibujar barras
    foreach($tabla as $row){
        $value = isset($row['total']) ? $row['total'] : 0;
        $categoria = isset($row['categoria']) ? $row['categoria'] : 'Sin dato';

        $barHeight = ($maxValue > 0) ? ($value / $maxValue) * $maxHeight : 0;
        $y1 = $height - 50;
        $y2 = $y1 - $barHeight;

        imagefilledrectangle($image, $x, $y2, $x + $barWidth, $y1, $blue);
        imagestringup($image, 3, $x+5, $height-5, utf8_decode($categoria), $black);
        imagestring($image, 3, $x, $y2-15, $value, $black);

        $x += 60;
    }

    $dir = dirname($outputFile);
    if(!is_dir($dir)){
        mkdir($dir, 0777, true);
    }

    imagepng($image, $outputFile);
    imagedestroy($image);
}
