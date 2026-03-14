<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "root"; // Cambiar si es necesario
$password = ""; // Cambiar si es necesario
$dbname = "juridico";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener el total de registros de formulario
$query_total_formulario = "SELECT COUNT(*) as total FROM formulario";
$result_total_formulario = $conn->query($query_total_formulario);
$total_formulario = $result_total_formulario->fetch_assoc()['total'];

// Consulta para obtener el total de registros de tbl_fuentes
$query_total_fuentes = "SELECT COUNT(*) as total FROM tbl_fuentes";
$result_total_fuentes = $conn->query($query_total_fuentes);
$total_fuentes = $result_total_fuentes->fetch_assoc()['total'];

// Sumar ambos totales
$total_registros = $total_formulario + $total_fuentes;

// Consultas para obtener datos para las gráficas

// 1. Comuna por Género
$query_comuna_genero = "SELECT comuna, genero, COUNT(*) as total FROM formulario WHERE comuna IS NOT NULL AND genero IS NOT NULL GROUP BY comuna, genero";
$result_comuna_genero = $conn->query($query_comuna_genero);
$data_comuna_genero = [];
while($row = $result_comuna_genero->fetch_assoc()) {
    $data_comuna_genero[] = $row;
}

// 2. Grupo Étnico por Género
$query_etnico_genero = "SELECT grupo_etnico, genero, COUNT(*) as total FROM formulario WHERE grupo_etnico IS NOT NULL AND grupo_etnico != 'NO' AND genero IS NOT NULL GROUP BY grupo_etnico, genero";
$result_etnico_genero = $conn->query($query_etnico_genero);
$data_etnico_genero = [];
while($row = $result_etnico_genero->fetch_assoc()) {
    $data_etnico_genero[] = $row;
}

// 3. Discapacidad por Comuna
$query_discapacidad_comuna = "SELECT comuna, discapacidad, COUNT(*) as total FROM formulario WHERE comuna IS NOT NULL AND discapacidad IS NOT NULL AND discapacidad != 'NO' GROUP BY comuna, discapacidad";
$result_discapacidad_comuna = $conn->query($query_discapacidad_comuna);
$data_discapacidad_comuna = [];
while($row = $result_discapacidad_comuna->fetch_assoc()) {
    $data_discapacidad_comuna[] = $row;
}

// 4. Situación de Riesgo por Comuna
$query_riesgo_comuna = "SELECT comuna, situacion_riesgo, COUNT(*) as total FROM formulario WHERE comuna IS NOT NULL AND situacion_riesgo IS NOT NULL GROUP BY comuna, situacion_riesgo";
$result_riesgo_comuna = $conn->query($query_riesgo_comuna);
$data_riesgo_comuna = [];
while($row = $result_riesgo_comuna->fetch_assoc()) {
    $data_riesgo_comuna[] = $row;
}

// 5. Presuntos Autores por Comuna
$query_autores_comuna = "SELECT comuna, presuntos_autores, COUNT(*) as total FROM formulario WHERE comuna IS NOT NULL AND presuntos_autores IS NOT NULL AND presuntos_autores != 'No se tiene conocimiento' GROUP BY comuna, presuntos_autores";
$result_autores_comuna = $conn->query($query_autores_comuna);
$data_autores_comuna = [];
while($row = $result_autores_comuna->fetch_assoc()) {
    $data_autores_comuna[] = $row;
}

// 6. Víctima por Comuna
$query_victima_comuna = "SELECT comuna, victima, COUNT(*) as total FROM formulario WHERE comuna IS NOT NULL AND victima IS NOT NULL AND victima != 'NO' GROUP BY comuna, victima";
$result_victima_comuna = $conn->query($query_victima_comuna);
$data_victima_comuna = [];
while($row = $result_victima_comuna->fetch_assoc()) {
    $data_victima_comuna[] = $row;
}

// 7. Orientación Psicosocial por Comuna
$query_psicosocial_comuna = "SELECT comuna, orientacion_psicosocial, COUNT(*) as total FROM formulario WHERE comuna IS NOT NULL AND orientacion_psicosocial IS NOT NULL AND orientacion_psicosocial != 'NO' GROUP BY comuna, orientacion_psicosocial";
$result_psicosocial_comuna = $conn->query($query_psicosocial_comuna);
$data_psicosocial_comuna = [];
while($row = $result_psicosocial_comuna->fetch_assoc()) {
    $data_psicosocial_comuna[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Correlación entre Variables</title>
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4cc9f0;
            --warning-color: #f72585;
            --gray-color: #6c757d;
            --light-gray: #e9ecef;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fb;
            color: var(--dark-color);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-content {
            flex: 1;
        }
        
        h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        
        .subtitle {
            margin-top: 5px;
            opacity: 0.9;
            font-size: 16px;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 3fr;
            gap: 20px;
        }
        
        .stats-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .stats-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .stats-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--gray-color);
        }
        
        .stats-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--light-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
        }
        
        .stats-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary-color);
            margin: 10px 0;
        }
        
        .stats-description {
            font-size: 14px;
            color: var(--gray-color);
        }
        
        .stats-highlight {
            color: var(--accent-color);
            font-weight: 600;
        }
        
        .chart-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .tabs {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 20px;
            background-color: white;
            border-radius: 10px;
            padding: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .tab-button {
            padding: 12px 20px;
            background-color: transparent;
            border: none;
            cursor: pointer;
            margin-right: 5px;
            border-radius: 8px;
            font-weight: 500;
            color: var(--gray-color);
            transition: all 0.3s ease;
        }
        
        .tab-button:hover {
            background-color: var(--light-gray);
        }
        
        .tab-button.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .tab-content {
            display: none;
            padding: 20px;
            border-radius: 10px;
            background-color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .tab-content.active {
            display: block;
        }
        
        .chart {
            width: 100%;
            height: 500px;
        }
        
        .download-btn {
            background-color: var(--success-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .download-btn:hover {
            background-color: #3aa5d8;
            transform: translateY(-2px);
        }
        
        @media (max-width: 992px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .tabs {
                overflow-x: auto;
                white-space: nowrap;
            }
            
            header {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <h1>Dashboard - Correlación entre Variables</h1>
                <div class="subtitle">Visualización de resultados entre la Correlación entre Variables</div>
            </div>
            
            
                                   
            
            <button class="download-btn" id="downloadPdf">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                    <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                </svg>
                Descargar PDF
            </button>

            
           






        </header>
        
        <div class="dashboard-grid">
            <div class="stats-sidebar">
                <div class="stats-card">
                    <div class="stats-header">
                        <div class="stats-title">TOTAL DE REGISTROS</div>
                        <div class="stats-icon">
                            <i>📊</i>
                        </div>
                    </div>
                    <div class="stats-value" id="total-value"><?php echo $total_registros; ?></div>
                    <div class="stats-description">
                        Total de Datos (Formulario + Fuentes)
                    </div>
                </div>
                
                <div class="stats-card">
                    <div class="stats-header">
                        <div class="stats-title">FILTRO ACTUAL</div>
                        <div class="stats-icon">
                            <i>🔍</i>
                        </div>
                    </div>
                    <div class="stats-value" id="filter-value">Todos los datos</div>
                    <div class="stats-description">
                        <span class="stats-highlight" id="filter-description">Mostrando todos los registros</span>
                    </div>
                </div>
                
                <div class="stats-card">
                    <div class="stats-header">
                        <div class="stats-title">INFORMACIÓN</div>
                        <div class="stats-icon">
                            <i>ℹ️</i>
                        </div>
                    </div>
                    <div class="stats-description">
                        Selecciona una pestaña para visualizar los datos específicos de cada categoría. 
                        El total de registros se actualizará según la selección.
                    </div>
                </div>
            </div>
            
            <div class="chart-main">
                <div class="tabs">
                    <button class="tab-button active" onclick="openTab(event, 'tab1')">Comuna por Género</button>
                    <button class="tab-button" onclick="openTab(event, 'tab2')">Grupo Étnico por Género</button>
                    <button class="tab-button" onclick="openTab(event, 'tab3')">Discapacidad por Comuna</button>
                    <button class="tab-button" onclick="openTab(event, 'tab4')">Situación de Riesgo</button>
                    <button class="tab-button" onclick="openTab(event, 'tab5')">Presuntos Autores</button>
                    <button class="tab-button" onclick="openTab(event, 'tab6')">Víctima por Comuna</button>
                    <button class="tab-button" onclick="openTab(event, 'tab7')">Orientación Psicosocial</button>
                    
                </div>
                
                <div id="tab1" class="tab-content active">
                    <div id="chart-comuna-genero" class="chart"></div>
                </div>
                
                <div id="tab2" class="tab-content">
                    <div id="chart-etnico-genero" class="chart"></div>
                </div>
                
                <div id="tab3" class="tab-content">
                    <div id="chart-discapacidad-comuna" class="chart"></div>
                </div>
                
                <div id="tab4" class="tab-content">
                    <div id="chart-riesgo-comuna" class="chart"></div>
                </div>
                
                <div id="tab5" class="tab-content">
                    <div id="chart-autores-comuna" class="chart"></div>
                </div>
                
                <div id="tab6" class="tab-content">
                    <div id="chart-victima-comuna" class="chart"></div>
                </div>
                
                <div id="tab7" class="tab-content">
                    <div id="chart-psicosocial-comuna" class="chart"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Datos desde PHP
        const dataComunaGenero = <?php echo json_encode($data_comuna_genero); ?>;
        const dataEtnicoGenero = <?php echo json_encode($data_etnico_genero); ?>;
        const dataDiscapacidadComuna = <?php echo json_encode($data_discapacidad_comuna); ?>;
        const dataRiesgoComuna = <?php echo json_encode($data_riesgo_comuna); ?>;
        const dataAutoresComuna = <?php echo json_encode($data_autores_comuna); ?>;
        const dataVictimaComuna = <?php echo json_encode($data_victima_comuna); ?>;
        const dataPsicosocialComuna = <?php echo json_encode($data_psicosocial_comuna); ?>;
        
        // Almacenar totales para cada pestaña
        const tabTotals = {
            'tab1': <?php echo array_sum(array_column($data_comuna_genero, 'total')); ?>,
            'tab2': <?php echo array_sum(array_column($data_etnico_genero, 'total')); ?>,
            'tab3': <?php echo array_sum(array_column($data_discapacidad_comuna, 'total')); ?>,
            'tab4': <?php echo array_sum(array_column($data_riesgo_comuna, 'total')); ?>,
            'tab5': <?php echo array_sum(array_column($data_autores_comuna, 'total')); ?>,
            'tab6': <?php echo array_sum(array_column($data_victima_comuna, 'total')); ?>,
            'tab7': <?php echo array_sum(array_column($data_psicosocial_comuna, 'total')); ?>
        };
        
        const tabTitles = {
            'tab1': 'Comuna por Género',
            'tab2': 'Grupo Étnico por Género',
            'tab3': 'Discapacidad por Comuna',
            'tab4': 'Situación de Riesgo por Comuna',
            'tab5': 'Presuntos Autores por Comuna',
            'tab6': 'Víctima por Comuna',
            'tab7': 'Orientación Psicosocial por Comuna'
        };

        // Variable para almacenar la pestaña actual
        let currentTab = 'tab1';

        // Función para cambiar entre pestañas
        function openTab(evt, tabName) {
            var i, tabcontent, tabbuttons;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tabbuttons = document.getElementsByClassName("tab-button");
            for (i = 0; i < tabbuttons.length; i++) {
                tabbuttons[i].className = tabbuttons[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
            
            // Actualizar la pestaña actual
            currentTab = tabName;
            
            // Actualizar la tarjeta de estadísticas
            updateStatsCard(tabName);
        }
        
        // Función para actualizar la tarjeta de estadísticas
        function updateStatsCard(tabId) {
            const totalValue = document.getElementById('total-value');
            const filterValue = document.getElementById('filter-value');
            const filterDescription = document.getElementById('filter-description');
            
            if (tabId === 'tab1') {
                totalValue.textContent = <?php echo $total_registros; ?>;
                filterValue.textContent = 'Todos los datos';
                filterDescription.textContent = 'Mostrando todos los registros';
            } else {
                totalValue.textContent = tabTotals[tabId];
                filterValue.textContent = tabTitles[tabId];
                filterDescription.textContent = `Filtrando por ${tabTitles[tabId].toLowerCase()}`;
            }
        }

        // Función para descargar el PDF
        document.getElementById('downloadPdf').addEventListener('click', function() {
            // Obtener el nombre de la pestaña actual
            const tabTitle = tabTitles[currentTab];
            
            // Crear un formulario para enviar los datos a un script PHP que genere el PDF
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'generar_pdf.php';
            
            // Añadir campo para el tipo de datos
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'tab';
            input.value = currentTab;
            form.appendChild(input);
            
            // Añadir campo para el título
            const titleInput = document.createElement('input');
            titleInput.type = 'hidden';
            titleInput.name = 'title';
            titleInput.value = tabTitle;
            form.appendChild(titleInput);
            
            // Añadir los datos según la pestaña seleccionada
            const dataInput = document.createElement('input');
            dataInput.type = 'hidden';
            dataInput.name = 'data';
            
            switch(currentTab) {
                case 'tab1':
                    dataInput.value = JSON.stringify(dataComunaGenero);
                    break;
                case 'tab2':
                    dataInput.value = JSON.stringify(dataEtnicoGenero);
                    break;
                case 'tab3':
                    dataInput.value = JSON.stringify(dataDiscapacidadComuna);
                    break;
                case 'tab4':
                    dataInput.value = JSON.stringify(dataRiesgoComuna);
                    break;
                case 'tab5':
                    dataInput.value = JSON.stringify(dataAutoresComuna);
                    break;
                case 'tab6':
                    dataInput.value = JSON.stringify(dataVictimaComuna);
                    break;
                case 'tab7':
                    dataInput.value = JSON.stringify(dataPsicosocialComuna);
                    break;
            }
            
            form.appendChild(dataInput);
            
            // Añadir el formulario al documento y enviarlo
            document.body.appendChild(form);
            form.submit();
        });

        // Función para procesar datos para gráficas de barras agrupadas
        function processDataForGroupedChart(data, categoryField, valueField, seriesField) {
            const categories = [...new Set(data.map(item => item[categoryField]))];
            const series = [...new Set(data.map(item => item[seriesField]))];
            
            const result = categories.map(category => {
                const item = { [categoryField]: category };
                series.forEach(s => {
                    const found = data.find(d => d[categoryField] === category && d[seriesField] === s);
                    item[s] = found ? parseInt(found.total) : 0;
                });
                return item;
            });
            
            return { data: result, series: series };
        }

        // Función para crear gráfica de barras agrupadas
        function createGroupedBarChart(containerId, data, categoryField, valueFields, title, xAxisTitle, yAxisTitle) {
            am5.ready(function() {
                const root = am5.Root.new(containerId);
                root.setThemes([am5themes_Animated.new(root)]);
                
                const chart = root.container.children.push(am5xy.XYChart.new(root, {
                    panX: true,
                    panY: true,
                    wheelX: "panX",
                    wheelY: "zoomX",
                    layout: root.verticalLayout
                }));
                
                // Add legend
                const legend = chart.children.push(am5.Legend.new(root, {
                    centerX: am5.p50,
                    x: am5.p50
                }));
                
                // Add cursor
                chart.set("cursor", am5xy.XYCursor.new(root, {
                    behavior: "zoomX"
                }));
                
                // Create axes
                const xRenderer = am5xy.AxisRendererX.new(root, {
                    minGridDistance: 30
                });
                
                const xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root, {
                    categoryField: categoryField,
                    renderer: xRenderer,
                    tooltip: am5.Tooltip.new(root, {})
                }));
                
                xRenderer.grid.template.setAll({
                    location: 1
                });
                
                xRenderer.labels.template.setAll({
                    rotation: -45,
                    centerY: am5.p50,
                    centerX: am5.p100,
                    paddingRight: 15
                });
                
                const yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
                    renderer: am5xy.AxisRendererY.new(root, {})
                }));
                
                // Add series
                valueFields.forEach((field, i) => {
                    const series = chart.series.push(am5xy.ColumnSeries.new(root, {
                        name: field,
                        xAxis: xAxis,
                        yAxis: yAxis,
                        valueYField: field,
                        categoryXField: categoryField,
                        tooltip: am5.Tooltip.new(root, {
                            pointerOrientation: "horizontal",
                            labelText: "{name}: {valueY}"
                        })
                    }));
                    
                    series.columns.template.setAll({
                        tooltipText: "{categoryX}: {name} {valueY}",
                        width: am5.percent(80),
                        tooltipY: 0
                    });
                    
                    series.data.setAll(data);
                    legend.data.push(series);
                });
                
                // Set data
                xAxis.data.setAll(data);
                
                // Add title
                chart.children.push(am5.Label.new(root, {
                    text: title,
                    fontSize: 20,
                    fontWeight: "500",
                    textAlign: "center",
                    x: am5.p50,
                    centerX: am5.p50,
                    paddingTop: 0,
                    paddingBottom: 20
                }));
                
                // Add axis titles
                xAxis.children.push(am5.Label.new(root, {
                    text: xAxisTitle,
                    fontWeight: "500",
                    fontSize: 14,
                    y: am5.p100,
                    centerX: am5.p50,
                    paddingTop: 10
                }));
                
                yAxis.children.push(am5.Label.new(root, {
                    rotation: -90,
                    text: yAxisTitle,
                    fontWeight: "500",
                    fontSize: 14,
                    y: am5.p50,
                    centerX: am5.p50
                }));
                
                // Make stuff animate on load
                chart.appear(1000, 100);
            });
        }

        // Procesar datos y crear gráficas cuando se cargue la página
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Comuna por Género
            const comunaGeneroData = processDataForGroupedChart(
                dataComunaGenero, 
                'comuna', 
                'total', 
                'genero'
            );
            createGroupedBarChart(
                'chart-comuna-genero', 
                comunaGeneroData.data, 
                'comuna', 
                comunaGeneroData.series, 
                'Distribución por Comuna y Género', 
                'Comuna', 
                'Cantidad'
            );

            // 2. Grupo Étnico por Género
            const etnicoGeneroData = processDataForGroupedChart(
                dataEtnicoGenero, 
                'grupo_etnico', 
                'total', 
                'genero'
            );
            createGroupedBarChart(
                'chart-etnico-genero', 
                etnicoGeneroData.data, 
                'grupo_etnico', 
                etnicoGeneroData.series, 
                'Distribución por Grupo Étnico y Género', 
                'Grupo Étnico', 
                'Cantidad'
            );

            // 3. Discapacidad por Comuna
            const discapacidadComunaData = processDataForGroupedChart(
                dataDiscapacidadComuna, 
                'comuna', 
                'total', 
                'discapacidad'
            );
            createGroupedBarChart(
                'chart-discapacidad-comuna', 
                discapacidadComunaData.data, 
                'comuna', 
                discapacidadComunaData.series, 
                'Distribución de Discapacidad por Comuna', 
                'Comuna', 
                'Cantidad'
            );

            // 4. Situación de Riesgo por Comuna
            const riesgoComunaData = processDataForGroupedChart(
                dataRiesgoComuna, 
                'comuna', 
                'total', 
                'situacion_riesgo'
            );
            createGroupedBarChart(
                'chart-riesgo-comuna', 
                riesgoComunaData.data, 
                'comuna', 
                riesgoComunaData.series, 
                'Distribución de Situación de Riesgo por Comuna', 
                'Comuna', 
                'Cantidad'
            );

            // 5. Presuntos Autores por Comuna
            const autoresComunaData = processDataForGroupedChart(
                dataAutoresComuna, 
                'comuna', 
                'total', 
                'presuntos_autores'
            );
            createGroupedBarChart(
                'chart-autores-comuna', 
                autoresComunaData.data, 
                'comuna', 
                autoresComunaData.series, 
                'Distribución de Presuntos Autores por Comuna', 
                'Comuna', 
                'Cantidad'
            );

            // 6. Víctima por Comuna
            const victimaComunaData = processDataForGroupedChart(
                dataVictimaComuna, 
                'comuna', 
                'total', 
                'victima'
            );
            createGroupedBarChart(
                'chart-victima-comuna', 
                victimaComunaData.data, 
                'comuna', 
                victimaComunaData.series, 
                'Distribución de Víctimas por Comuna', 
                'Comuna', 
                'Cantidad'
            );

            // 7. Orientación Psicosocial por Comuna
            const psicosocialComunaData = processDataForGroupedChart(
                dataPsicosocialComuna, 
                'comuna', 
                'total', 
                'orientacion_psicosocial'
            );
            createGroupedBarChart(
                'chart-psicosocial-comuna', 
                psicosocialComunaData.data, 
                'comuna', 
                psicosocialComunaData.series, 
                'Distribución de Orientación Psicosocial por Comuna', 
                'Comuna', 
                'Cantidad'
            );
        });
    </script>
</body>



        <center>
            <div class="btn-container">
                <a href="dashboard_psicosocial.php" class="btn btn-warning"secundary>Dashboard Psicosocial                
                                 </a> 
            <br>
            <br>

        </center>

            <center>
            <div class="btn-container">
                <a href="dash.php" class="btn btn-warning"secundary>Dashboard Júrídico                
                                 </a> 
            <br>
            <br>
           
             </center>

        
            
               
              
                <br>
              <center>
                <li 
                class="nav-item">
                <a href="infografica.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-filetype-pdf" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM1.6 11.85H0v3.999h.791v-1.342h.803q.43 0 .732-.173.305-.175.463-.474a1.4 1.4 0 0 0 .161-.677q0-.375-.158-.677a1.2 1.2 0 0 0-.46-.477q-.3-.18-.732-.179m.545 1.333a.8.8 0 0 1-.085.38.57.57 0 0 1-.238.241.8.8 0 0 1-.375.082H.788V12.48h.66q.327 0 .512.181.185.183.185.522m1.217-1.333v3.999h1.46q.602 0 .998-.237a1.45 1.45 0 0 0 .595-.689q.196-.45.196-1.084 0-.63-.196-1.075a1.43 1.43 0 0 0-.589-.68q-.396-.234-1.005-.234zm.791.645h.563q.371 0 .609.152a.9.9 0 0 1 .354.454q.118.302.118.753a2.3 2.3 0 0 1-.068.592 1.1 1.1 0 0 1-.196.422.8.8 0 0 1-.334.252 1.3 1.3 0 0 1-.483.082h-.563zm3.743 1.763v1.591h-.79V11.85h2.548v.653H7.896v1.117h1.606v.638z"/>
                    </svg>
                  <p>Informe Ejecutivo</p>
                </a>
              </li>
              </center>
              <center>
                <li 
                class="nav-item">
                <a href="mapa_de_calor.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-filetype-pdf" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM1.6 11.85H0v3.999h.791v-1.342h.803q.43 0 .732-.173.305-.175.463-.474a1.4 1.4 0 0 0 .161-.677q0-.375-.158-.677a1.2 1.2 0 0 0-.46-.477q-.3-.18-.732-.179m.545 1.333a.8.8 0 0 1-.085.38.57.57 0 0 1-.238.241.8.8 0 0 1-.375.082H.788V12.48h.66q.327 0 .512.181.185.183.185.522m1.217-1.333v3.999h1.46q.602 0 .998-.237a1.45 1.45 0 0 0 .595-.689q.196-.45.196-1.084 0-.63-.196-1.075a1.43 1.43 0 0 0-.589-.68q-.396-.234-1.005-.234zm.791.645h.563q.371 0 .609.152a.9.9 0 0 1 .354.454q.118.302.118.753a2.3 2.3 0 0 1-.068.592 1.1 1.1 0 0 1-.196.422.8.8 0 0 1-.334.252 1.3 1.3 0 0 1-.483.082h-.563zm3.743 1.763v1.591h-.79V11.85h2.548v.653H7.896v1.117h1.606v.638z"/>
                    </svg>
                  <p>Dashboard Interactivo</p>
                </a>
              </li>
              </center>

              <center>
                <li 
                class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>
</html>