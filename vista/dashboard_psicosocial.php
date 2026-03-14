<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "root"; // Cambiar según tu configuración
$password = ""; // Cambiar según tu configuración
$dbname = "juridico";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener los datos
$sql = "SELECT `Fecha Atención`, `Profesional que Atiende`, `Medio de Atención`, `Comuna`, `Grupo Étnico`, `Género`, `Otro Género`, `Ámbito Liderazgo` FROM tbl_psicosocial";
$result = $conn->query($sql);

// Arrays para almacenar datos para gráficos
$comunas = [];
$generos = [];
$etnias = [];
$medios = [];
$liderazgos = [];
$profesionales = [];
$fechas = [];

// Variables para análisis
$totalAtenciones = 0;
$comunaMasAtendida = ['nombre' => '', 'count' => 0];
$generoMasComun = ['nombre' => '', 'count' => 0];
$etniaMasComun = ['nombre' => '', 'count' => 0];
$medioMasUtilizado = ['nombre' => '', 'count' => 0];
$liderazgoMasComun = ['nombre' => '', 'count' => 0];
$profesionalMasActivo = ['nombre' => '', 'count' => 0];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $totalAtenciones++;
        
        // Contar comunas
        if (!empty($row['Comuna'])) {
            $comuna = $row['Comuna'];
            if (isset($comunas[$comuna])) {
                $comunas[$comuna]++;
            } else {
                $comunas[$comuna] = 1;
            }
            
            if ($comunas[$comuna] > $comunaMasAtendida['count']) {
                $comunaMasAtendida = ['nombre' => $comuna, 'count' => $comunas[$comuna]];
            }
        }
        
        // Contar géneros
        $genero = !empty($row['Otro Género']) ? $row['Otro Género'] : $row['Género'];
        if (!empty($genero)) {
            if (isset($generos[$genero])) {
                $generos[$genero]++;
            } else {
                $generos[$genero] = 1;
            }
            
            if ($generos[$genero] > $generoMasComun['count']) {
                $generoMasComun = ['nombre' => $genero, 'count' => $generos[$genero]];
            }
        }
        
        // Contar etnias
        if (!empty($row['Grupo Étnico'])) {
            $etnia = $row['Grupo Étnico'];
            if (isset($etnias[$etnia])) {
                $etnias[$etnia]++;
            } else {
                $etnias[$etnia] = 1;
            }
            
            if ($etnias[$etnia] > $etniaMasComun['count']) {
                $etniaMasComun = ['nombre' => $etnia, 'count' => $etnias[$etnia]];
            }
        }
        
        // Contar medios de atención
        if (!empty($row['Medio de Atención'])) {
            $medio = $row['Medio de Atención'];
            if (isset($medios[$medio])) {
                $medios[$medio]++;
            } else {
                $medios[$medio] = 1;
            }
            
            if ($medios[$medio] > $medioMasUtilizado['count']) {
                $medioMasUtilizado = ['nombre' => $medio, 'count' => $medios[$medio]];
            }
        }
        
        // Contar ámbitos de liderazgo
        if (!empty($row['Ámbito Liderazgo'])) {
            $liderazgo = $row['Ámbito Liderazgo'];
            if (isset($liderazgos[$liderazgo])) {
                $liderazgos[$liderazgo]++;
            } else {
                $liderazgos[$liderazgo] = 1;
            }
            
            if ($liderazgos[$liderazgo] > $liderazgoMasComun['count']) {
                $liderazgoMasComun = ['nombre' => $liderazgo, 'count' => $liderazgos[$liderazgo]];
            }
        }
        
        // Contar profesionales
        if (!empty($row['Profesional que Atiende'])) {
            $profesional = $row['Profesional que Atiende'];
            if (isset($profesionales[$profesional])) {
                $profesionales[$profesional]++;
            } else {
                $profesionales[$profesional] = 1;
            }
            
            if ($profesionales[$profesional] > $profesionalMasActivo['count']) {
                $profesionalMasActivo = ['nombre' => $profesional, 'count' => $profesionales[$profesional]];
            }
        }
        
        // Procesar fechas para análisis temporal
        if (!empty($row['Fecha Atención'])) {
            $fechas[] = $row['Fecha Atención'];
        }
    }
}

// Calcular tendencia temporal (si hay suficientes datos)
$tendenciaTemporal = "Datos insuficientes para determinar tendencia";
if (count($fechas) > 5) {
    // Ordenar fechas
    usort($fechas, function($a, $b) {
        return strtotime($a) - strtotime($b);
    });
    
    // Determinar tendencia (creciente, decreciente o estable)
    $primeras = array_slice($fechas, 0, 3);
    $ultimas = array_slice($fechas, -3);
    
    $conteoPrimeras = count(array_filter($primeras, function($f) { return !empty($f); }));
    $conteoUltimas = count(array_filter($ultimas, function($f) { return !empty($f); }));
    
    if ($conteoUltimas > $conteoPrimeras * 1.5) {
        $tendenciaTemporal = "Tendencia creciente en atenciones";
    } elseif ($conteoUltimas * 1.5 < $conteoPrimeras) {
        $tendenciaTemporal = "Tendencia decreciente en atenciones";
    } else {
        $tendenciaTemporal = "Tendencia estable en atenciones";
    }
}

// Preparar datos para gráficos en formato JSON
$comunasData = [];
foreach ($comunas as $comuna => $count) {
    $comunasData[] = ['comuna' => $comuna, 'count' => $count];
}

$generosData = [];
foreach ($generos as $genero => $count) {
    $generosData[] = ['genero' => $genero, 'count' => $count];
}

$etniasData = [];
foreach ($etnias as $etnia => $count) {
    $etniasData[] = ['etnia' => $etnia, 'count' => $count];
}

$mediosData = [];
foreach ($medios as $medio => $count) {
    $mediosData[] = ['medio' => $medio, 'count' => $count];
}

$liderazgosData = [];
foreach ($liderazgos as $liderazgo => $count) {
    $liderazgosData[] = ['liderazgo' => $liderazgo, 'count' => $count];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Psicosocial</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- amCharts -->
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .dashboard-header {
            background: linear-gradient(135deg, #0062cc 0%, #0095ff 100%);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            border: none;
        }
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #eaeaea;
            font-weight: 600;
        }
        .chart-container {
            width: 100%;
            height: 300px;
        }
        .stats-card {
            text-align: center;
            padding: 20px;
        }
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #0062cc;
        }
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        .btn-export {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-export:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        .analisis-section {
            background-color: #f8f9fa;
            border-left: 4px solid #0062cc;
            padding: 15px;
            margin-bottom: 20px;
        }
        .analisis-title {
            font-weight: bold;
            color: #0062cc;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><i class="fas fa-chart-line me-3"></i>Dashboard Psicosocial</h1>
                    <p class="mb-0">Análisis de datos de atención psicosocial</p>
                </div>
                <div class="col-md-6 text-end">
                    <button class="btn-export" onclick="generatePDF()">
                        <i class="fas fa-file-pdf me-2"></i>Exportar a PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="stats-number"><?php echo $totalAtenciones; ?></div>
                    <div class="stats-label">Total de Atenciones</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="stats-number"><?php echo count($comunas); ?></div>
                    <div class="stats-label">Comunas Atendidas</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="stats-number"><?php echo count($generos); ?></div>
                    <div class="stats-label">Géneros</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="stats-number"><?php echo count($medios); ?></div>
                    <div class="stats-label">Medios de Atención</div>
                </div>
            </div>
        </div>

        <!-- Sección de análisis de resultados -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-chart-bar me-2"></i>Análisis de Resultados
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="analisis-section">
                                    <div class="analisis-title">Datos más frecuentes:</div>
                                    <ul>
                                        <li>Comuna más atendida: <strong><?php echo $comunaMasAtendida['nombre'] . ' (' . $comunaMasAtendida['count'] . ' atenciones)'; ?></strong></li>
                                        <li>Género más común: <strong><?php echo $generoMasComun['nombre'] . ' (' . $generoMasComun['count'] . ' atenciones)'; ?></strong></li>
                                        <li>Grupo étnico predominante: <strong><?php echo $etniaMasComun['nombre'] . ' (' . $etniaMasComun['count'] . ' atenciones)'; ?></strong></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="analisis-section">
                                    <div class="analisis-title">Tendencias:</div>
                                    <ul>
                                        <li>Medio de atención más utilizado: <strong><?php echo $medioMasUtilizado['nombre'] . ' (' . $medioMasUtilizado['count'] . ' atenciones)'; ?></strong></li>
                                        <li>Ámbito de liderazgo más común: <strong><?php echo $liderazgoMasComun['nombre'] . ' (' . $liderazgoMasComun['count'] . ' atenciones)'; ?></strong></li>
                                        <li>Patrón temporal: <strong><?php echo $tendenciaTemporal; ?></strong></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-map-marker-alt me-2"></i>Atenciones por Comuna
                    </div>
                    <div class="card-body">
                        <div id="comunas-chart" class="chart-container"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-venus-mars me-2"></i>Distribución por Género
                    </div>
                    <div class="card-body">
                        <div id="generos-chart" class="chart-container"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-globe-americas me-2"></i>Distribución Étnica
                    </div>
                    <div class="card-body">
                        <div id="etnias-chart" class="chart-container"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-headset me-2"></i>Medios de Atención
                    </div>
                    <div class="card-body">
                        <div id="medios-chart" class="chart-container"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-users me-2"></i>Ámbitos de Liderazgo
                    </div>
                    <div class="card-body">
                        <div id="liderazgos-chart" class="chart-container"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jsPDF y html2canvas para exportar a PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <script>
        // Datos para los gráficos
        const comunasData = <?php echo json_encode($comunasData); ?>;
        const generosData = <?php echo json_encode($generosData); ?>;
        const etniasData = <?php echo json_encode($etniasData); ?>;
        const mediosData = <?php echo json_encode($mediosData); ?>;
        const liderazgosData = <?php echo json_encode($liderazgosData); ?>;
        
        // Datos para el análisis en el PDF
        const analisisData = {
            totalAtenciones: <?php echo $totalAtenciones; ?>,
            comunaMasAtendida: <?php echo json_encode($comunaMasAtendida); ?>,
            generoMasComun: <?php echo json_encode($generoMasComun); ?>,
            etniaMasComun: <?php echo json_encode($etniaMasComun); ?>,
            medioMasUtilizado: <?php echo json_encode($medioMasUtilizado); ?>,
            liderazgoMasComun: <?php echo json_encode($liderazgoMasComun); ?>,
            profesionalMasActivo: <?php echo json_encode($profesionalMasActivo); ?>,
            tendenciaTemporal: "<?php echo $tendenciaTemporal; ?>",
            totalComunas: <?php echo count($comunas); ?>,
            totalGeneros: <?php echo count($generos); ?>,
            totalMedios: <?php echo count($medios); ?>
        };

        // Función para generar PDF
        function generatePDF() {
            // Usar html2canvas y jsPDF
            const { jsPDF } = window.jspdf;
            
            // Crear un nuevo documento PDF en orientación horizontal (landscape)
            const doc = new jsPDF('landscape', 'mm', 'letter');
            
            // Obtener la fecha actual para el informe
            const now = new Date();
            const dateStr = now.toLocaleDateString('es-ES', {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
            });
            
            // Título del informe
            doc.setFontSize(20);
            doc.setTextColor(40, 40, 40);
            doc.text('Informe de Dashboard Psicosocial', 140, 20, { align: 'center' });
            
            // Fecha del informe
            doc.setFontSize(12);
            doc.setTextColor(100, 100, 100);
            doc.text('Generado el: ' + dateStr, 140, 30, { align: 'center' });
            
            // Agregar análisis de resultados
            doc.setFontSize(16);
            doc.setTextColor(0, 98, 204);
            doc.text('Análisis de Resultados', 20, 45);
            
            doc.setFontSize(12);
            doc.setTextColor(0, 0, 0);
            
            // Datos más frecuentes
            doc.text('Datos más frecuentes:', 20, 55);
            doc.text('- Comuna más atendida: ' + analisisData.comunaMasAtendida.nombre + ' (' + analisisData.comunaMasAtendida.count + ' atenciones)', 25, 60);
            doc.text('- Género más común: ' + analisisData.generoMasComun.nombre + ' (' + analisisData.generoMasComun.count + ' atenciones)', 25, 65);
            doc.text('- Grupo étnico predominante: ' + analisisData.etniaMasComun.nombre + ' (' + analisisData.etniaMasComun.count + ' atenciones)', 25, 70);
            
            // Tendencias
            doc.text('Tendencias:', 20, 80);
            doc.text('- Medio de atención más utilizado: ' + analisisData.medioMasUtilizado.nombre + ' (' + analisisData.medioMasUtilizado.count + ' atenciones)', 25, 85);
            doc.text('- Ámbito de liderazgo más común: ' + analisisData.liderazgoMasComun.nombre + ' (' + analisisData.liderazgoMasComun.count + ' atenciones)', 25, 90);
            doc.text('- Patrón temporal: ' + analisisData.tendenciaTemporal, 25, 95);
            
            // Estadísticas generales
            doc.text('Estadísticas generales:', 20, 105);
            doc.text('- Total de atenciones: ' + analisisData.totalAtenciones, 25, 110);
            doc.text('- Comunas atendidas: ' + analisisData.totalComunas, 25, 115);
            doc.text('- Géneros identificados: ' + analisisData.totalGeneros, 25, 120);
            doc.text('- Medios de atención utilizados: ' + analisisData.totalMedios, 25, 125);
            
            // Capturar cada gráfico y agregarlo al PDF
            const charts = ['comunas-chart', 'generos-chart', 'etnias-chart', 'medios-chart', 'liderazgos-chart'];
            let yPosition = 135;
            
            // Función para capturar y agregar un gráfico al PDF
            function addChartToPDF(chartId, index) {
                html2canvas(document.getElementById(chartId)).then(canvas => {
                    const imgData = canvas.toDataURL('image/png');
                    
                    // Calcular dimensiones para mantener la relación de aspecto
                    const imgWidth = 250;
                    const imgHeight = canvas.height * imgWidth / canvas.width;
                    
                    // Agregar la imagen al PDF
                    doc.addImage(imgData, 'PNG', 20, yPosition, imgWidth, imgHeight);
                    
                    // Actualizar la posición Y para el próximo gráfico
                    yPosition += imgHeight + 10;
                    
                    // Si es el último gráfico, guardar el PDF
                    if (index === charts.length - 1) {
                        // Agregar número de página
                        const pageCount = doc.internal.getNumberOfPages();
                        for (let i = 1; i <= pageCount; i++) {
                            doc.setPage(i);
                            doc.setFontSize(10);
                            doc.setTextColor(150, 150, 150);
                            doc.text('Página ' + i + ' de ' + pageCount, 270, 200, null, null, 'right');
                        }
                        
                        doc.save('informe-psicosocial-' + new Date().toISOString().slice(0, 10) + '.pdf');
                    } else if (yPosition > 180) {
                        // Si nos quedamos sin espacio, agregar nueva página
                        doc.addPage();
                        yPosition = 20;
                    }
                });
            }
            
            // Procesar cada gráfico
            charts.forEach((chartId, index) => {
                addChartToPDF(chartId, index);
            });
        }

        // Inicializar gráficos cuando el DOM esté cargado
        document.addEventListener('DOMContentLoaded', function() {
            // Gráfico de barras para comunas
            am5.ready(function() {
                // Crear root element
                var root = am5.Root.new("comunas-chart");
                
                // Set themes
                root.setThemes([
                    am5themes_Animated.new(root)
                ]);
                
                // Create chart
                var chart = root.container.children.push(am5xy.XYChart.new(root, {
                    panX: false,
                    panY: false,
                    wheelX: "panX",
                    wheelY: "zoomX",
                    layout: root.verticalLayout,
                    paddingBottom: 40
                }));
                
                // Add scrollbar
                chart.set("scrollbarX", am5.Scrollbar.new(root, {
                    orientation: "horizontal"
                }));
                
                // Create axes
                var yRenderer = am5xy.AxisRendererY.new(root, {
                    minGridDistance: 20
                });
                
                var yAxis = chart.yAxes.push(am5xy.CategoryAxis.new(root, {
                    categoryField: "comuna",
                    renderer: yRenderer,
                    tooltip: am5.Tooltip.new(root, {})
                }));
                
                yRenderer.grid.template.set("location", 1);
                
                var xAxis = chart.xAxes.push(am5xy.ValueAxis.new(root, {
                    min: 0,
                    renderer: am5xy.AxisRendererX.new(root, {})
                }));
                
                // Add series
                var series = chart.series.push(am5xy.ColumnSeries.new(root, {
                    xAxis: xAxis,
                    yAxis: yAxis,
                    valueXField: "count",
                    categoryYField: "comuna",
                    tooltip: am5.Tooltip.new(root, {
                        pointerOrientation: "horizontal",
                        labelText: "{categoryY}: {valueX} atenciones"
                    })
                }));
                
                // Add bullet
                series.bullets.push(function() {
                    return am5.Bullet.new(root, {
                        sprite: am5.Label.new(root, {
                            text: "{valueX}",
                            fill: am5.color(0xffffff),
                            centerY: am5.p50,
                            centerX: am5.p50,
                            populateText: true
                        })
                    });
                });
                
                // Add legend
                var legend = chart.children.push(am5.Legend.new(root, {
                    centerX: am5.p50,
                    x: am5.p50,
                    marginTop: 40,
                    marginBottom: 40
                }));
                
                legend.data.setAll(series.dataItems);
                
                // Set data
                yAxis.data.setAll(comunasData);
                series.data.setAll(comunasData);
                
                // Make stuff animate on load
                series.appear(1000);
                chart.appear(1000, 100);
            });
            
            // Gráfico circular para géneros
            am5.ready(function() {
                var root = am5.Root.new("generos-chart");
                root.setThemes([am5themes_Animated.new(root)]);
                
                var chart = root.container.children.push(am5percent.PieChart.new(root, {
                    layout: root.verticalLayout
                }));
                
                var series = chart.series.push(am5percent.PieSeries.new(root, {
                    valueField: "count",
                    categoryField: "genero",
                    alignLabels: false,
                    tooltip: am5.Tooltip.new(root, {
                        labelText: "{category}: {value} atenciones ({valuePercentTotal.formatNumber('#.0')}%)"
                    })
                }));
                
                series.labels.template.set("visible", false);
                series.ticks.template.set("visible", false);
                
                var legend = chart.children.push(am5.Legend.new(root, {
                    centerX: am5.p50,
                    x: am5.p50,
                    layout: root.horizontalLayout
                }));
                
                legend.data.setAll(series.dataItems);
                
                series.data.setAll(generosData);
                
                series.appear(1000, 100);
            });
            
            // Gráfico circular para etnias
            am5.ready(function() {
                var root = am5.Root.new("etnias-chart");
                root.setThemes([am5themes_Animated.new(root)]);
                
                var chart = root.container.children.push(am5percent.PieChart.new(root, {
                    layout: root.verticalLayout
                }));
                
                var series = chart.series.push(am5percent.PieSeries.new(root, {
                    valueField: "count",
                    categoryField: "etnia",
                    alignLabels: false,
                    tooltip: am5.Tooltip.new(root, {
                        labelText: "{category}: {value} atenciones ({valuePercentTotal.formatNumber('#.0')}%)"
                    })
                }));
                
                series.labels.template.set("visible", false);
                series.ticks.template.set("visible", false);
                
                var legend = chart.children.push(am5.Legend.new(root, {
                    centerX: am5.p50,
                    x: am5.p50,
                    layout: root.horizontalLayout
                }));
                
                legend.data.setAll(series.dataItems);
                
                series.data.setAll(etniasData);
                
                series.appear(1000, 100);
            });
            
            // Gráfico circular para medios de atención
            am5.ready(function() {
                var root = am5.Root.new("medios-chart");
                root.setThemes([am5themes_Animated.new(root)]);
                
                var chart = root.container.children.push(am5percent.PieChart.new(root, {
                    layout: root.verticalLayout
                }));
                
                var series = chart.series.push(am5percent.PieSeries.new(root, {
                    valueField: "count",
                    categoryField: "medio",
                    alignLabels: false,
                    tooltip: am5.Tooltip.new(root, {
                        labelText: "{category}: {value} atenciones ({valuePercentTotal.formatNumber('#.0')}%)"
                    })
                }));
                
                series.labels.template.set("visible", false);
                series.ticks.template.set("visible", false);
                
                var legend = chart.children.push(am5.Legend.new(root, {
                    centerX: am5.p50,
                    x: am5.p50,
                    layout: root.horizontalLayout
                }));
                
                legend.data.setAll(series.dataItems);
                
                series.data.setAll(mediosData);
                
                series.appear(1000, 100);
            });
            
            // Gráfico de barras para ámbitos de liderazgo
            am5.ready(function() {
                var root = am5.Root.new("liderazgos-chart");
                root.setThemes([am5themes_Animated.new(root)]);
                
                var chart = root.container.children.push(am5xy.XYChart.new(root, {
                    panX: false,
                    panY: false,
                    wheelX: "panX",
                    wheelY: "zoomX",
                    layout: root.verticalLayout,
                    paddingBottom: 40
                }));
                
                chart.set("scrollbarX", am5.Scrollbar.new(root, {
                    orientation: "horizontal"
                }));
                
                var yRenderer = am5xy.AxisRendererY.new(root, {
                    minGridDistance: 20
                });
                
                var yAxis = chart.yAxes.push(am5xy.CategoryAxis.new(root, {
                    categoryField: "liderazgo",
                    renderer: yRenderer,
                    tooltip: am5.Tooltip.new(root, {})
                }));
                
                yRenderer.grid.template.set("location", 1);
                
                var xAxis = chart.xAxes.push(am5xy.ValueAxis.new(root, {
                    min: 0,
                    renderer: am5xy.AxisRendererX.new(root, {})
                }));
                
                var series = chart.series.push(am5xy.ColumnSeries.new(root, {
                    xAxis: xAxis,
                    yAxis: yAxis,
                    valueXField: "count",
                    categoryYField: "liderazgo",
                    tooltip: am5.Tooltip.new(root, {
                        pointerOrientation: "horizontal",
                        labelText: "{categoryY}: {valueX} atenciones"
                    })
                }));
                
                series.bullets.push(function() {
                    return am5.Bullet.new(root, {
                        sprite: am5.Label.new(root, {
                            text: "{valueX}",
                            fill: am5.color(0xffffff),
                            centerY: am5.p50,
                            centerX: am5.p50,
                            populateText: true
                        })
                    });
                });
                
                // Add legend
                var legend = chart.children.push(am5.Legend.new(root, {
                    centerX: am5.p50,
                    x: am5.p50,
                    marginTop: 40,
                    marginBottom: 40
                }));
                
                legend.data.setAll(series.dataItems);
                
                yAxis.data.setAll(liderazgosData);
                series.data.setAll(liderazgosData);
                
                series.appear(1000);
                chart.appear(1000, 100);
            });
        });
    </script>
</body>
</html>