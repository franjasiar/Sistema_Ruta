<?php
// dashboard.php
// Dashboard interactivo para la tabla 'formulario' (base: juridico)
// Requisitos: PHP >=7.4, extensión mysqli activa.
// Coloca el logo en ./assets/logo-spcc.png

// ---------- CONFIG (ajusta según tu entorno) ----------
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';          // <- ajusta
$db_name = 'juridico'; // tal como en el SQL
$logo_path = 'assets/LOGO_SPCC.png';
// -------------------------------------------------------

header('Content-Type: text/html; charset=utf-8');

// Conexión DB
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_errno) {
    die("Error conectando a la base de datos: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");

// Helper: ejecutar query y devolver array asociativo
function fetch_assoc_all($mysqli, $sql) {
    $res = $mysqli->query($sql);
    if (!$res) {
        error_log("Error en consulta SQL: " . $mysqli->error);
        return [];
    }
    $out = [];
    while ($r = $res->fetch_assoc()) $out[] = $r;
    return $out;
}

// 1) Totales / tarjetas dinámicas
$total_sql = "SELECT COUNT(*) AS total_registros FROM formulario";
$total = fetch_assoc_all($mysqli, $total_sql)[0]['total_registros'] ?? 0;

// 2) Por género (normalizamos nulos)
$genero_sql = "
SELECT COALESCE(NULLIF(TRIM(genero), ''), 'Sin información') AS genero, COUNT(*) as count
FROM formulario
GROUP BY genero
ORDER BY count DESC
";
$genero_data = fetch_assoc_all($mysqli, $genero_sql);

// 3) Por comuna (comuna column), limit top 12
$comuna_sql = "
SELECT COALESCE(NULLIF(TRIM(comuna), ''), COALESCE(NULLIF(TRIM(municipio), ''), 'Sin información')) AS ubicacion, COUNT(*) as count
FROM formulario
GROUP BY ubicacion
ORDER BY count DESC
LIMIT 20
";
$comuna_data = fetch_assoc_all($mysqli, $comuna_sql);

// 4) Datos para el gráfico drill-down: comuna y género
$comuna_genero_sql = "
SELECT 
    COALESCE(NULLIF(TRIM(comuna), ''), COALESCE(NULLIF(TRIM(municipio), ''), 'Sin información')) AS comuna,
    COALESCE(NULLIF(TRIM(genero), ''), 'Sin información') AS genero,
    COUNT(*) as count
FROM formulario
GROUP BY comuna, genero
ORDER BY comuna, count DESC
";
$comuna_genero_data = fetch_assoc_all($mysqli, $comuna_genero_sql);

// 5) Tipo de materialización / medio usado
$medio_sql = "
SELECT COALESCE(NULLIF(TRIM(medio_usado), ''), 'Sin información') AS medio, COUNT(*) as count
FROM formulario
GROUP BY medio
ORDER BY count DESC
";
$medio_data = fetch_assoc_all($mysqli, $medio_sql);

// 6) Tendencia por fecha de recepción (últimos 18 meses)
$trend_sql = "
SELECT DATE_FORMAT(fecha_recepcion, '%Y-%m') AS periodo, COUNT(*) AS count
FROM formulario
WHERE fecha_recepcion IS NOT NULL AND fecha_recepcion NOT IN ('0000-00-00','')
GROUP BY periodo
ORDER BY periodo ASC
";
$trend_data = fetch_assoc_all($mysqli, $trend_sql);

// 7) Conteo por "remision_caso" (si se remite o no)
$remision_sql = "
SELECT COALESCE(NULLIF(TRIM(remision_caso), ''), 'Sin información') AS remision, COUNT(*) AS count
FROM formulario
GROUP BY remision
";
$remision_data = fetch_assoc_all($mysqli, $remision_sql);

// 8) Gráfico de torta por año de fecha_recepcion
$anio_recepcion_sql = "
SELECT 
    COALESCE(YEAR(fecha_recepcion), 'Sin información') AS anio, 
    COUNT(*) as count
FROM formulario 
WHERE fecha_recepcion IS NOT NULL AND fecha_recepcion NOT IN ('0000-00-00','')
GROUP BY anio
ORDER BY anio ASC
";
$anio_recepcion_data = fetch_assoc_all($mysqli, $anio_recepcion_sql);

// 9) Variables adicionales solicitadas - MEJORADO: Validación de datos vacíos
$variables = [
    'orientacion_psicosocial' => "SELECT COALESCE(NULLIF(TRIM(orientacion_psicosocial), ''), 'Sin información') AS valor, COUNT(*) as count FROM formulario GROUP BY valor ORDER BY count DESC",
    'entidad_remision' => "SELECT COALESCE(NULLIF(TRIM(entidad_remision), ''), 'Sin información') AS valor, COUNT(*) as count FROM formulario GROUP BY valor ORDER BY count DESC LIMIT 15",
    'presencia_en_territorio' => "SELECT COALESCE(NULLIF(TRIM(presencia_en_territorio), ''), 'Sin información') AS valor, COUNT(*) as count FROM formulario GROUP BY valor ORDER BY count DESC",
    'presuntos_autores' => "SELECT COALESCE(NULLIF(TRIM(presuntos_autores), ''), 'Sin información') AS valor, COUNT(*) as count FROM formulario GROUP BY valor HAVING COUNT(*) > 0 ORDER BY count DESC LIMIT 15",
    'situacion_riesgo' => "SELECT COALESCE(NULLIF(TRIM(situacion_riesgo), ''), 'Sin información') AS valor, COUNT(*) as count FROM formulario GROUP BY valor ORDER BY count DESC",
    'victima' => "SELECT COALESCE(NULLIF(TRIM(victima), ''), 'Sin información') AS valor, COUNT(*) as count FROM formulario GROUP BY valor ORDER BY count DESC",
    'discapacidad' => "SELECT COALESCE(NULLIF(TRIM(discapacidad), ''), 'Sin información') AS valor, COUNT(*) as count FROM formulario GROUP BY valor ORDER BY count DESC",
    'grupo_etnico' => "SELECT COALESCE(NULLIF(TRIM(grupo_etnico), ''), 'Sin información') AS valor, COUNT(*) as count FROM formulario GROUP BY valor ORDER BY count DESC",
];

// Obtener datos para cada variable con validación de datos vacíos
$variables_data = [];
foreach ($variables as $key => $sql) {
    $data = fetch_assoc_all($mysqli, $sql);
    
    // Filtrar datos vacíos o sin información relevante
    $filtered_data = array_filter($data, function($item) {
        return !empty($item['valor']) && 
               $item['valor'] !== 'Sin información' && 
               $item['valor'] !== '' && 
               intval($item['count']) > 0;
    });
    
    // Si después de filtrar no hay datos, mantener solo un elemento indicando que no hay datos
    if (empty($filtered_data)) {
        $variables_data[$key] = [['valor' => 'No hay datos disponibles', 'count' => 0]];
    } else {
        $variables_data[$key] = array_values($filtered_data);
    }
}

// 10) Función de análisis mejorada
function simple_analysis($mysqli, $variables_data) {
    // porcentaje mujeres vs hombres
    $sql = "SELECT
        SUM(CASE WHEN TRIM(genero) LIKE 'F%' THEN 1 ELSE 0 END) as female,
        SUM(CASE WHEN TRIM(genero) LIKE 'M%' THEN 1 ELSE 0 END) as male,
        SUM(CASE WHEN genero IS NULL OR TRIM(genero) = '' THEN 1 ELSE 0 END) as unknown,
        COUNT(*) as total
    FROM formulario";
    $r = fetch_assoc_all($mysqli, $sql)[0];
    $female = intval($r['female']); $male = intval($r['male']); $unknown = intval($r['unknown']); $total = intval($r['total']);
    $pf = $total ? round(100 * $female / $total, 1) : 0;
    $pm = $total ? round(100 * $male / $total, 1) : 0;
    $pu = $total ? round(100 * $unknown / $total, 1) : 0;

    // top 3 comunas
    $com = fetch_assoc_all($mysqli, "SELECT COALESCE(NULLIF(TRIM(comuna), ''), 'Sin información') AS comuna, COUNT(*) AS c FROM formulario GROUP BY comuna ORDER BY c DESC LIMIT 3");
    $top_comunas = array_map(function($x){ return $x['comuna'].' ('.$x['c'].')'; }, $com);
    
    // Análisis de variables adicionales mejorado
    $analysis_vars = [];
    foreach ($variables_data as $var_name => $data) {
        if (!empty($data) && $data[0]['valor'] !== 'No hay datos disponibles') {
            $max_val = $data[0]['valor'];
            $max_count = $data[0]['count'];
            $analysis_vars[$var_name] = [
                'max_val' => $max_val,
                'max_count' => $max_count,
                'total_categories' => count($data)
            ];
        } else {
            $analysis_vars[$var_name] = [
                'max_val' => 'Sin datos',
                'max_count' => 0,
                'total_categories' => 0
            ];
        }
    }

    return [
        'female_pct' => $pf,
        'male_pct' => $pm,
        'unknown_pct' => $pu,
        'top_comunas' => $top_comunas,
        'total' => $total,
        'variables' => $analysis_vars
    ];
}

$analysis = simple_analysis($mysqli, $variables_data);

// Cerrar conexión
$mysqli->close();

// Pasamos datos a JS
$js_genero = json_encode($genero_data, JSON_UNESCAPED_UNICODE);
$js_comuna = json_encode($comuna_data, JSON_UNESCAPED_UNICODE);
$js_comuna_genero = json_encode($comuna_genero_data, JSON_UNESCAPED_UNICODE);
$js_medio = json_encode($medio_data, JSON_UNESCAPED_UNICODE);
$js_trend = json_encode($trend_data, JSON_UNESCAPED_UNICODE);
$js_remision = json_encode($remision_data, JSON_UNESCAPED_UNICODE);
$js_anio_recepcion = json_encode($anio_recepcion_data, JSON_UNESCAPED_UNICODE);
$js_variables = json_encode($variables_data, JSON_UNESCAPED_UNICODE);
$js_analysis = json_encode($analysis, JSON_UNESCAPED_UNICODE);
$js_totals = json_encode(['total' => intval($total)], JSON_UNESCAPED_UNICODE);
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <title>Dashboard - Formulario (Secretaría Paz y Cultura Ciudadana)</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <!-- amCharts 5 -->
  <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
  <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
  <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
  <script src="https://cdn.amcharts.com/lib/5/radar.js"></script>
  <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
  <script src="https://cdn.amcharts.com/lib/5/plugins/exporting.js"></script>

  <!-- html2pdf (export report) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

  <style>
    :root{
      --accent1:#ff6b6b;
      --accent2:#4dabf7;
      --accent3:#ffd43b;
      --accent4:#51cf66;
      --card-bg: #dde8f2ff;
      --page-bg: #ffffffff;
      --muted: #6b7280;
      --empty-card: #f8f9fa;
    }
    body{font-family: Inter, Roboto, Arial, sans-serif;background:var(--page-bg);margin:0;padding:20px;color:#0f172a;}
    .header{display:flex;align-items:center;gap:16px;margin-bottom:18px;}
    .logo{height:72px;}
    h1{margin:0;font-size:20px;}
    .grid{display:grid;grid-template-columns:repeat(12,1fr);gap:12px;}
    .card{background:var(--card-bg);padding:12px;border-radius:10px;box-shadow:0 6px 18px rgba(15,23,42,0.06);}
    .card.empty{background:var(--empty-card);border:2px dashed #dee2e6;}
    .kpi{grid-column: span 3;}
    .chart{grid-column: span 6; min-height:360px;}
    .chart.small{grid-column: span 4; min-height:300px;}
    .chart.variable{grid-column: span 4; min-height:300px;}
    .wide{grid-column: span 12;}
    .kpi .value{font-size:28px;font-weight:700;}
    .kpi .label{color:var(--muted);font-size:13px;}
    .controls{display:flex;gap:8px;align-items:center;}
    button{padding:8px 12px;border-radius:8px;border:0;cursor:pointer;background:var(--accent2);color:white;}
    button.secondary{background:#6c757d;}
    .report{padding:16px;background:white;border-radius:10px;}
    .legend-inline{display:flex;gap:8px;flex-wrap:wrap;margin-top:6px;}
    .legend-item{display:flex;align-items:center;gap:6px;font-size:13px;color:var(--muted);}
    .swatch{width:14px;height:14px;border-radius:4px;}
    .tab-container {margin: 20px 0;}
    .tabs {display: flex; gap: 10px; margin-bottom: 15px;}
    .tab {padding: 10px 15px; background: #e9ecef; border-radius: 5px; cursor: pointer;}
    .tab.active {background: var(--accent2); color: white;}
    .tab-content {display: none;}
    .tab-content.active {display: block;}
    .analysis-grid {display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;}
    .analysis-item {padding: 10px; background: #f8f9fa; border-radius: 5px;}
    .analysis-item h4 {margin: 0 0 8px 0; font-size: 14px;}
    .analysis-item p {margin: 0; font-size: 13px;}
    .drilldown-controls {display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;}
    .drilldown-title {font-size: 16px; font-weight: bold;}
    .drilldown-back {background: var(--accent1); color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;}
    .drilldown-back:hover {background: #e55c5c;}
    .no-data-message {display: flex; align-items: center; justify-content: center; height: 100%; color: var(--muted); font-style: italic;}
  </style>
</head>
<body>
  <div class="header">
    <img src="<?php echo htmlentities($logo_path); ?>" alt="Logo SPCC" class="logo" onerror="this.style.display='none'">
    <div>
      <h1>Dashboard - Formulario (Secretaría de Paz y Cultura Ciudadana)</h1>
      <small style="color:var(--muted)">Visualización interactiva y generación de informe (exportable a PDF)</small>
    </div>
    <div style="margin-left:auto" class="controls">
      <button id="exportAllPdf">Exportar informe completo a PDF</button>
      <button id="downloadData" class="secondary" onclick="downloadCSV()">Exportar datos (CSV)</button>
    </div>
  </div>

  <div class="tab-container">
    <div class="tabs">
      <div class="tab active" data-tab="dashboard">Dashboard Principal</div>
      <div class="tab" data-tab="variables">Variables Detalladas</div>
      <div class="tab" data-tab="analysis">Análisis Completo</div>
    </div>
    
    <div class="tab-content active" id="dashboard-tab">
      <div class="grid">
        <!-- KPI Cards -->
        <div class="card kpi">
          <div class="label">Total registros</div>
          <div class="value" id="kpi_total"><?php echo intval($total); ?></div>
        </div>
        <div class="card kpi">
          <div class="label">Porcentaje mujeres</div>
          <div class="value" id="kpi_female"><?php echo $analysis['female_pct']; ?>%</div>
        </div>
        <div class="card kpi">
          <div class="label">Porcentaje hombres</div>
          <div class="value" id="kpi_male"><?php echo $analysis['male_pct']; ?>%</div>
        </div>
        <div class="card kpi">
          <div class="label">Sin información (género)</div>
          <div class="value" id="kpi_unknown"><?php echo $analysis['unknown_pct']; ?>%</div>
        </div>

        <!-- Charts -->
        <div class="card chart" id="chart_genero"><div style="width:100%;height:100%;" id="chartGeneroDiv"></div></div>
        <div class="card chart" id="chart_comuna_drilldown">
          <div class="drilldown-controls">
            <div class="drilldown-title" id="drilldownTitle">Distribución por Comuna</div>
            <button class="drilldown-back" id="drilldownBack" style="display:none;">← Volver a Comunas</button>
          </div>
          <div id="chartComunaDrilldownDiv" style="width:100%;height:320px"></div>
        </div>

        <div class="card chart small" id="chart_medio"><div id="chartMedioDiv" style="width:100%;height:100%"></div></div>
        <div class="card chart small" id="chart_trend"><div id="chartTrendDiv" style="width:100%;height:100%"></div></div>
        <div class="card chart small" id="chart_remision"><div id="chartRemisionDiv" style="width:100%;height:100%"></div></div>
        
        <!-- Nuevo gráfico de torta por año de fecha_recepcion -->
        <div class="card chart small" id="chart_anio_recepcion">
          <h3>Distribución por Año de Recepción</h3>
          <div id="chartAnioRecepcionDiv" style="width:100%;height:280px"></div>
        </div>
      </div>
    </div>
    
    <div class="tab-content" id="variables-tab">
      <div class="grid">
        <?php
        $variable_names = [
            'orientacion_psicosocial' => 'Orientación Psicosocial',
            'entidad_remision' => 'Entidad de Remisión',
            'presencia_en_territorio' => 'Presencia en Territorio',
            'presuntos_autores' => 'Presuntos Autores',
            'situacion_riesgo' => 'Situación de Riesgo',
            'victima' => 'Víctima',
            'discapacidad' => 'Discapacidad',
            'grupo_etnico' => 'Grupo Étnico'
        ];
        
        foreach ($variable_names as $key => $display_name) {
            $data = $variables_data[$key] ?? [];
            $hasData = !empty($data) && $data[0]['valor'] !== 'No hay datos disponibles' && intval($data[0]['count']) > 0;
            $cardClass = $hasData ? 'card chart variable' : 'card chart variable empty';
            
            echo '<div class="'.$cardClass.'" id="chart_'.$key.'">';
            echo '<h3>'.$display_name.'</h3>';
            if ($hasData) {
                echo '<div id="chart'.ucfirst($key).'Div" style="width:100%;height:280px"></div>';
            } else {
                echo '<div class="no-data-message">No hay datos disponibles para esta variable</div>';
            }
            echo '</div>';
        }
        ?>
      </div>
    </div>
    
    <div class="tab-content" id="analysis-tab">
      <div class="card wide">
        <h3 style="margin-top:0">Análisis Resumido (Generado Automáticamente)</h3>
        <div id="analysisText" class="report">
          <?php
            echo "<p><strong>Total registros:</strong> " . intval($analysis['total']) . "</p>";
            echo "<p><strong>Distribución por sexo:</strong> Mujeres {$analysis['female_pct']}%, Hombres {$analysis['male_pct']}%, Sin Info {$analysis['unknown_pct']}%.</p>";
            echo "<p><strong>Comunas con más registros:</strong> " . implode(', ', $analysis['top_comunas']) . ".</p>";
            
            // Agregar análisis de años al reporte
            if (!empty($anio_recepcion_data)) {
                echo "<p><strong>Distribución por años:</strong> ";
                $anios_info = [];
                foreach ($anio_recepcion_data as $anio_data) {
                    if ($anio_data['anio'] !== 'Sin información') {
                        $anios_info[] = "{$anio_data['anio']} ({$anio_data['count']} casos)";
                    }
                }
                echo implode(', ', $anios_info) . "</p>";
            }
            
            echo "<h4>Análisis por Variables:</h4>";
            echo "<div class='analysis-grid'>";
            
            foreach ($analysis['variables'] as $var_name => $var_data) {
                $display_name = $variable_names[$var_name] ?? ucfirst(str_replace('_', ' ', $var_name));
                echo "<div class='analysis-item'>";
                echo "<h4>$display_name</h4>";
                if ($var_data['max_val'] !== 'Sin datos' && $var_data['max_count'] > 0) {
                    echo "<p><strong>Valor más frecuente:</strong> {$var_data['max_val']} ({$var_data['max_count']} casos)</p>";
                    echo "<p><strong>Categorías totales:</strong> {$var_data['total_categories']}</p>";
                } else {
                    echo "<p><strong>Estado:</strong> No hay datos disponibles</p>";
                }
                echo "</div>";
            }
            
            echo "</div>";
            echo "<h4>Recomendaciones:</h4>";
            echo "<p>Revisar casos con 'Sin información' en campos críticos, priorizar intervenciones en las comunas con mayor concentración y confirmar remisiones a entidades externas. Considerar estrategias específicas para los grupos más vulnerables identificados en el análisis.</p>";
          ?>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Datos pasados desde PHP
    const generoData = <?php echo $js_genero; ?>;
    const comunaData = <?php echo $js_comuna; ?>;
    const comunaGeneroData = <?php echo $js_comuna_genero; ?>;
    const medioData = <?php echo $js_medio; ?>;
    const trendData = <?php echo $js_trend; ?>;
    const remisionData = <?php echo $js_remision; ?>;
    const anioRecepcionData = <?php echo $js_anio_recepcion; ?>;
    const variablesData = <?php echo $js_variables; ?>;
    const analysis = <?php echo $js_analysis; ?>;
    const totals = <?php echo $js_totals; ?>;

    // Util: paleta llamativa
    const palette = ["#0f0430ff","#06379aff","#ffd43b","#51cf66","#845ef7","#ff922b","#2b8a3e","#c2255c","#59bfffff","#6b6365ff"];

    // Función mejorada para crear gráficos de variables
    function createVariableChart(containerId, data, title) {
      // Verificar si hay datos válidos
      if (!data || data.length === 0 || data[0].valor === 'No hay datos disponibles' || parseInt(data[0].count) === 0) {
        const container = document.getElementById(containerId);
        if (container) {
          container.innerHTML = '<div class="no-data-message">No hay datos disponibles</div>';
        }
        return;
      }

      am5.ready(function() {
        var root = am5.Root.new(containerId);
        root.setThemes([am5themes_Animated.new(root)]);
        
        // Si hay muchos datos, usar gráfico de barras, si no, gráfico circular
        if (data.length > 8) {
          var chart = root.container.children.push(am5xy.XYChart.new(root, {
            panX: true, panY: true, wheelX: "panX", wheelY: "zoomX",
            layout: root.verticalLayout
          }));
          
          var yAxis = chart.yAxes.push(am5xy.CategoryAxis.new(root, {
            categoryField: "valor",
            renderer: am5xy.AxisRendererY.new(root, {})
          }));
          
          var xAxis = chart.xAxes.push(am5xy.ValueAxis.new(root, {
            renderer: am5xy.AxisRendererX.new(root, {})
          }));
          
          var series = chart.series.push(am5xy.ColumnSeries.new(root, {
            name: title,
            xAxis: xAxis,
            yAxis: yAxis,
            valueXField: "count",
            categoryYField: "valor",
            tooltip: am5.Tooltip.new(root, {
              labelText: "{categoryY}: {valueX}"
            })
          }));
          
          const chartData = data.map((r,i) => ({ 
            valor: r.valor, 
            count: parseInt(r.count), 
            color: palette[i % palette.length] 
          }));
          
          series.data.setAll(chartData);
          yAxis.data.setAll(chartData);
          
          series.columns.template.setAll({
            cornerRadiusTL: 6,
            cornerRadiusBR: 6,
            tooltipText: "{categoryY}: {valueX}"
          });
          
          series.columns.template.adapters.add("fill", (fill, target) => {
            return am5.color(chartData[target.dataItem.index].color);
          });
          
          chart.set("scrollbarX", am5.Scrollbar.new(root, {
            orientation: "horizontal"
          }));
        } else {
          var chart = root.container.children.push(am5percent.PieChart.new(root, {}));
          
          var series = chart.series.push(am5percent.PieSeries.new(root, {
            valueField: "count",
            categoryField: "valor",
            alignLabels: true
          }));
          
          const chartData = data.map((r,i) => ({ 
            valor: r.valor, 
            count: parseInt(r.count), 
            color: palette[i % palette.length] 
          }));
          
          series.data.setAll(chartData);
          series.slices.template.setAll({
            cornerRadius: 6,
            strokeWidth: 1,
            stroke: am5.color(0xffffff)
          });
          
          series.slices.template.adapters.add("fill", (fill, target) => {
            return am5.color(chartData[target.dataItem.index].color);
          });
          
          series.labels.template.setAll({
            text: "{category}: {value}",
            fontSize: 12
          });
        }
        
        // Exporting
        var exporting = am5plugins_exporting.Exporting.new(root, {
          filePrefix: title.toLowerCase().replace(/ /g, "_"),
          menu: am5plugins_exporting.ExportingMenu.new(root, {})
        });
      });
    }

    // --- Gráfico de Torta por Año de Recepción ---
    am5.ready(function() {
      // Verificar si hay datos para el gráfico de años
      if (!anioRecepcionData || anioRecepcionData.length === 0 || 
          (anioRecepcionData.length === 1 && anioRecepcionData[0].anio === 'Sin información')) {
        const container = document.getElementById("chartAnioRecepcionDiv");
        if (container) {
          container.innerHTML = '<div class="no-data-message">No hay datos disponibles por año</div>';
        }
        return;
      }

      var root = am5.Root.new("chartAnioRecepcionDiv");
      root.setThemes([am5themes_Animated.new(root)]);
      
      var chart = root.container.children.push(am5percent.PieChart.new(root, {}));
      
      var series = chart.series.push(am5percent.PieSeries.new(root, {
        valueField: "count",
        categoryField: "anio",
        alignLabels: true
      }));
      
      const chartData = anioRecepcionData.map((r,i) => ({ 
        anio: r.anio, 
        count: parseInt(r.count), 
        color: palette[i % palette.length] 
      }));
      
      series.data.setAll(chartData);
      series.slices.template.setAll({
        cornerRadius: 6,
        strokeWidth: 1,
        stroke: am5.color(0xffffff)
      });
      
      series.slices.template.adapters.add("fill", (fill, target) => {
        return am5.color(chartData[target.dataItem.index].color);
      });
      
      series.labels.template.setAll({
        text: "{category}: {value}",
        fontSize: 12
      });
      
      // Exporting
      var exporting = am5plugins_exporting.Exporting.new(root, {
        filePrefix: "anio_recepcion_chart",
        menu: am5plugins_exporting.ExportingMenu.new(root, {})
      });
    });

    // --- Gráfico Drill-Down para Comuna y Género ---
    function createComunaDrilldownChart() {
      am5.ready(function() {
        // Preparar datos para el drill-down
        const comunaMap = {};
        const generoMap = {};
        
        // Procesar datos para estructura de drill-down
        comunaGeneroData.forEach(item => {
          const comuna = item.comuna;
          const genero = item.genero;
          const count = parseInt(item.count);
          
          if (!comunaMap[comuna]) {
            comunaMap[comuna] = {
              comuna: comuna,
              children: [],
              total: 0
            };
          }
          
          comunaMap[comuna].children.push({
            genero: genero,
            count: count
          });
          
          comunaMap[comuna].total += count;
          
          if (!generoMap[genero]) {
            generoMap[genero] = {
              genero: genero,
              total: 0
            };
          }
          generoMap[genero].total += count;
        });
        
        // Convertir a arrays
        const comunaArray = Object.values(comunaMap);
        const generoArray = Object.values(generoMap);
        
        // Crear root y chart
        const root = am5.Root.new("chartComunaDrilldownDiv");
        root.setThemes([am5themes_Animated.new(root)]);
        
        const chart = root.container.children.push(am5xy.XYChart.new(root, {
          panX: false,
          panY: false,
          wheelX: "none",
          wheelY: "none",
          layout: root.verticalLayout
        }));
        
        // Configurar ejes
        const xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root, {
          categoryField: "category",
          renderer: am5xy.AxisRendererX.new(root, {
            minGridDistance: 30
          })
        }));
        
        const yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
          renderer: am5xy.AxisRendererY.new(root, {})
        }));
        
        // Crear series
        const series = chart.series.push(am5xy.ColumnSeries.new(root, {
          xAxis: xAxis,
          yAxis: yAxis,
          valueYField: "value",
          categoryXField: "category",
          tooltip: am5.Tooltip.new(root, {
            labelText: "{category}: {value}"
          })
        }));
        
        series.columns.template.setAll({
          cornerRadiusTL: 5,
          cornerRadiusTR: 5,
          strokeOpacity: 0
        });
        
        series.columns.template.adapters.add("fill", (fill, target) => {
          return am5.color(palette[target.dataItem.index % palette.length]);
        });
        
        // Estado del gráfico
        let currentLevel = "comunas";
        let currentComuna = null;
        
        // Función para mostrar datos de nivel superior (comunas)
        function showComunas() {
          currentLevel = "comunas";
          currentComuna = null;
          
          const data = comunaArray.map(item => ({
            category: item.comuna,
            value: item.total,
            children: item.children
          }));
          
          xAxis.data.setAll(data);
          series.data.setAll(data);
          
          document.getElementById("drilldownTitle").textContent = "Distribución por Comuna";
          document.getElementById("drilldownBack").style.display = "none";
        }
        
        // Función para mostrar datos de género para una comuna específica
        function showGeneroPorComuna(comunaName, comunaData) {
          currentLevel = "genero";
          currentComuna = comunaName;
          
          const data = comunaData.children.map(item => ({
            category: item.genero,
            value: item.count
          }));
          
          xAxis.data.setAll(data);
          series.data.setAll(data);
          
          document.getElementById("drilldownTitle").textContent = `Distribución por Género - ${comunaName}`;
          document.getElementById("drilldownBack").style.display = "block";
        }
        
        // Evento de clic en las columnas
        series.columns.template.events.on("click", (ev) => {
          const dataItem = ev.target.dataItem;
          if (currentLevel === "comunas") {
            const comunaName = dataItem.dataContext.category;
            const comunaData = comunaArray.find(item => item.comuna === comunaName);
            if (comunaData) {
              showGeneroPorComuna(comunaName, comunaData);
            }
          }
        });
        
        // Botón de regreso
        document.getElementById("drilldownBack").addEventListener("click", showComunas);
        
        // Inicializar con datos de comunas
        showComunas();
        
        // Exporting
        const exporting = am5plugins_exporting.Exporting.new(root, {
          filePrefix: "comuna_genero_drilldown",
          menu: am5plugins_exporting.ExportingMenu.new(root, {})
        });
      });
    }

    // --- amCharts: Chart 1 -> Género (Bar) ---
    am5.ready(function() {
      am5.useTheme(am5themes_Animated);
      var root = am5.Root.new("chartGeneroDiv");
      root.setThemes([am5themes_Animated.new(root)]);
      var chart = root.container.children.push(am5xy.XYChart.new(root, {
        panX: true, panY: true, wheelX: "panX", wheelY: "zoomX"
      }));
      var x = chart.xAxes.push(am5xy.CategoryAxis.new(root, { categoryField: "genero", renderer: am5xy.AxisRendererX.new(root, {}) }));
      var y = chart.yAxes.push(am5xy.ValueAxis.new(root, { renderer: am5xy.AxisRendererY.new(root, {}) }));
      var series = chart.series.push(am5xy.ColumnSeries.new(root, {
        name: "Registros",
        xAxis: x, yAxis: y,
        valueYField: "count",
        categoryXField: "genero",
        tooltip: am5.Tooltip.new(root, { labelText: "{categoryX}: {valueY}" })
      }));
      // preparar datos
      const gen = generoData.map((r,i)=>({ genero: r.genero, count: parseInt(r.count), color: palette[i % palette.length]}));
      series.data.setAll(gen);
      x.data.setAll(gen);
      series.columns.template.setAll({ tooltipText: "{genero}: {valueY}", cornerRadiusTL: 6, cornerRadiusTR: 6 });
      series.columns.template.adapters.add("fill", (fill, target) => am5.color(gen[target.dataItem.index].color));
      series.columns.template.adapters.add("stroke", () => am5.color(0x000000));
      chart.set("scrollbarX", am5.Scrollbar.new(root, { orientation: "horizontal" }));

      // Exporting (amCharts plugin)
      var exporting = am5plugins_exporting.Exporting.new(root, {
        filePrefix: "genero_chart",
        menu: am5plugins_exporting.ExportingMenu.new(root, {})
      });
    });

    // --- amCharts: Chart 3 -> Medio usado (Bar horizontal) ---
    am5.ready(function() {
      var root3 = am5.Root.new("chartMedioDiv");
      root3.setThemes([am5themes_Animated.new(root3)]);
      var chart = root3.container.children.push(am5xy.XYChart.new(root3, { layout: root3.verticalLayout }));
      var y = chart.yAxes.push(am5xy.CategoryAxis.new(root3, { categoryField: "medio", renderer: am5xy.AxisRendererY.new(root3, {}) }));
      var x = chart.xAxes.push(am5xy.ValueAxis.new(root3, { renderer: am5xy.AxisRendererX.new(root3, {}) }));
      var series = chart.series.push(am5xy.ColumnSeries.new(root3, {
        name: "Medios",
        valueXField: "count",
        categoryYField: "medio",
        tooltip: am5.Tooltip.new(root3, { labelText: "{categoryY}: {valueX}" })
      }));
      const md = medioData.map((r,i)=>({ medio: (r.medio||'Sin información'), count: parseInt(r.count), color: palette[i % palette.length]}));
      series.data.setAll(md);
      y.data.setAll(md);
      series.columns.template.setAll({ cornerRadiusTL: 6, cornerRadiusBR: 6 });
      series.columns.template.adapters.add("fill", (fill, target) => am5.color(md[target.dataItem.index].color));
      var exporting3 = am5plugins_exporting.Exporting.new(root3, {
        filePrefix: "medio_chart",
        menu: am5plugins_exporting.ExportingMenu.new(root3, {})
      });
    });

    // --- amCharts: Chart 4 -> Tendencia por periodo (line) ---
    am5.ready(function() {
      var root4 = am5.Root.new("chartTrendDiv");
      root4.setThemes([am5themes_Animated.new(root4)]);
      var chart = root4.container.children.push(am5xy.XYChart.new(root4, {}));
      var xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root4, { categoryField: "periodo", renderer: am5xy.AxisRendererX.new(root4, { minGridDistance: 30 }) }));
      var yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root4, { renderer: am5xy.AxisRendererY.new(root4, {}) }));
      var series = chart.series.push(am5xy.LineSeries.new(root4, {
        name: "Registros por mes",
        valueYField: "count",
        categoryXField: "periodo",
        tooltip: am5.Tooltip.new(root4, { labelText: "{categoryX}: {valueY}" })
      }));
      const tr = trendData.map(r => ({ periodo: r.periodo, count: parseInt(r.count) }));
      xAxis.data.setAll(tr);
      series.data.setAll(tr);
      series.strokes.template.setAll({ strokeWidth: 2 });
      var exporting4 = am5plugins_exporting.Exporting.new(root4, {
        filePrefix: "trend_chart",
        menu: am5plugins_exporting.ExportingMenu.new(root4, {})
      });
    });

    // --- amCharts: Chart 5 -> Remisión (Pie) ---
    am5.ready(function() {
      var root5 = am5.Root.new("chartRemisionDiv");
      root5.setThemes([am5themes_Animated.new(root5)]);
      var chart = root5.container.children.push(am5percent.PieChart.new(root5, {}));
      var series = chart.series.push(am5percent.PieSeries.new(root5, {
        valueField: "count",
        categoryField: "remision",
        alignLabels: true
      }));
      const rem = remisionData.map((r,i)=>({ remision: r.remision, count: parseInt(r.count), color: palette[i % palette.length]}));
      series.data.setAll(rem);
      series.slices.template.setAll({ cornerRadius: 6, strokeWidth: 1, stroke: am5.color(0xffffff) });
      series.slices.template.adapters.add("fill", (fill, target) => am5.color(rem[target.dataItem.index].color));

      var exporting5 = am5plugins_exporting.Exporting.new(root5, {
        filePrefix: "remision_chart",
        menu: am5plugins_exporting.ExportingMenu.new(root5, {})
      });
    });

    // Crear gráficos para todas las variables adicionales
    document.addEventListener('DOMContentLoaded', function() {
      // Crear gráfico drill-down para comuna y género
      createComunaDrilldownChart();
      
      // Crear gráficos para variables adicionales
      for (const [key, data] of Object.entries(variablesData)) {
        const containerId = "chart" + key.charAt(0).toUpperCase() + key.slice(1) + "Div";
        const title = key.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
        createVariableChart(containerId, data, title);
      }
      
      // Configurar pestañas
      const tabs = document.querySelectorAll('.tab');
      tabs.forEach(tab => {
        tab.addEventListener('click', function() {
          const tabId = this.getAttribute('data-tab');
          
          // Remover clase active de todas las pestañas y contenidos
          tabs.forEach(t => t.classList.remove('active'));
          document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
          });
          
          // Agregar clase active a la pestaña y contenido seleccionados
          this.classList.add('active');
          document.getElementById(tabId + '-tab').classList.add('active');
        });
      });
    });

    // --- Export reporte completo a PDF ---
    document.getElementById('exportAllPdf').addEventListener('click', function(){
      // Genera un HTML del informe (puedes personalizar)
      const element = document.createElement('div');
      element.style.padding = '20px';
      element.style.fontFamily = 'Arial, sans-serif';
      
      // Construir el contenido del análisis
      let analysisContent = '';
      for (const [varName, varData] of Object.entries(analysis.variables)) {
        const displayName = varName.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
        if (varData.max_val !== 'Sin datos' && varData.max_count > 0) {
          analysisContent += `<li><strong>${displayName}:</strong> ${varData.max_val} (${varData.max_count} casos, ${varData.total_categories} categorías)</li>`;
        } else {
          analysisContent += `<li><strong>${displayName}:</strong> No hay datos disponibles</li>`;
        }
      }
      
      // Agregar información de años al reporte PDF
      let aniosContent = '';
      if (anioRecepcionData && anioRecepcionData.length > 0) {
        anioRecepcionData.forEach(anio => {
          if (anio.anio !== 'Sin información') {
            aniosContent += `<li><strong>${anio.anio}:</strong> ${anio.count} casos</li>`;
          }
        });
      }
      
      element.innerHTML = `
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
          <img src="<?php echo $logo_path; ?>" style="height:64px" onerror="this.style.display='none'"/>
          <div>
            <h2>Informe - Formulario (Secretaría Paz y Cultura Ciudadana)</h2>
            <div>Generado: ${new Date().toLocaleString()}</div>
          </div>
        </div>
        <hr />
        <h3>Principales KPIs</h3>
        <ul>
          <li>Total registros: ${totals.total}</li>
          <li>Mujeres: ${analysis.female_pct}%</li>
          <li>Hombres: ${analysis.male_pct}%</li>
          <li>Sin info (género): ${analysis.unknown_pct}%</li>
        </ul>
        <h3>Top comunas</h3>
        <p>${(analysis.top_comunas && analysis.top_comunas.length? analysis.top_comunas.join(', ') : 'Sin datos')}</p>
        <h3>Distribución por Años</h3>
        <ul>
          ${aniosContent || '<li>No hay datos disponibles por año</li>'}
        </ul>
        <h3>Análisis por Variables</h3>
        <ul>
          ${analysisContent}
        </ul>
        <h3>Recomendaciones</h3>
        <p>Revisar casos con 'Sin información' en campos críticos, priorizar intervenciones en las comunas con mayor concentración y confirmar remisiones a entidades externas. Considerar estrategias específicas para los grupos más vulnerables identificados en el análisis.</p>
      `;
      // Opciones html2pdf
      var opt = {
        margin:       10,
        filename:     'Informe_Formulario.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
      };
      html2pdf().set(opt).from(element).save();
    });

    // Export data CSV (simple)
    function downloadCSV() {
      // We'll fetch via embedded datasets (could be replaced with AJAX endpoint)
      let rows = [];
      rows.push(['total_registros', totals.total]);
      rows.push([]);
      rows.push(['Género','Cantidad']);
      generoData.forEach(r => rows.push([r.genero, r.count]));
      rows.push([]);
      rows.push(['Ubicación','Cantidad']);
      comunaData.forEach(r => rows.push([r.ubicacion, r.count]));
      rows.push([]);
      rows.push(['Medio usado','Cantidad']);
      medioData.forEach(r => rows.push([r.medio, r.count]));
      rows.push([]);
      rows.push(['Remisión','Cantidad']);
      remisionData.forEach(r => rows.push([r.remision, r.count]));
      rows.push([]);
      rows.push(['Año Recepción','Cantidad']);
      anioRecepcionData.forEach(r => rows.push([r.anio, r.count]));
      
      // Agregar datos de variables adicionales
      for (const [varName, data] of Object.entries(variablesData)) {
        rows.push([]);
        rows.push([varName, 'Cantidad']);
        data.forEach(r => rows.push([r.valor, r.count]));
      }
      
      // Agregar datos de comuna y género para el drill-down
      rows.push([]);
      rows.push(['Comuna', 'Género', 'Cantidad']);
      comunaGeneroData.forEach(r => rows.push([r.comuna, r.genero, r.count]));
      
      let csv = rows.map(r => r.map(v => `"${(v||'').toString().replace(/"/g,'""')}"`).join(',')).join('\r\n');
      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const link = document.createElement('a');
      link.href = URL.createObjectURL(blob);
      link.setAttribute('download', 'formulario_export.csv');
      document.body.appendChild(link);
      link.click();
      link.remove();
    }
  </script>
</body>
</html>