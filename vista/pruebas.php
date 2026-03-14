<?php
// Configuración de la base de datos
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

// Obtener datos para el gráfico
$query_datos = "SELECT fecha_recepcion, fecha_del_hecho, comuna, genero, grupo_etnico, discapacidad, victima, situacion_riesgo, medio_usado, presuntos_autores, presencia_en_territorio, remision_caso, entidad_remision, orientacion_psicosocial FROM formulario";
$result_datos = $conn->query($query_datos);

$datos_grafico = array();
if ($result_datos->num_rows > 0) {
    while($row = $result_datos->fetch_assoc()) {
        $datos_grafico[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <center>
        <li class="nav-item">
            <a href="index.php" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                    <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                    <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                </svg>
                <p>Inicio</p>
            </a>
        </li>
    </center>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Jurídico - Seleccion de Variables</title>
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/plugins/exporting.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .controls {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .control-group {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .chart-container {
            height: 600px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
            position: relative;
        }
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 4px solid #007bff;
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }
        .stat-label {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        .export-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .export-btn {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .export-btn:hover {
            background: #0056b3;
        }
        .loading {
            text-align: center;
            padding: 50px;
            color: #666;
        }
        .error {
            color: #dc3545;
            background: #f8d7da;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }
        .legend-info {
            background: #e9ecef;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 10px;
            font-size: 14px;
            color: #495057;
        }
        .debug-info {
            background: #fff3cd;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 10px;
            font-size: 12px;
            color: #856404;
        }
        .empty-data {
            display: none; /* Ocultar elementos vacíos por defecto */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Dashboard Jurídico - Seleccion de Variables</h1>
        
        <div class="controls">
            <div class="control-group">
                <label for="ejeX">Eje X (Fechas):</label>
                <select id="ejeX">
                    <option value="fecha_recepcion">Fecha de Recepción</option>
                    <option value="fecha_del_hecho">Fecha del Hecho</option>
                </select>
            </div>
            
            <div class="control-group">
                <label for="ejeY">Eje Y (Categorías):</label>
                <select id="ejeY">
                    <option value="comuna">Comuna</option>
                    <option value="genero">Género</option>
                    <option value="grupo_etnico">Grupo Étnico</option>
                    <option value="discapacidad">Discapacidad</option>
                    <option value="victima">Víctima</option>
                    <option value="situacion_riesgo">Situación de Riesgo</option>
                    <option value="medio_usado">Medio Usado</option>
                    <option value="presuntos_autores">Presuntos Autores</option>
                    <option value="presencia_en_territorio">Presencia en Territorio</option>
                    <option value="remision_caso">Remisión Caso</option>
                    <option value="entidad_remision">Entidad Remisión</option>
                    <option value="orientacion_psicosocial">Orientación Psicosocial</option>
                </select>
            </div>
        </div>

        <div class="export-buttons">
            <button class="export-btn" onclick="exportToCSV()">Exportar CSV</button>
            <button class="export-btn" onclick="exportToPNG()">Exportar PNG</button>
            <button class="export-btn" onclick="exportToPDF()">Exportar PDF</button>
        </div>

        <div class="stats-cards" id="statsCards">
            <div class="loading">Cargando estadísticas...</div>
        </div>

        <div class="legend-info" id="legendInfo">
            <strong>Leyenda del Gráfico:</strong> Haz clic en los elementos de la leyenda para mostrar/ocultar categorías.
        </div>

        <div class="debug-info" id="debugInfo">
            Estado: Inicializando...
        </div>

        <div class="chart-container">
            <div id="chartdiv" style="width: 100%; height: 100%;">
                <div class="loading">Cargando gráfico...</div>
            </div>
        </div>
    </div>

    <script>
        // Datos desde PHP
        const datosGrafico = <?php echo json_encode($datos_grafico); ?>;
        
        console.log('Datos cargados:', datosGrafico);
        
        let currentChart = null;
        let currentData = [];

        // Paleta de colores mejorada
        const colorPalette = [
            "#007bff", "#28a745", "#dc3545", "#ffc107", "#6f42c1", 
            "#e83e8c", "#fd7e14", "#20c997", "#6610f2", "#0dcaf0",
            "#198754", "#ff6b6b", "#4ecdc4", "#45b7d1", "#96ceb4",
            "#feca57", "#ff9ff3", "#54a0ff", "#5f27cd", "#00d2d3"
        ];

        // Actualizar información de debug
        function updateDebugInfo(message) {
            document.getElementById('debugInfo').innerHTML = `Estado: ${message}`;
            console.log('DEBUG:', message);
        }

        // Función para limpiar valores vacíos o nulos
        function limpiarValor(valor) {
            if (!valor || valor === 'null' || valor === 'NULL' || valor === '' || 
                valor === ' ' || valor === '0' || valor === 0) {
                return 'No especificado';
            }
            return valor.toString().trim();
        }

        // Función para validar fechas
        function validarFecha(fecha) {
            const fechasInvalidas = ['0000-00-00', '1905-07-16', '1905-07-09', '1900-01-01'];
            
            if (!fecha || fechasInvalidas.includes(fecha)) {
                return 'Fecha no especificada';
            }
            
            // Verificar si es una fecha válida
            const fechaObj = new Date(fecha);
            if (isNaN(fechaObj.getTime())) {
                return 'Fecha no válida';
            }
            
            return fecha;
        }

        // Inicializar gráfico
        function inicializarGrafico() {
            const ejeX = document.getElementById('ejeX').value;
            const ejeY = document.getElementById('ejeY').value;
            
            updateDebugInfo(`Procesando: Eje X=${ejeX}, Eje Y=${ejeY}`);
            procesarDatos(ejeX, ejeY);
        }

        // Procesar datos para el gráfico - MEJORADO
        function procesarDatos(ejeX, ejeY) {
            try {
                updateDebugInfo('Procesando datos...');
                
                const datosAgrupados = {};
                const estadisticas = {};
                const todasFechas = new Set();

                // Limpiar y procesar datos
                datosGrafico.forEach(item => {
                    let fecha = validarFecha(item[ejeX]);
                    let categoria = limpiarValor(item[ejeY]);
                    
                    // Solo procesar si tenemos datos válidos
                    if (fecha && categoria && categoria !== 'No especificado') {
                        if (!datosAgrupados[categoria]) {
                            datosAgrupados[categoria] = {};
                        }

                        if (!datosAgrupados[categoria][fecha]) {
                            datosAgrupados[categoria][fecha] = 0;
                        }

                        datosAgrupados[categoria][fecha]++;
                        todasFechas.add(fecha);
                    }
                });

                console.log('Datos agrupados:', datosAgrupados);
                updateDebugInfo(`Datos agrupados: ${Object.keys(datosAgrupados).length} categorías, ${todasFechas.size} fechas`);

                // Preparar datos para el gráfico
                currentData = [];
                const fechasArray = Array.from(todasFechas).sort();

                Object.keys(datosAgrupados).forEach(categoria => {
                    const datosCategoria = { 
                        categoria: categoria,
                        series: []
                    };
                    let totalCategoria = 0;

                    fechasArray.forEach(fecha => {
                        const valor = datosAgrupados[categoria][fecha] || 0;
                        datosCategoria.series.push({
                            fecha: fecha,
                            valor: valor
                        });
                        totalCategoria += valor;
                    });

                    datosCategoria.total = totalCategoria;
                    
                    // Solo agregar categorías con datos
                    if (totalCategoria > 0) {
                        currentData.push(datosCategoria);
                        estadisticas[categoria] = totalCategoria;
                    }
                });

                // Ordenar por total descendente
                currentData.sort((a, b) => b.total - a.total);

                console.log('Datos procesados para gráfico:', currentData);
                updateDebugInfo(`Datos procesados: ${currentData.length} series válidas`);

                // Actualizar tarjetas de estadísticas
                actualizarEstadisticas(estadisticas);

                // Crear gráfico
                crearGrafico(ejeX, ejeY, fechasArray);
                
            } catch (error) {
                console.error('Error procesando datos:', error);
                updateDebugInfo(`Error: ${error.message}`);
                document.getElementById('chartdiv').innerHTML = 
                    '<div class="error">Error al procesar los datos: ' + error.message + '</div>';
            }
        }

        // Actualizar tarjetas de estadísticas - MEJORADO
        function actualizarEstadisticas(estadisticas) {
            const statsContainer = document.getElementById('statsCards');
            
            let totalGeneral = 0;
            Object.keys(estadisticas).forEach(categoria => {
                totalGeneral += estadisticas[categoria];
            });

            let html = '';
            
            // Tarjeta de total general
            if (totalGeneral > 0) {
                html += `
                    <div class="stat-card">
                        <div class="stat-value">${totalGeneral}</div>
                        <div class="stat-label">TOTAL GENERAL</div>
                    </div>
                `;
            }

            // Tarjetas por categoría (máximo 5 para no saturar)
            const categoriasOrdenadas = Object.keys(estadisticas)
                .sort((a, b) => estadisticas[b] - estadisticas[a])
                .slice(0, 5);

            categoriasOrdenadas.forEach(categoria => {
                if (estadisticas[categoria] > 0) {
                    html += `
                        <div class="stat-card">
                            <div class="stat-value">${estadisticas[categoria]}</div>
                            <div class="stat-label">${categoria.substring(0, 20).toUpperCase()}${categoria.length > 20 ? '...' : ''}</div>
                        </div>
                    `;
                }
            });

            // Mostrar mensaje si no hay datos
            if (html === '') {
                html = '<div class="stat-card"><div class="stat-value">0</div><div class="stat-label">NO HAY DATOS DISPONIBLES</div></div>';
            }

            statsContainer.innerHTML = html;
        }

        // Crear gráfico con amCharts 5 - MEJORADO
        function crearGrafico(ejeX, ejeY, fechas) {
            try {
                updateDebugInfo('Creando gráfico...');
                
                // Limpiar gráfico anterior
                if (currentChart) {
                    currentChart.dispose();
                    document.getElementById('chartdiv').innerHTML = '';
                }

                // Verificar si hay datos para mostrar
                if (currentData.length === 0) {
                    document.getElementById('chartdiv').innerHTML = 
                        '<div class="error">No hay datos disponibles para mostrar con los filtros seleccionados.</div>';
                    updateDebugInfo('No hay datos disponibles');
                    return;
                }

                const root = am5.Root.new("chartdiv");
                
                // Configurar tema
                root.setThemes([
                    am5themes_Animated.new(root)
                ]);

                // Crear chart
                const chart = root.container.children.push(
                    am5xy.XYChart.new(root, {
                        panX: true,
                        panY: true,
                        wheelX: "panX",
                        wheelY: "zoomX",
                        pinchZoomX: true,
                        paddingLeft: 0,
                        paddingRight: 20,
                        paddingBottom: 120, // Espacio para leyenda
                        layout: root.verticalLayout
                    })
                );

                // Crear ejes
                const xRenderer = am5xy.AxisRendererX.new(root, {
                    minGridDistance: 50
                });

                const xAxis = chart.xAxes.push(
                    am5xy.CategoryAxis.new(root, {
                        categoryField: "fecha",
                        renderer: xRenderer,
                        tooltip: am5.Tooltip.new(root, {})
                    })
                );

                xRenderer.labels.template.setAll({
                    rotation: -45,
                    centerY: am5.p50,
                    centerX: am5.p100,
                    paddingRight: 15
                });

                const yAxis = chart.yAxes.push(
                    am5xy.ValueAxis.new(root, {
                        renderer: am5xy.AxisRendererY.new(root, {})
                    })
                );

                // Preparar datos para el gráfico
                const chartData = [];
                const categoriasMostrar = currentData.slice(0, 8); // Máximo 8 categorías

                console.log('Preparando datos del gráfico:', categoriasMostrar);

                // Crear un objeto de datos por fecha
                fechas.forEach(fecha => {
                    const dataPoint = { fecha: fecha };
                    
                    categoriasMostrar.forEach(item => {
                        const serieItem = item.series.find(s => s.fecha === fecha);
                        dataPoint[item.categoria] = serieItem ? serieItem.valor : 0;
                    });
                    
                    chartData.push(dataPoint);
                });

                console.log('Datos finales para gráfico:', chartData);

                // Configurar series para cada categoría
                categoriasMostrar.forEach((item, index) => {
                    const color = am5.color(colorPalette[index % colorPalette.length]);
                    
                    const series = chart.series.push(
                        am5xy.ColumnSeries.new(root, {
                            name: item.categoria.length > 30 ? item.categoria.substring(0, 30) + "..." : item.categoria,
                            xAxis: xAxis,
                            yAxis: yAxis,
                            valueYField: item.categoria,
                            categoryXField: "fecha",
                            tooltip: am5.Tooltip.new(root, {
                                labelText: "{name}: {valueY} casos"
                            }),
                            fill: color,
                            stroke: color
                        })
                    );

                    // Asignar datos a la serie
                    series.data.setAll(chartData);
                    
                    // Configurar apariencia de las columnas
                    series.columns.template.setAll({
                        tooltipText: "{categoryX}: {name} - {valueY} casos",
                        tooltipY: am5.percent(10),
                        stroke: am5.color(0x000000),
                        strokeWidth: 1,
                        cornerRadiusTL: 3,
                        cornerRadiusTR: 3
                    });

                    // Efecto hover en columnas
                    series.columns.template.adapters.add("fill", (fill, target) => {
                        return am5.Color.brighten(color, -0.2);
                    });

                    series.columns.template.adapters.add("stroke", (stroke, target) => {
                        return am5.Color.brighten(color, -0.3);
                    });
                });

                // Configurar datos del eje X
                xAxis.data.setAll(chartData);

                // LEYENDA MEJORADA
                const legend = chart.children.push(am5.Legend.new(root, {
                    centerX: am5.p50,
                    x: am5.p50,
                    y: am5.p100,
                    centerY: am5.p100,
                    layout: root.horizontalLayout,
                    height: am5.percent(20),
                    width: am5.percent(95),
                    marginTop: 10,
                    marginBottom: 10,
                    background: am5.RoundedRectangle.new(root, {
                        fill: am5.color(0xf8f9fa),
                        stroke: am5.color(0xdee2e6),
                        strokeWidth: 1,
                        cornerRadius: 5
                    })
                }));

                // Configurar items de la leyenda
                legend.labels.template.setAll({
                    fontSize: 12,
                    fontWeight: "400",
                    fill: am5.color(0x495057),
                    maxWidth: 150,
                    oversizedBehavior: "truncate",
                    tooltipText: "{name}"
                });

                legend.markers.template.setAll({
                    width: 15,
                    height: 15,
                    cornerRadius: 2
                });

                legend.itemContainers.template.setAll({
                    cursorOverStyle: "pointer"
                });

                legend.data.setAll(chart.series.values);

                // Añadir cursor
                chart.set("cursor", am5xy.XYCursor.new(root, {
                    behavior: "zoomX"
                }));

                // Añadir scrollbar
                chart.set("scrollbarX", am5.Scrollbar.new(root, {
                    orientation: "horizontal"
                }));

                // Actualizar información
                document.getElementById('legendInfo').innerHTML = 
                    `<strong>Leyenda del Gráfico:</strong> Mostrando ${categoriasMostrar.length} categorías. Haz clic en los elementos para mostrar/ocultar.`;

                updateDebugInfo(`Gráfico creado exitosamente con ${categoriasMostrar.length} series`);
                currentChart = root;
                
            } catch (error) {
                console.error('Error creando gráfico:', error);
                updateDebugInfo(`Error creando gráfico: ${error.message}`);
                document.getElementById('chartdiv').innerHTML = 
                    '<div class="error">Error al crear el gráfico: ' + error.message + '</div>';
            }
        }

        // Funciones de exportación
        function exportToCSV() {
            try {
                const ejeX = document.getElementById('ejeX').value;
                const ejeY = document.getElementById('ejeY').value;
                
                let csv = `Fecha,${ejeY},Cantidad\n`;
                
                currentData.forEach(item => {
                    item.series.forEach(serie => {
                        if (serie.valor > 0) {
                            csv += `"${serie.fecha}","${item.categoria}",${serie.valor}\n`;
                        }
                    });
                });

                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement("a");
                const url = URL.createObjectURL(blob);
                link.setAttribute("href", url);
                link.setAttribute("download", `grafico_juridico_${ejeX}_${ejeY}.csv`);
                link.style.visibility = 'hidden';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
            } catch (error) {
                console.error('Error exportando CSV:', error);
                alert('Error al exportar CSV: ' + error.message);
            }
        }

        function exportToPNG() {
            try {
                html2canvas(document.querySelector('#chartdiv')).then(canvas => {
                    const link = document.createElement('a');
                    link.download = 'grafico_juridico.png';
                    link.href = canvas.toDataURL('image/png');
                    link.click();
                });
            } catch (error) {
                console.error('Error exportando PNG:', error);
                alert('Error al exportar PNG: ' + error.message);
            }
        }

        function exportToPDF() {
            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();
                
                html2canvas(document.querySelector('#chartdiv')).then(canvas => {
                    const imgData = canvas.toDataURL('image/png');
                    doc.text('Dashboard Jurídico - Gráfico de Casos', 10, 10);
                    doc.addImage(imgData, 'PNG', 10, 20, 180, 160);
                    doc.save('grafico_juridico.pdf');
                });
            } catch (error) {
                console.error('Error exportando PDF:', error);
                alert('Error al exportar PDF: ' + error.message);
            }
        }

        // Event listeners
        document.getElementById('ejeX').addEventListener('change', inicializarGrafico);
        document.getElementById('ejeY').addEventListener('change', inicializarGrafico);

        // Inicializar al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Página cargada, inicializando gráfico...');
            updateDebugInfo('Página cargada - Inicializando...');
            setTimeout(inicializarGrafico, 500);
        });
    </script>
</body>
</html>