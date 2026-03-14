<?php
// Configuración de la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "juridico";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener datos de la tabla formulario
$sql = "SELECT fecha_del_hecho, fecha_recepcion, comuna, situacion_riesgo, orientacion_psicosocial, presuntos_autores, discapacidad FROM formulario";
$result = $conn->query($sql);

$datos = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $datos[] = $row;
    }
}

$conn->close();

// Función para formatear nombres de variables
function formatearVariable($variable) {
    $nombres = [
        'fecha_del_hecho' => 'FECHA DEL HECHO',
        'fecha_recepcion' => 'FECHA DE RECEPCIÓN',
        'comuna' => 'COMUNA',
        'situacion_riesgo' => 'SITUACIÓN DE RIESGO',
        'orientacion_psicosocial' => 'ORIENTACIÓN PSICOSOCIAL',
        'presuntos_autores' => 'PRESUNTOS AUTORES',
        'discapacidad' => 'DISCAPACIDAD'
    ];
    
    return $nombres[$variable] ?? strtoupper(str_replace('_', ' ', $variable));
}

// Función para obtener descripciones de variables
function obtenerDescripcion($variable) {
    $descripciones = [
        'fecha_del_hecho' => 'Fecha en que ocurrió el hecho reportado',
        'fecha_recepcion' => 'Fecha en que se recibió el caso en el sistema',
        'comuna' => 'División territorial donde ocurrió el hecho',
        'situacion_riesgo' => 'Tipo de situación de riesgo identificada',
        'orientacion_psicosocial' => 'Indica si se proporcionó orientación psicosocial',
        'presuntos_autores' => 'Grupos o individuos señalados como responsables',
        'discapacidad' => 'Presencia de condiciones de discapacidad'
    ];
    
    return $descripciones[$variable] ?? 'Variable del sistema de casos jurídicos';
}

// Obtener valores únicos para comuna y presuntos_autores
$comunasUnicas = array_unique(array_column($datos, 'comuna'));
$autoresUnicos = array_unique(array_column($datos, 'presuntos_autores'));

// Filtrar valores válidos
$comunasUnicas = array_filter($comunasUnicas, function($valor) {
    return $valor && $valor !== 'N/A' && $valor !== 'NO APORTA' && $valor !== 'Sin Información';
});

$autoresUnicos = array_filter($autoresUnicos, function($valor) {
    return $valor && $valor !== 'N/A' && $valor !== 'NO APORTA' && $valor !== 'Sin Información' && $valor !== 'No se tiene conocimiento';
});
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Jurídico - Análisis de Casos</title>
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/plugins/exporting.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 25px 0;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo h1 {
            font-size: 28px;
            font-weight: 600;
            margin-left: 15px;
        }
        
        .logo-icon {
            font-size: 32px;
            background: rgba(255, 255, 255, 0.2);
            padding: 12px;
            border-radius: 50%;
        }
        
        .dashboard-container {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 25px;
        }
        
        .filters-panel {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            height: fit-content;
        }
        
        .filters-panel h2 {
            color: #2a5298;
            margin-bottom: 20px;
            font-size: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .filter-group {
            margin-bottom: 25px;
        }
        
        .filter-group h3 {
            font-size: 16px;
            margin-bottom: 12px;
            color: #444;
            display: flex;
            align-items: center;
        }
        
        .info-icon {
            margin-left: 8px;
            color: #2a5298;
            cursor: help;
            font-size: 14px;
        }
        
        .tooltip {
            position: relative;
            display: inline-block;
        }
        
        .tooltip .tooltiptext {
            visibility: hidden;
            width: 250px;
            background-color: #2a5298;
            color: white;
            text-align: center;
            border-radius: 6px;
            padding: 10px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            margin-left: -125px;
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .tooltip:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
        }
        
        .checkbox-list {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #e1e5eb;
            border-radius: 5px;
            padding: 10px;
        }
        
        .checkbox-item {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            padding: 8px;
            border-radius: 4px;
            transition: background-color 0.2s;
        }
        
        .checkbox-item:hover {
            background-color: #f8f9fa;
        }
        
        .checkbox-item input {
            margin-right: 10px;
        }
        
        .checkbox-item label {
            flex: 1;
            cursor: pointer;
            font-weight: 500;
        }
        
        .variable-desc {
            font-size: 11px;
            color: #666;
            margin-top: 2px;
            display: block;
            font-weight: normal;
        }
        
        .chart-container {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            height: 700px;
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .chart-title {
            font-size: 22px;
            color: #2a5298;
            font-weight: 600;
        }
        
        .chart-subtitle {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        
        .chart-controls {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-primary {
            background: #2a5298;
            color: white;
        }
        
        .btn-primary:hover {
            background: #1e3c72;
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid #2a5298;
            color: #2a5298;
        }
        
        .btn-outline:hover {
            background: #f0f4ff;
        }
        
        #chartdiv {
            width: 100%;
            height: 520px;
        }
        
        .legend-container {
            margin-top: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #2a5298;
        }
        
        .legend-title {
            font-weight: 600;
            color: #2a5298;
            margin-bottom: 8px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
            font-size: 13px;
        }
        
        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 2px;
            margin-right: 8px;
        }
        
        .stats-panel {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            text-align: center;
            border-top: 4px solid #2a5298;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #2a5298;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
        }
        
        .info-panel {
            background: #e8f4fd;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            border-left: 4px solid #2a5298;
        }
        
        .info-panel h4 {
            color: #2a5298;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-panel p {
            font-size: 13px;
            color: #555;
            line-height: 1.5;
        }
        
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
            color: #2a5298;
        }
        
        .loading-spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #2a5298;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .values-panel {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            border-left: 4px solid #27ae60;
        }
        
        .values-panel h4 {
            color: #27ae60;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .values-list {
            max-height: 150px;
            overflow-y: auto;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .value-item {
            margin-bottom: 5px;
            padding: 3px 0;
            border-bottom: 1px solid #e1e5eb;
        }
        
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #666;
            font-size: 14px;
            border-top: 1px solid #e1e5eb;
        }
        
        @media (max-width: 1024px) {
            .dashboard-container {
                grid-template-columns: 1fr;
            }
            
            .filters-panel {
                order: 2;
            }
            
            .chart-container {
                order: 1;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <div class="logo-icon">⚖️</div>
                    <h1>Dashboard Jurídico - Sistema de Análisis</h1>
                </div>
                <div class="header-info">
                    <p>Visualización interactiva de casos y vulneraciones de derechos humanos</p>
                </div>
            </div>
        </div>
    </header>
    
    <div class="container">
        <div class="dashboard-container">
            <div class="filters-panel">
                <h2>Panel de Control</h2>
                
                <div class="filter-group">
                    <h3>
                        Variable del Eje X
                        <div class="tooltip">
                            <span class="info-icon">ℹ️</span>
                            <span class="tooltiptext">Selecciona la variable temporal para organizar la visualización en el eje horizontal</span>
                        </div>
                    </h3>
                    <div class="checkbox-list">
                        <div class="checkbox-item">
                            <input type="radio" id="fecha_hecho" name="eje_x" value="fecha_del_hecho" checked>
                            <label for="fecha_hecho">
                                <?php echo formatearVariable('fecha_del_hecho'); ?>
                                <span class="variable-desc"><?php echo obtenerDescripcion('fecha_del_hecho'); ?></span>
                            </label>
                        </div>
                        <div class="checkbox-item">
                            <input type="radio" id="fecha_recepcion" name="eje_x" value="fecha_recepcion">
                            <label for="fecha_recepcion">
                                <?php echo formatearVariable('fecha_recepcion'); ?>
                                <span class="variable-desc"><?php echo obtenerDescripcion('fecha_recepcion'); ?></span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="filter-group">
                    <h3>
                        Variables del Eje Y
                        <div class="tooltip">
                            <span class="info-icon">ℹ️</span>
                            <span class="tooltiptext">Selecciona una o más variables para visualizar en el eje vertical. Cada variable se mostrará como una serie diferente en el gráfico.</span>
                        </div>
                    </h3>
                    <div class="checkbox-list">
                        <?php
                        $variablesY = ['comuna', 'situacion_riesgo', 'orientacion_psicosocial', 'presuntos_autores', 'discapacidad'];
                        foreach ($variablesY as $variable) {
                            $checked = in_array($variable, ['comuna', 'situacion_riesgo']) ? 'checked' : '';
                            echo '
                            <div class="checkbox-item">
                                <input type="checkbox" id="'.$variable.'" name="eje_y" value="'.$variable.'" '.$checked.'>
                                <label for="'.$variable.'">
                                    '.formatearVariable($variable).'
                                    <span class="variable-desc">'.obtenerDescripcion($variable).'</span>
                                </label>
                            </div>';
                        }
                        ?>
                    </div>
                </div>
                
                <div class="filter-group">
                    <h3>Opciones de Visualización</h3>
                    <div class="checkbox-list">
                        <div class="checkbox-item">
                            <input type="checkbox" id="agrupar_datos" checked>
                            <label for="agrupar_datos">Agrupar datos por categorías</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="mostrar_valores">
                            <label for="mostrar_valores">Mostrar valores en las barras</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="animaciones" checked>
                            <label for="animaciones">Habilitar animaciones</label>
                        </div>
                    </div>
                </div>
                
                <button class="btn btn-primary" id="aplicarFiltros" style="width: 100%; margin-top: 15px;">
                    🔄 Actualizar Gráfico
                </button>
                
                <!-- Panel de valores únicos para Comuna -->
                <div class="values-panel">
                    <h4>🏘️ Comunas Registradas</h4>
                    <div class="values-list">
                        <?php
                        if (!empty($comunasUnicas)) {
                            foreach ($comunasUnicas as $comuna) {
                                echo '<div class="value-item">' . htmlspecialchars($comuna) . '</div>';
                            }
                        } else {
                            echo '<div class="value-item">No hay comunas registradas</div>';
                        }
                        ?>
                    </div>
                </div>
                
                <!-- Panel de valores únicos para Presuntos Autores -->
                <div class="values-panel">
                    <h4>👥 Presuntos Autores Registrados</h4>
                    <div class="values-list">
                        <?php
                        if (!empty($autoresUnicos)) {
                            foreach ($autoresUnicos as $autor) {
                                echo '<div class="value-item">' . htmlspecialchars($autor) . '</div>';
                            }
                        } else {
                            echo '<div class="value-item">No hay presuntos autores registrados</div>';
                        }
                        ?>
                    </div>
                </div>
                
                <div class="info-panel">
                    <h4>📊 Guía Rápida</h4>
                    <p>Selecciona las variables para personalizar la visualización. El gráfico se actualizará automáticamente mostrando la distribución de casos según los criterios seleccionados.</p>
                </div>
            </div>
            
            <div class="chart-container">
                <div class="chart-header">
                    <div>
                        <div class="chart-title" id="tituloGrafico">Distribución de Casos por Fecha del Hecho</div>
                        <div class="chart-subtitle" id="subtituloGrafico">Visualizando: COMUNA, SITUACIÓN DE RIESGO</div>
                    </div>
                    <div class="chart-controls">
                        <button class="btn btn-outline" id="exportarPNG">📊 PNG</button>
                        <button class="btn btn-outline" id="exportarPDF">📄 PDF</button>
                        <button class="btn btn-outline" id="resetZoom">🔍 Reiniciar Zoom</button>
                    </div>
                </div>
                
                <div class="loading" id="loadingIndicator">
                    <div class="loading-spinner"></div>
                    <p>Actualizando gráfico...</p>
                </div>
                
                <div id="chartdiv"></div>
                
                <div class="legend-container">
                    <div class="legend-title">Leyenda del Gráfico</div>
                    <div id="leyendaPersonalizada">
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #2a5298;"></div>
                            <span>Barras verticales: Representan la frecuencia de casos</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #e1e5eb;"></div>
                            <span>Eje X: Variable temporal seleccionada</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #e1e5eb;"></div>
                            <span>Eje Y: Conteo de ocurrencias por categoría</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="stats-panel">
            <div class="stat-card">
                <div class="stat-value"><?php echo count($datos); ?></div>
                <div class="stat-label">Total de Casos Registrados</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="comunasCount"><?php echo count($comunasUnicas); ?></div>
                <div class="stat-label">Comunas con Casos Reportados</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="situacionesCount">0</div>
                <div class="stat-label">Tipos de Situación de Riesgo</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="autoresCount"><?php echo count($autoresUnicos); ?></div>
                <div class="stat-label">Presuntos Autores Diferentes</div>
            </div>
        </div>
        
        <div class="info-panel">
            <h4>📈 Interpretación del Gráfico</h4>
            <p>El gráfico muestra la distribución temporal de casos según las variables seleccionadas. Cada barra representa el número de casos para una categoría específica en el período seleccionado. Use el zoom y desplazamiento para explorar datos específicos.</p>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <p>Sistema de Información Ruta de Atención, Prencion y Protección de DDHH &copy; - Visualización Interactiva - </p>
        </div>
    </footer>

    <script>
        // Datos obtenidos de PHP
        const datos = <?php echo json_encode($datos); ?>;
        
        // Paleta de colores para las series
        const coloresSeries = [
            "#2a5298", "#1e3c72", "#4a6fa5", "#6b8cbc", "#8da7d3",
            "#3498db", "#2980b9", "#1f618d", "#154360", "#0b2440",
            "#1abc9c", "#16a085", "#27ae60", "#2ecc71", "#e74c3c",
            "#c0392b", "#9b59b6", "#8e44ad", "#f39c12", "#d35400"
        ];
        
        // Variables globales
        let chart;
        let root;
        let ejeXSeleccionado = 'fecha_del_hecho';
        let ejesYSeleccionados = ['comuna', 'situacion_riesgo'];
        
        // Inicializar el gráfico
        function inicializarGrafico() {
            // Calcular estadísticas
            calcularEstadisticas();
            
            // Crear el gráfico
            crearGrafico();
            
            // Configurar eventos
            document.getElementById('aplicarFiltros').addEventListener('click', aplicarFiltros);
            document.getElementById('exportarPNG').addEventListener('click', exportarPNG);
            document.getElementById('exportarPDF').addEventListener('click', exportarPDF);
            document.getElementById('resetZoom').addEventListener('click', resetZoom);
            
            // Configurar eventos para los checkboxes del eje X
            document.querySelectorAll('input[name="eje_x"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    ejeXSeleccionado = this.value;
                    actualizarTitulos();
                    aplicarFiltros();
                });
            });
            
            // Configurar eventos para los checkboxes del eje Y
            document.querySelectorAll('input[name="eje_y"]').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    // No aplicar inmediatamente, esperar al botón
                });
            });
            
            // Actualizar títulos iniciales
            actualizarTitulos();
        }
        
        // Actualizar títulos del gráfico
        function actualizarTitulos() {
            const titulo = `Distribución de Casos por ${formatearTexto(ejeXSeleccionado)}`;
            const subtitulo = `Visualizando: ${ejesYSeleccionados.map(v => formatearTexto(v)).join(', ')}`;
            
            document.getElementById('tituloGrafico').textContent = titulo;
            document.getElementById('subtituloGrafico').textContent = subtitulo;
        }
        
        // Formatear texto para mostrar
        function formatearTexto(texto) {
            return texto.replace(/_/g, ' ').toUpperCase();
        }
        
        // Calcular estadísticas básicas
        function calcularEstadisticas() {
            const situaciones = [...new Set(datos.map(item => item.situacion_riesgo))].filter(Boolean);
            document.getElementById('situacionesCount').textContent = situaciones.length;
        }
        
        // Aplicar filtros seleccionados
        function aplicarFiltros() {
            // Mostrar indicador de carga
            document.getElementById('loadingIndicator').style.display = 'block';
            
            // Obtener ejes Y seleccionados
            const nuevosEjesY = [];
            document.querySelectorAll('input[name="eje_y"]:checked').forEach(checkbox => {
                nuevosEjesY.push(checkbox.value);
            });
            
            // Si no hay ejes Y seleccionados, mostrar alerta
            if (nuevosEjesY.length === 0) {
                alert('Por favor selecciona al menos una variable para el eje Y.');
                document.getElementById('loadingIndicator').style.display = 'none';
                return;
            }
            
            // Actualizar variables seleccionadas
            ejesYSeleccionados = nuevosEjesY;
            
            // Actualizar títulos
            actualizarTitulos();
            
            // Recrear el gráfico con los nuevos filtros después de un pequeño delay
            setTimeout(() => {
                crearGrafico();
                document.getElementById('loadingIndicator').style.display = 'none';
            }, 500);
        }
        
        // Crear el gráfico con amCharts
        function crearGrafico() {
            // Preparar datos para el gráfico
            const datosGrafico = prepararDatos();
            
            // Si ya existe un gráfico, limpiarlo
            if (chart) {
                chart.dispose();
            }
            if (root) {
                root.dispose();
            }
            
            // Crear gráfico
            am5.ready(function() {
                // Crear elemento raíz
                root = am5.Root.new("chartdiv");
                
                // Establecer tema
                root.setThemes([
                    am5themes_Animated.new(root)
                ]);
                
                // Crear contenedor del gráfico
                const container = root.container.children.push(am5.Container.new(root, {
                    width: am5.percent(100),
                    height: am5.percent(100),
                    layout: root.verticalLayout
                }));
                
                // Crear gráfico
                chart = container.children.push(am5xy.XYChart.new(root, {
                    panX: true,
                    panY: true,
                    wheelX: "panX",
                    wheelY: "zoomX",
                    pinchZoomX: true,
                    paddingLeft: 0,
                    paddingRight: 20
                }));
                
                // Agregar cursor
                const cursor = chart.set("cursor", am5xy.XYCursor.new(root, {
                    behavior: "zoomX"
                }));
                cursor.lineY.set("visible", false);
                
                // Crear ejes
                const xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root, {
                    categoryField: "categoria",
                    renderer: am5xy.AxisRendererX.new(root, {
                        minGridDistance: 30,
                        cellStartLocation: 0.1,
                        cellEndLocation: 0.9
                    }),
                    tooltip: am5.Tooltip.new(root, {})
                }));
                
                xAxis.get("renderer").labels.template.setAll({
                    fontSize: 11,
                    rotation: -45,
                    centerY: am5.p100,
                    centerX: am5.p100,
                    paddingTop: 10
                });
                
                xAxis.data.setAll(datosGrafico);
                
                const yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
                    renderer: am5xy.AxisRendererY.new(root, {}),
                    min: 0
                }));
                
                // Configurar etiquetas de ejes
                yAxis.get("renderer").labels.template.setAll({
                    fontSize: 12
                });
                
                xAxis.get("renderer").labels.template.setAll({
                    fontSize: 11
                });
                
                // Agregar etiquetas a los ejes
                chart.children.push(am5.Label.new(root, {
                    text: formatearTexto(ejeXSeleccionado),
                    fontSize: 14,
                    fontWeight: "bold",
                    x: am5.p50,
                    centerX: am5.p50,
                    y: am5.p100,
                    centerY: am5.p100,
                    dy: 40
                }));
                
                chart.children.push(am5.Label.new(root, {
                    text: "FRECUENCIA DE CASOS",
                    fontSize: 14,
                    fontWeight: "bold",
                    rotation: -90,
                    x: am5.p0,
                    centerX: am5.p0,
                    y: am5.p50,
                    centerY: am5.p50,
                    dx: -30
                }));
                
                // Crear series para cada variable Y seleccionada
                ejesYSeleccionados.forEach((variable, index) => {
                    const color = coloresSeries[index % coloresSeries.length];
                    
                    const series = chart.series.push(am5xy.ColumnSeries.new(root, {
                        name: formatearTexto(variable),
                        xAxis: xAxis,
                        yAxis: yAxis,
                        valueYField: variable,
                        categoryXField: "categoria",
                        tooltip: am5.Tooltip.new(root, {
                            pointerOrientation: "horizontal",
                            labelText: this.obtenerTextoVariable(variable, "{categoryX}", "{valueY}")
                        }),
                        stacked: false
                    }));
                    
                    series.columns.template.setAll({
                        tooltipText: this.obtenerTextoVariable(variable, "{categoryX}", "{valueY}"),
                        width: am5.percent(80 / ejesYSeleccionados.length),
                        strokeWidth: 1,
                        stroke: am5.color(color),
                        cornerRadiusTL: 3,
                        cornerRadiusTR: 3
                    });
                    
                    // Asignar colores diferentes a cada serie
                    series.columns.template.set("fill", am5.color(color));
                    series.columns.template.set("stroke", am5.color(color));
                    
                    series.data.setAll(datosGrafico);
                    
                    // Agregar etiquetas de valor si está activado
                    if (document.getElementById('mostrar_valores').checked) {
                        series.bullets.push(function() {
                            return am5.Bullet.new(root, {
                                sprite: am5.Label.new(root, {
                                    text: "{valueY}",
                                    fill: am5.color("#ffffff"),
                                    centerY: am5.p50,
                                    centerX: am5.p50,
                                    populateText: true,
                                    fontSize: 11
                                })
                            });
                        });
                    }
                    
                    // Agregar animaciones si están activadas
                    if (document.getElementById('animaciones').checked) {
                        series.appear();
                    }
                });
                
                // Agregar leyenda
                const legend = container.children.push(am5.Legend.new(root, {
                    centerX: am5.p50,
                    x: am5.p50,
                    layout: root.horizontalLayout,
                    marginTop: 10,
                    marginBottom: 10
                }));
                legend.data.setAll(chart.series.values);
                
                // Personalizar leyenda
                legend.labels.template.setAll({
                    fontSize: 12,
                    fontWeight: "500"
                });
                
                // Agregar scrollbar
                chart.set("scrollbarX", am5.Scrollbar.new(root, {
                    orientation: "horizontal"
                }));
                
                // Actualizar leyenda personalizada
                actualizarLeyendaPersonalizada();
                
                // Si hay animaciones, hacer aparecer el gráfico
                if (document.getElementById('animaciones').checked) {
                    chart.appear(1000, 100);
                }
            }.bind(this));
        }
        
        // Obtener texto específico para cada variable
        function obtenerTextoVariable(variable, categoria, valor) {
            const textos = {
                'comuna': `[bold]${categoria}[/]\n\n🏘️ [bold]COMUNA:[/] {comuna_valores}`,
                'presuntos_autores': `[bold]${categoria}[/]\n\n👥 [bold]PRESUNTOS AUTORES:[/] {autores_valores}`,
                'situacion_riesgo': `[bold]${categoria}[/]\n\n⚠️ [bold]SITUACIÓN DE RIESGO:[/] {situacion_valores}`,
                'orientacion_psicosocial': `[bold]${categoria}[/]\n\n🧠 [bold]ORIENTACIÓN PSICOSOCIAL:[/] {orientacion_valores}`,
                'discapacidad': `[bold]${categoria}[/]\n\n♿ [bold]DISCAPACIDAD:[/] {discapacidad_valores}`
            };
            
            return textos[variable] || `[bold]${categoria}[/]\n\n${formatearTexto(variable)}: ${valor} casos`;
        }
        
        // Actualizar leyenda personalizada
        function actualizarLeyendaPersonalizada() {
            const leyendaHTML = ejesYSeleccionados.map((variable, index) => {
                const color = coloresSeries[index % coloresSeries.length];
                return `
                <div class="legend-item">
                    <div class="legend-color" style="background-color: ${color};"></div>
                    <span>${formatearTexto(variable)}: Número de casos por categoría</span>
                </div>`;
            }).join('');
            
            document.getElementById('leyendaPersonalizada').innerHTML = `
                <div class="legend-item">
                    <div class="legend-color" style="background-color: #2a5298;"></div>
                    <span>Barras agrupadas: Cada color representa una variable diferente</span>
                </div>
                ${leyendaHTML}
                <div class="legend-item">
                    <div class="legend-color" style="background-color: #e1e5eb;"></div>
                    <span>Eje X: ${formatearTexto(ejeXSeleccionado)}</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background-color: #e1e5eb;"></div>
                    <span>Eje Y: Conteo de ocurrencias por categoría</span>
                </div>`;
        }
        
        // Preparar datos para el gráfico
        function prepararDatos() {
            // Agrupar datos por la variable del eje X
            const datosAgrupados = {};
            
            datos.forEach(item => {
                const clave = item[ejeXSeleccionado] || 'Sin información';
                const categoria = this.validarCategoria(clave);
                
                if (!datosAgrupados[categoria]) {
                    datosAgrupados[categoria] = {
                        categoria: categoria
                    };
                    
                    // Inicializar valores para cada variable Y
                    ejesYSeleccionados.forEach(variable => {
                        datosAgrupados[categoria][variable] = 0;
                        // Inicializar campos para valores detallados
                        datosAgrupados[categoria][variable + '_valores'] = new Set();
                    });
                }
                
                // Contar ocurrencias y recolectar valores para cada variable Y
                ejesYSeleccionados.forEach(variable => {
                    if (this.validarValor(item[variable])) {
                        datosAgrupados[categoria][variable]++;
                        // Agregar valor específico al conjunto
                        datosAgrupados[categoria][variable + '_valores'].add(item[variable]);
                    }
                });
            });
            
            // Convertir conjuntos a strings para mostrar en tooltips
            Object.keys(datosAgrupados).forEach(categoria => {
                ejesYSeleccionados.forEach(variable => {
                    const valoresSet = datosAgrupados[categoria][variable + '_valores'];
                    if (valoresSet && valoresSet.size > 0) {
                        // Limitar a los primeros 5 valores para no saturar el tooltip
                        const valoresArray = Array.from(valoresSet);
                        const valoresMostrar = valoresArray.slice(0, 5);
                        const textoValores = valoresMostrar.join(', ');
                        const textoExtra = valoresArray.length > 5 ? ` y ${valoresArray.length - 5} más...` : '';
                        datosAgrupados[categoria][variable + '_valores'] = textoValores + textoExtra;
                    } else {
                        datosAgrupados[categoria][variable + '_valores'] = 'No especificado';
                    }
                });
            });
            
            // Convertir objeto a array y ordenar por categoría
            return Object.values(datosAgrupados).sort((a, b) => {
                // Intentar ordenar por fecha si es posible
                if (ejeXSeleccionado.includes('fecha')) {
                    const fechaA = new Date(a.categoria);
                    const fechaB = new Date(b.categoria);
                    return isNaN(fechaA) ? -1 : isNaN(fechaB) ? 1 : fechaA - fechaB;
                }
                // Orden alfabético para otros casos
                return a.categoria.localeCompare(b.categoria);
            });
        }
        
        // Validar categoría
        function validarCategoria(categoria) {
            if (!categoria || categoria === '0000-00-00' || categoria === 'N/A' || categoria === 'NO APORTA') {
                return 'Sin información';
            }
            return categoria;
        }
        
        // Validar valor
        function validarValor(valor) {
            return valor && 
                   valor !== 'N/A' && 
                   valor !== 'NO APORTA' && 
                   valor !== 'Sin Información' &&
                   valor !== 'NO' &&
                   valor !== '0000-00-00' &&
                   valor !== 'No se tiene conocimiento';
        }
        
        // Exportar gráfico como PNG
        function exportarPNG() {
            if (chart) {
                chart.exporting.export("png");
            }
        }
        
        // Exportar gráfico como PDF
        function exportarPDF() {
            if (chart) {
                chart.exporting.export("pdf");
            }
        }
        
        // Reiniciar zoom
        function resetZoom() {
            if (chart && chart.xAxes.length > 0) {
                const xAxis = chart.xAxes.getIndex(0);
                if (xAxis.dataItems.length > 0) {
                    xAxis.zoomToIndexes(0, xAxis.dataItems.length - 1);
                }
            }
        }
        
        // Inicializar la aplicación cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', inicializarGrafico);



// Configuración de exportación
const exporting = am5plugins_exporting.Exporting.new(root, {
    menu: am5plugins_exporting.ExportingMenu.new(root, {}),
    filePrefix: "dashboard_juridico",
    dataSource: chart,
    backgroundColor: am5.color(0xFFFFFF), // Fondo blanco
    pdfOptions: {
        addURL: false,
        addTitle: true,
        fontSize: 12,
        title: "Dashboard Jurídico - Reporte de Casos",
        author: "Sistema Jurídico 2025",
        subject: "Análisis de Casos y Vulneraciones de Derechos Humanos",
        keywords: "casos, jurídico, derechos humanos, reporte"
    },
    pngOptions: {
        quality: 2,   // Más calidad
        maintainPixelRatio: true
    }
});

// Botones personalizados de tu interfaz
document.getElementById("exportarPNG").addEventListener("click", function() {
    exporting.export("png");
});

document.getElementById("exportarPDF").addEventListener("click", function() {
    exporting.export("pdf");
});


























    </script>




</body>
</html>
