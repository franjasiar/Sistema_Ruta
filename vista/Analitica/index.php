<?php
require('conexion.php');
require('funciones.php');
require(__DIR__.'/graficos.php');



$data = obtenerFormulario($pdo);

$analisis = [
    ['comuna','genero'],
    ['grupo_etnico','genero'],
    ['discapacidad','comuna'],
    ['situacion_riesgo','comuna'],
    ['presuntos_autores','comuna'],
    ['victima','comuna'],
    ['orientacion_psicosocial','comuna']
];

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Informe Analítico</title>
<style>
body { font-family: Arial; background:#f0f8ff; color:#003366; }
h1 { text-align:center; color:#0055aa; }
.card { background:#fff; margin:20px; padding:15px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,50,0.2); }
</style>
</head>
<body>
<h1>Informe Analítico - Secretaría de Paz y Cultura Ciudadana</h1>
<div style="text-align:center;">
    <form method="post" action="generar_pdf.php">
        <button type="submit">Descargar PDF</button>
    </form>
</div>

<?php
foreach($analisis as $vars){
    $tabla = tablaCruzada($data,$vars[0],$vars[1]);
    $texto = generarTexto($tabla,$vars[0],$vars[1]);
    $file = "assets/graficos/{$vars[0]}_{$vars[1]}.png";
    graficoBarras($tabla,$file);
    echo "<div class='card'><h2>".ucwords("$vars[0] por $vars[1]")."</h2>";
    echo "<p><pre>$texto</pre></p>";
    echo "<img src='$file' width='500'></div>";
}
?>

</body>
</html>
