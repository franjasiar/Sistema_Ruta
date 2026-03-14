<?php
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
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Informe Casos Ruta Distrital de Atención Prevencion y Proteccion de DDHH </title>
<style>
body { font-family: Arial; background:#f0f8ff; color:#003366; margin:0; padding:0; }
header { background:#1e90ff; color:#fff; padding:15px; text-align:center; }
h1 { margin:0; font-size:24px; }
.container { max-width:1200px; margin:auto; padding:20px; }
.card { background:#fff; margin:20px 0; padding:15px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,50,0.1); }
.graficos { display:flex; gap:20px; flex-wrap:wrap; }
button { background:#1e90ff; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; margin:10px 0; }
button:hover { background:#4682b4; }
pre { white-space: pre-wrap; font-family: Arial; }
</style>
</head>
<body>
<header>
    <h1>Informe Analítico - Secretaría de Paz y Cultura Ciudadana</h1>
</header>
<div class="container">

    <!-- ✅ Botón para PDF -->
    <div style="text-align:center;">
        <form method="post" action="generar_pdf.php">
            <button type="submit">Descargar PDF</button>
        </form>
    </div>

    <!-- ✅ Resumen Ejecutivo -->
    <div class="card">
        <h2>Resumen Ejecutivo</h2>
        <p><pre><?php echo $resumen; ?></pre></p>
    </div>

    <!-- ✅ Análisis con gráficos -->
    <?php
    foreach($analisis as $vars){
        $tabla = tablaCruzada($data,$vars[0],$vars[1]);
        $texto = generarTexto($tabla,$vars[0],$vars[1]);
        $file_barras = "assets/graficos/{$vars[0]}_{$vars[1]}_barras.png";
        $file_torta = "assets/graficos/{$vars[0]}_{$vars[1]}_torta.png";
        graficoBarras($tabla,$file_barras);
        graficoTorta($tabla,$file_torta);

        echo "<div class='card'><h2>".ucwords("$vars[0] por $vars[1]")."</h2>";
        echo "<p><pre>$texto</pre></p>";
        echo "<div class='graficos'><img src='$file_barras' width='400'><img src='$file_torta' width='300'></div></div>";
    }
    ?>
</div>
</body>
</html>
