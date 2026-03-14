<?php
// Configuración de conexión a la base de datos
$servername = "localhost";
$username = "root"; // Cambia según tu configuración
$password = ""; // Cambia según tu configuración
$dbname = "juridico";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para contar registros por año y mes
$sql = "SELECT 
            YEAR(fecha_recepcion) as anio,
            MONTH(fecha_recepcion) as mes,
            COUNT(*) as total
        FROM formulario 
        WHERE fecha_recepcion IS NOT NULL 
          AND fecha_recepcion != '0000-00-00'
          AND YEAR(fecha_recepcion) IN (2024, 2025)
          AND fecha_recepcion != '1905-07-09'  -- Filtrar fechas inválidas
          AND fecha_recepcion != '1905-07-16'
          AND fecha_recepcion != '1905-07-13'
          AND fecha_recepcion != '1905-07-17'
        GROUP BY YEAR(fecha_recepcion), MONTH(fecha_recepcion)
        ORDER BY anio, mes";

$result = $conn->query($sql);

// Inicializar arrays para los datos
$data2024 = array_fill(1, 12, 0); // Meses 1-12
$data2025 = array_fill(1, 12, 0); // Meses 1-12
$total2024 = 0;
$total2025 = 0;

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $anio = $row['anio'];
        $mes = $row['mes'];
        $total = (int)$row['total'];
        
        if ($anio == 2024 && $mes >= 1 && $mes <= 12) {
            $data2024[$mes] = $total;
            $total2024 += $total;
        } elseif ($anio == 2025 && $mes >= 1 && $mes <= 12) {
            $data2025[$mes] = $total;
            $total2025 += $total;
        }
    }
}

$conn->close();

// Preparar datos para JavaScript
$mesesCompletos = array(
    1 => "Enero", 2 => "Febrero", 3 => "Marzo", 4 => "Abril", 
    5 => "Mayo", 6 => "Junio", 7 => "Julio", 8 => "Agosto",
    9 => "Septiembre", 10 => "Octubre", 11 => "Noviembre", 12 => "Diciembre"
);

// Crear array de datos combinados para el gráfico
$datosGrafico = array();
foreach ($mesesCompletos as $numMes => $nombreMes) {
    $datosGrafico[] = array(
        "mes" => $nombreMes,
        "2024" => $data2024[$numMes],
        "2025" => $data2025[$numMes],
        "total" => $data2024[$numMes] + $data2025[$numMes]
    );
}

// Convertir a JSON
$jsonDatos = json_encode($datosGrafico);
$jsonMeses = json_encode(array_values($mesesCompletos));

// Calcular promedios
$promedio2024 = $total2024 > 0 ? round($total2024 / 12, 1) : 0;
$promedio2025 = $total2025 > 0 ? round($total2025 / 12, 1) : 0;

// Encontrar mes con máximo y mínimo para cada año
$max2024 = max($data2024);
$min2024 = min(array_filter($data2024, function($val) { return $val > 0; })) ?: 0;
$max2025 = max($data2025);
$min2025 = min(array_filter($data2025, function($val) { return $val > 0; })) ?: 0;

$mesMax2024 = array_search($max2024, $data2024);
$mesMin2024 = array_search($min2024, $data2024);
$mesMax2025 = array_search($max2025, $data2025);
$mesMin2025 = array_search($min2025, $data2025);

// Verificar si se solicitó exportar a Excel
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    exportToExcelSimple();
    exit;
}

// Función para exportar a Excel (versión simple sin PhpSpreadsheet)
function exportToExcelSimple() {
    global $datosGrafico, $total2024, $total2025, $promedio2024, $promedio2025, $max2024, $min2024, $max2025, $min2025, $mesesCompletos, $mesMax2024, $mesMin2024, $mesMax2025, $mesMin2025;
    
    // Configurar cabeceras para descarga de Excel
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="reporte_temporal_' . date('Y-m-d_H-i') . '.xls"');
    header('Cache-Control: max-age=0');
    
    // Iniciar salida
    echo '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Reporte Temporal de Registros</title>
        <style>
            table {
                border-collapse: collapse;
                width: 100%;
                font-family: Arial, sans-serif;
            }
            th {
                background-color: #3498db;
                color: white;
                font-weight: bold;
                padding: 10px;
                text-align: center;
                border: 1px solid #ddd;
            }
            td {
                padding: 8px;
                border: 1px solid #ddd;
                text-align: center;
            }
            tr:nth-child(even) {
                background-color: #f9f9f9;
            }
            .titulo {
                font-size: 18px;
                font-weight: bold;
                text-align: center;
                background-color: #2c3e50;
                color: white;
                padding: 15px;
            }
            .subtitulo {
                text-align: center;
                padding: 5px;
                color: #7f8c8d;
            }
            .resumen {
                background-color: #ecf0f1;
                font-weight: bold;
            }
            .positivo {
                color: #27ae60;
                font-weight: bold;
            }
            .negativo {
                color: #e74c3c;
                font-weight: bold;
            }
            .encabezado-resumen {
                background-color: #34495e;
                color: white;
                font-weight: bold;
                text-align: center;
                padding: 12px;
            }
        </style>
    </head>
    <body>';
    
    echo '<table>';
    
    // Título del reporte
    echo '<tr><td colspan="7" class="titulo">REPORTE DE ANÁLISIS TEMPORAL DE REGISTROS</td></tr>';
    echo '<tr><td colspan="7" class="subtitulo">Generado el: ' . date('d/m/Y H:i:s') . '</td></tr>';
    echo '<tr><td colspan="7"></td></tr>';
    
    // Encabezados de la tabla de datos
    echo '<tr>
        <th>MES</th>
        <th>REGISTROS 2024</th>
        <th>REGISTROS 2025</th>
        <th>TOTAL</th>
        <th>DIFERENCIA</th>
        <th>VARIACIÓN %</th>
        <th>TENDENCIA</th>
    </tr>';
    
    // Datos por mes
    $totalGeneral = 0;
    foreach ($datosGrafico as $dato) {
        $diferencia = $dato['2025'] - $dato['2024'];
        $variacion = ($dato['2024'] > 0) ? round(($diferencia / $dato['2024']) * 100, 2) : 0;
        $totalGeneral += $dato['total'];
        
        // Determinar clase CSS para diferencia
        $claseDiferencia = '';
        $iconoTendencia = '';
        if ($diferencia > 0) {
            $claseDiferencia = 'positivo';
            $iconoTendencia = '▲';
        } elseif ($diferencia < 0) {
            $claseDiferencia = 'negativo';
            $iconoTendencia = '▼';
        } else {
            $iconoTendencia = '●';
        }
        
        echo '<tr>';
        echo '<td><strong>' . $dato['mes'] . '</strong></td>';
        echo '<td>' . $dato['2024'] . '</td>';
        echo '<td>' . $dato['2025'] . '</td>';
        echo '<td><strong>' . $dato['total'] . '</strong></td>';
        echo '<td class="' . $claseDiferencia . '">' . ($diferencia > 0 ? '+' : '') . $diferencia . '</td>';
        echo '<td class="' . $claseDiferencia . '">' . ($variacion > 0 ? '+' : '') . $variacion . '%</td>';
        echo '<td>' . $iconoTendencia . '</td>';
        echo '</tr>';
    }
    
    // Fila de totales
    $diferenciaTotal = $total2025 - $total2024;
    $variacionTotal = ($total2024 > 0) ? round(($diferenciaTotal / $total2024) * 100, 2) : 0;
    $claseTotal = $diferenciaTotal > 0 ? 'positivo' : ($diferenciaTotal < 0 ? 'negativo' : '');
    
    echo '<tr class="resumen">';
    echo '<td><strong>TOTAL</strong></td>';
    echo '<td><strong>' . $total2024 . '</strong></td>';
    echo '<td><strong>' . $total2025 . '</strong></td>';
    echo '<td><strong>' . $totalGeneral . '</strong></td>';
    echo '<td class="' . $claseTotal . '"><strong>' . ($diferenciaTotal > 0 ? '+' : '') . $diferenciaTotal . '</strong></td>';
    echo '<td class="' . $claseTotal . '"><strong>' . ($variacionTotal > 0 ? '+' : '') . $variacionTotal . '%</strong></td>';
    echo '<td>' . ($diferenciaTotal > 0 ? '▲' : ($diferenciaTotal < 0 ? '▼' : '●')) . '</td>';
    echo '</tr>';
    
    // Espacio antes de las estadísticas
    echo '<tr><td colspan="7" style="height: 20px;"></td></tr>';
    
    // Encabezado de estadísticas
    echo '<tr><td colspan="7" class="encabezado-resumen">ESTADÍSTICAS RESUMEN</td></tr>';
    
    // Estadísticas por año
    echo '<tr class="resumen">';
    echo '<td colspan="3" style="text-align: right;"><strong>ESTADÍSTICAS 2024:</strong></td>';
    echo '<td colspan="4" style="text-align: left;">';
    echo 'Total: ' . $total2024 . ' registros | ';
    echo 'Promedio: ' . $promedio2024 . ' | ';
    echo 'Máximo: ' . $max2024 . ' (' . ($mesesCompletos[$mesMax2024] ?? 'N/A') . ') | ';
    echo 'Mínimo: ' . $min2024 . ' (' . ($mesesCompletos[$mesMin2024] ?? 'N/A') . ')';
    echo '</td>';
    echo '</tr>';
    
    echo '<tr class="resumen">';
    echo '<td colspan="3" style="text-align: right;"><strong>ESTADÍSTICAS 2025:</strong></td>';
    echo '<td colspan="4" style="text-align: left;">';
    echo 'Total: ' . $total2025 . ' registros | ';
    echo 'Promedio: ' . $promedio2025 . ' | ';
    echo 'Máximo: ' . $max2025 . ' (' . ($mesesCompletos[$mesMax2025] ?? 'N/A') . ') | ';
    echo 'Mínimo: ' . $min2025 . ' (' . ($mesesCompletos[$mesMin2025] ?? 'N/A') . ')';
    echo '</td>';
    echo '</tr>';
    
    // Análisis comparativo
    echo '<tr><td colspan="7" class="encabezado-resumen">ANÁLISIS COMPARATIVO</td></tr>';
    
    // Mes con mayor actividad total
    $mesMayorActividad = '';
    $maxActividad = 0;
    foreach ($datosGrafico as $dato) {
        if ($dato['total'] > $maxActividad) {
            $maxActividad = $dato['total'];
            $mesMayorActividad = $dato['mes'];
        }
    }
    
    // Mes con mayor diferencia positiva
    $mesMayorCrecimiento = '';
    $maxCrecimiento = 0;
    foreach ($datosGrafico as $dato) {
        $crecimiento = $dato['2025'] - $dato['2024'];
        if ($crecimiento > $maxCrecimiento) {
            $maxCrecimiento = $crecimiento;
            $mesMayorCrecimiento = $dato['mes'];
        }
    }
    
    // Mes con mayor disminución
    $mesMayorDisminucion = '';
    $maxDisminucion = 0;
    foreach ($datosGrafico as $dato) {
        $disminucion = $dato['2024'] - $dato['2025'];
        if ($disminucion > $maxDisminucion) {
            $maxDisminucion = $disminucion;
            $mesMayorDisminucion = $dato['mes'];
        }
    }
    
    echo '<tr>';
    echo '<td colspan="3"><strong>Mes con mayor actividad:</strong></td>';
    echo '<td colspan="4">' . $mesMayorActividad . ' (' . $maxActividad . ' registros)</td>';
    echo '</tr>';
    
    echo '<tr>';
    echo '<td colspan="3"><strong>Mes con mayor crecimiento:</strong></td>';
    echo '<td colspan="4" class="positivo">' . ($mesMayorCrecimiento ? $mesMayorCrecimiento . ' (+' . $maxCrecimiento . ' registros)' : 'Sin crecimiento') . '</td>';
    echo '</tr>';
    
    echo '<tr>';
    echo '<td colspan="3"><strong>Mes con mayor disminución:</strong></td>';
    echo '<td colspan="4" class="negativo">' . ($mesMayorDisminucion ? $mesMayorDisminucion . ' (-' . $maxDisminucion . ' registros)' : 'Sin disminución') . '</td>';
    echo '</tr>';
    
    echo '<tr>';
    echo '<td colspan="3"><strong>Promedio mensual combinado:</strong></td>';
    echo '<td colspan="4">' . round(($total2024 + $total2025) / 24, 1) . ' registros/mes</td>';
    echo '</tr>';
    
    // Pie de página
    echo '<tr><td colspan="7" style="height: 20px;"></td></tr>';
    echo '<tr><td colspan="7" style="text-align: center; color: #7f8c8d; font-size: 12px; padding: 10px;">';
    echo 'Reporte generado automáticamente - Sistema Jurídico';
    echo '</td></tr>';
    
    echo '</table>';
    echo '</body></html>';
    
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análisis Temporal de Registros</title>
    
    <!-- Chart.js (Alternativa a amCharts - más ligera) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
    
    <!-- HTML2Canvas para exportar gráfico a imagen -->
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 2.2rem;
        }
        
        .subtitle {
            color: #7f8c8d;
            font-size: 1.1rem;
        }
        
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.3rem;
        }
        
        .card h3 i {
            color: #3498db;
        }
        
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .stat-item {
            text-align: center;
            padding: 15px;
            border-radius: 10px;
            background: #f8f9fa;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }
        
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            height: 600px;
        }
        
        .chart-title {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .controls {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .control-btn {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .control-btn:hover {
            background: #2980b9;
            transform: scale(1.05);
        }
        
        .control-btn.active {
            background: #2c3e50;
        }
        
        .export-btn {
            background: #27ae60;
        }
        
        .export-btn:hover {
            background: #219653;
        }
        
        .insights {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .insight-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .insight-card h4 {
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .insight-list {
            list-style: none;
        }
        
        .insight-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .insight-list li:last-child {
            border-bottom: none;
        }
        
        .trend-up {
            color: #27ae60;
            font-weight: bold;
        }
        
        .trend-down {
            color: #e74c3c;
            font-weight: bold;
        }
        
        .difference-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-left: 10px;
        }
        
        .badge-positive {
            background: #d5f4e6;
            color: #27ae60;
        }
        
        .badge-negative {
            background: #fadbd8;
            color: #e74c3c;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        /* Estilo para el modal de exportación */
        .export-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .export-modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 500px;
            width: 90%;
            text-align: center;
        }
        
        .export-options {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .export-option-btn {
            padding: 15px 25px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            min-width: 120px;
        }
        
        .export-option-btn.excel {
            background: #27ae60;
        }
        
        .export-option-btn.excel:hover {
            background: #219653;
        }
        
        .export-option-btn.jpg {
            background: #e74c3c;
        }
        
        .export-option-btn.jpg:hover {
            background: #c0392b;
        }
        
        .export-loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
            color: white;
            font-size: 1.2rem;
            flex-direction: column;
            gap: 20px;
        }
        
        .export-loading i {
            font-size: 3rem;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
            
            .chart-container {
                height: 400px;
            }
            
            .stat-grid {
                grid-template-columns: 1fr;
            }
            
            .controls {
                flex-direction: column;
            }
            
            .control-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-chart-line"></i> Análisis Temporal de Registros</h1>
            <p class="subtitle">Comportamiento mensual comparativo entre 2024 y 2025</p>
            <div style="margin-top: 15px;">
                <button class="control-btn export-btn" onclick="showExportModal()">
                    <i class="fas fa-download"></i> Exportar Reporte
                </button>
            </div>
        </div>
        
        <!-- Modal para opciones de exportación -->
        <div id="exportModal" class="export-modal">
            <div class="export-modal-content">
                <h3><i class="fas fa-file-export"></i> Exportar Reporte</h3>
                <p>Seleccione el formato de exportación:</p>
                
                <div class="export-options">
                    <button class="export-option-btn excel" onclick="exportToExcel()">
                        <i class="fas fa-file-excel"></i>
                        <span>Exportar a Excel</span>
                        <small>Datos completos (.xls)</small>
                    </button>
                    
                    <button class="export-option-btn jpg" onclick="exportChartToImage()">
                        <i class="fas fa-file-image"></i>
                        <span>Exportar Gráfico</span>
                        <small>Imagen JPG</small>
                    </button>
                    
                    <button class="control-btn" onclick="hideExportModal()" style="margin-top: 15px;">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                </div>
                
                <div style="margin-top: 20px; font-size: 12px; color: #7f8c8d;">
                    <p><i class="fas fa-info-circle"></i> El archivo Excel incluye todos los datos y estadísticas</p>
                </div>
            </div>
        </div>
        
        <!-- Pantalla de carga para exportación -->
        <div id="exportLoading" class="export-loading">
            <i class="fas fa-spinner"></i>
            <div id="loadingMessage">Generando archivo de exportación...</div>
        </div>
        
        <div class="dashboard">
            <div class="card">
                <h3><i class="fas fa-calendar-alt"></i> Resumen 2024</h3>
                <div class="stat-grid">
                    <div class="stat-item">
                        <div class="stat-number" style="color: #3498db;"><?php echo $total2024; ?></div>
                        <div class="stat-label">Total Registros</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" style="color: #3498db;"><?php echo $promedio2024; ?></div>
                        <div class="stat-label">Promedio Mensual</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" style="color: #27ae60;"><?php echo $max2024; ?></div>
                        <div class="stat-label">Máximo (<?php echo $mesesCompletos[$mesMax2024] ?? 'N/A'; ?>)</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" style="color: #e74c3c;"><?php echo $min2024; ?></div>
                        <div class="stat-label">Mínimo (<?php echo $mesesCompletos[$mesMin2024] ?? 'N/A'; ?>)</div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-calendar-alt"></i> Resumen 2025</h3>
                <div class="stat-grid">
                    <div class="stat-item">
                        <div class="stat-number" style="color: #e67e22;"><?php echo $total2025; ?></div>
                        <div class="stat-label">Total Registros</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" style="color: #e67e22;"><?php echo $promedio2025; ?></div>
                        <div class="stat-label">Promedio Mensual</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" style="color: #27ae60;"><?php echo $max2025; ?></div>
                        <div class="stat-label">Máximo (<?php echo $mesesCompletos[$mesMax2025] ?? 'N/A'; ?>)</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" style="color: #e74c3c;"><?php echo $min2025; ?></div>
                        <div class="stat-label">Mínimo (<?php echo $mesesCompletos[$mesMin2025] ?? 'N/A'; ?>)</div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-chart-bar"></i> Comparación Anual</h3>
                <div class="stat-grid">
                    <div class="stat-item">
                        <div class="stat-number" style="color: #9b59b6;">
                            <?php echo $total2024 + $total2025; ?>
                        </div>
                        <div class="stat-label">Total General</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" style="color: <?php echo $total2025 > $total2024 ? '#27ae60' : '#e74c3c'; ?>;">
                            <?php 
                                $diferencia = $total2025 - $total2024;
                                echo ($diferencia > 0 ? '+' : '') . $diferencia;
                            ?>
                        </div>
                        <div class="stat-label">Diferencia 2025-2024</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" style="color: #f39c12;">
                            <?php 
                                $porcentaje = $total2024 > 0 ? round(($diferencia / $total2024) * 100, 1) : 0;
                                echo ($porcentaje > 0 ? '+' : '') . $porcentaje . '%';
                            ?>
                        </div>
                        <div class="stat-label">Variación %</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" style="color: #1abc9c;">
                            <?php echo round(($total2024 + $total2025) / 24, 1); ?>
                        </div>
                        <div class="stat-label">Promedio Global</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="chart-container">
            <div class="chart-title">
                <i class="fas fa-chart-area"></i> Tendencia Mensual de Registros
            </div>
            
            <div class="controls">
                <button class="control-btn active" onclick="changeChartType('line')">
                    <i class="fas fa-chart-line"></i> Gráfico de Líneas
                </button>
                <button class="control-btn" onclick="changeChartType('bar')">
                    <i class="fas fa-chart-bar"></i> Gráfico de Barras
                </button>
                <button class="control-btn" onclick="toggleDataset(0)">
                    <i class="fas fa-eye"></i> Mostrar/Ocultar 2024
                </button>
                <button class="control-btn" onclick="toggleDataset(1)">
                    <i class="fas fa-eye"></i> Mostrar/Ocultar 2025
                </button>
                <button class="control-btn" onclick="resetZoom()">
                    <i class="fas fa-search-minus"></i> Restablecer Zoom
                </button>
            </div>
            
            <canvas id="temporalChart"></canvas>
        </div>
        
        <div class="insights">
            <div class="insight-card">
                <h4><i class="fas fa-lightbulb"></i> Hallazgos Clave</h4>
                <ul class="insight-list">
                    <?php
                    // Generar insights automáticamente
                    $meses = array_values($mesesCompletos);
                    
                    // Insight 1: Mes con mayor actividad
                    $mesTotalMax = 0;
                    $mesTotalMaxIndex = 0;
                    for ($i = 0; $i < 12; $i++) {
                        $totalMes = $data2024[$i+1] + $data2025[$i+1];
                        if ($totalMes > $mesTotalMax) {
                            $mesTotalMax = $totalMes;
                            $mesTotalMaxIndex = $i;
                        }
                    }
                    
                    // Insight 2: Comparativa por mes
                    $mesesConDiferencia = [];
                    for ($i = 0; $i < 12; $i++) {
                        $diferenciaMes = $data2025[$i+1] - $data2024[$i+1];
                        if ($diferenciaMes != 0) {
                            $mesesConDiferencia[] = [
                                'mes' => $meses[$i],
                                'diferencia' => $diferenciaMes
                            ];
                        }
                    }
                    
                    // Ordenar por mayor diferencia
                    usort($mesesConDiferencia, function($a, $b) {
                        return abs($b['diferencia']) - abs($a['diferencia']);
                    });
                    ?>
                    
                    <li>
                        <span>Mes más activo:</span>
                        <strong><?php echo $meses[$mesTotalMaxIndex]; ?></strong>
                        <span class="difference-badge badge-positive">
                            <?php echo $mesTotalMax; ?> registros
                        </span>
                    </li>
                    
                    <li>
                        <span>Total 2024:</span>
                        <strong><?php echo $total2024; ?> registros</strong>
                    </li>
                    
                    <li>
                        <span>Total 2025:</span>
                        <strong><?php echo $total2025; ?> registros</strong>
                        <span class="difference-badge <?php echo $diferencia > 0 ? 'badge-positive' : 'badge-negative'; ?>">
                            <?php echo ($diferencia > 0 ? '+' : '') . $diferencia; ?>
                        </span>
                    </li>
                    
                    <?php if (!empty($mesesConDiferencia)): ?>
                    <li>
                        <span>Mayor variación:</span>
                        <strong><?php echo $mesesConDiferencia[0]['mes']; ?></strong>
                        <span class="difference-badge <?php echo $mesesConDiferencia[0]['diferencia'] > 0 ? 'badge-positive' : 'badge-negative'; ?>">
                            <?php echo ($mesesConDiferencia[0]['diferencia'] > 0 ? '+' : '') . $mesesConDiferencia[0]['diferencia']; ?>
                        </span>
                    </li>
                    <?php endif; ?>
                    
                    <li>
                        <span>Promedio combinado:</span>
                        <strong><?php echo round(($total2024 + $total2025) / 24, 1); ?> por mes</strong>
                    </li>
                </ul>
            </div>
            
            <div class="insight-card">
                <h4><i class="fas fa-chart-line"></i> Tendencias por Mes</h4>
                <ul class="insight-list">
                    <?php
                    // Mostrar los 5 meses con mayores diferencias
                    $contador = 0;
                    foreach ($mesesConDiferencia as $item) {
                        if ($contador < 5) {
                            $clase = $item['diferencia'] > 0 ? 'trend-up' : 'trend-down';
                            $icono = $item['diferencia'] > 0 ? '↑' : '↓';
                            echo '<li>';
                            echo '<span>' . $item['mes'] . '</span>';
                            echo '<span class="' . $clase . '">' . $icono . ' ' . abs($item['diferencia']) . '</span>';
                            echo '</li>';
                            $contador++;
                        }
                    }
                    
                    if (count($mesesConDiferencia) == 0) {
                        echo '<li><span>No hay diferencias significativas entre años</span></li>';
                    }
                    ?>
                </ul>
            </div>
            
            <div class="insight-card">
                <h4><i class="fas fa-info-circle"></i> Estadísticas Adicionales</h4>
                <ul class="insight-list">
                    <li>
                        <span>Meses con datos en 2024:</span>
                        <strong><?php echo count(array_filter($data2024)); ?>/12</strong>
                    </li>
                    <li>
                        <span>Meses con datos en 2025:</span>
                        <strong><?php echo count(array_filter($data2025)); ?>/12</strong>
                    </li>
                    <li>
                        <span>Diferencia promedio mensual:</span>
                        <strong class="<?php echo $promedio2025 > $promedio2024 ? 'trend-up' : 'trend-down'; ?>">
                            <?php 
                                $diffPromedio = $promedio2025 - $promedio2024;
                                echo ($diffPromedio > 0 ? '+' : '') . round($diffPromedio, 1);
                            ?>
                        </strong>
                    </li>
                    <li>
                        <span>Estacionalidad:</span>
                        <strong>
                            <?php
                            // Simple análisis de estacionalidad
                            $mesesAltos = [];
                            for ($i = 0; $i < 12; $i++) {
                                $totalMes = $data2024[$i+1] + $data2025[$i+1];
                                if ($totalMes > ($total2024 + $total2025) / 12) {
                                    $mesesAltos[] = $meses[$i];
                                }
                            }
                            echo count($mesesAltos) > 6 ? 'Alta' : 'Moderada';
                            ?>
                        </strong>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p><i class="fas fa-database"></i> Datos actualizados al <?php echo date('d/m/Y H:i'); ?></p>
            <p>Gráfico interactivo - Use el mouse para explorar los datos</p>
            <p><small>Use las teclas 1/2 para mostrar/ocultar datasets, L/B para cambiar tipo, R para resetear zoom, Ctrl+E para exportar</small></p>
        </div>
    </div>

    <script>
        // Datos desde PHP
        const chartData = <?php echo $jsonDatos; ?>;
        const meses = <?php echo $jsonMeses; ?>;
        
        // Preparar datos para Chart.js
        const datos2024 = chartData.map(item => item['2024']);
        const datos2025 = chartData.map(item => item['2025']);
        
        let chart;
        let currentChartType = 'line';
        
        // Configuración del gráfico
        const config = {
            type: 'line',
            data: {
                labels: meses,
                datasets: [
                    {
                        label: '2024',
                        data: datos2024,
                        borderColor: '#3498db',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#3498db',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 8
                    },
                    {
                        label: '2025',
                        data: datos2025,
                        borderColor: '#e67e22',
                        backgroundColor: 'rgba(230, 126, 34, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#e67e22',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 14,
                                family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                            },
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleFont: {
                            size: 14,
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                        },
                        bodyFont: {
                            size: 14,
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                        },
                        padding: 12,
                        cornerRadius: 6,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.parsed.y + ' registros';
                                return label;
                            },
                            afterLabel: function(context) {
                                const datasetIndex = context.datasetIndex;
                                const dataIndex = context.dataIndex;
                                let otherValue;
                                
                                if (datasetIndex === 0) {
                                    otherValue = datos2025[dataIndex];
                                } else {
                                    otherValue = datos2024[dataIndex];
                                }
                                
                                const diferencia = context.parsed.y - otherValue;
                                const porcentaje = otherValue > 0 ? 
                                    ((diferencia / otherValue) * 100).toFixed(1) : 'N/A';
                                
                                if (diferencia !== 0) {
                                    return [
                                        `Diferencia: ${diferencia > 0 ? '+' : ''}${diferencia}`,
                                        `Variación: ${diferencia > 0 ? '+' : ''}${porcentaje}%`
                                    ];
                                }
                                return '';
                            }
                        }
                    },
                    zoom: {
                        zoom: {
                            wheel: {
                                enabled: true,
                            },
                            pinch: {
                                enabled: true
                            },
                            mode: 'x',
                            speed: 100
                        },
                        pan: {
                            enabled: true,
                            mode: 'x',
                            speed: 100
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Meses del Año',
                            font: {
                                size: 14,
                                weight: 'bold',
                                family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                            },
                            color: '#2c3e50'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Número de Registros',
                            font: {
                                size: 14,
                                weight: 'bold',
                                family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                            },
                            color: '#2c3e50'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            precision: 0
                        }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeInOutQuart'
                }
            }
        };
        
        // Inicializar gráfico
        window.onload = function() {
            const ctx = document.getElementById('temporalChart').getContext('2d');
            chart = new Chart(ctx, config);
        };
        
        // Funciones de control del gráfico
        function changeChartType(type) {
            currentChartType = type;
            chart.config.type = type;
            
            // Actualizar botones activos
            document.querySelectorAll('.control-btn').forEach(btn => {
                if (btn.textContent.includes('Gráfico')) {
                    btn.classList.remove('active');
                }
            });
            event.target.classList.add('active');
            
            // Ajustar configuración según tipo
            if (type === 'bar') {
                chart.data.datasets.forEach(dataset => {
                    dataset.fill = false;
                    dataset.tension = 0;
                });
            } else {
                chart.data.datasets.forEach(dataset => {
                    dataset.fill = true;
                    dataset.tension = 0.4;
                });
            }
            
            chart.update();
        }
        
        function toggleDataset(index) {
            const meta = chart.getDatasetMeta(index);
            meta.hidden = meta.hidden === null ? !chart.data.datasets[index].hidden : null;
            chart.data.datasets[index].hidden = meta.hidden;
            chart.update();
        }
        
        function resetZoom() {
            if (chart && chart.resetZoom) {
                chart.resetZoom();
            }
        }
        
        // Funciones de exportación
        function showExportModal() {
            document.getElementById('exportModal').style.display = 'flex';
        }
        
        function hideExportModal() {
            document.getElementById('exportModal').style.display = 'none';
        }
        
        function showLoading(message) {
            document.getElementById('loadingMessage').textContent = message;
            document.getElementById('exportLoading').style.display = 'flex';
        }
        
        function hideLoading() {
            document.getElementById('exportLoading').style.display = 'none';
        }
        
        function exportToExcel() {
            showLoading('Generando archivo Excel...');
            
            // Pequeña pausa para mostrar el mensaje de carga
            setTimeout(() => {
                window.location.href = '?export=excel';
                // Ocultar loading después de 2 segundos (por si la descarga falla)
                setTimeout(hideLoading, 2000);
            }, 500);
        }
        
        function exportChartToImage() {
            hideExportModal();
            showLoading('Capturando gráfico...');
            
            // Capturar el contenedor del gráfico
            const chartContainer = document.querySelector('.chart-container');
            
            // Configurar opciones para html2canvas
            const options = {
                scale: 2, // Mayor resolución
                useCORS: true,
                backgroundColor: '#ffffff',
                logging: false,
                onclone: function(clonedDoc) {
                    // Asegurarse de que el gráfico esté visible en el clon
                    const clonedChart = clonedDoc.querySelector('.chart-container');
                    if (clonedChart) {
                        clonedChart.style.boxShadow = 'none';
                    }
                }
            };
            
            // Capturar y convertir a imagen
            html2canvas(chartContainer, options).then(canvas => {
                hideLoading();
                
                // Convertir canvas a imagen JPG
                const image = canvas.toDataURL('image/jpeg', 1.0);
                
                // Crear enlace de descarga
                const link = document.createElement('a');
                const fileName = 'grafico_temporal_' + new Date().toISOString().slice(0,10) + '.jpg';
                link.download = fileName;
                link.href = image;
                
                // Simular clic para iniciar descarga
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                // Mostrar notificación de éxito
                showNotification('¡Gráfico exportado exitosamente!', 'success');
            }).catch(error => {
                hideLoading();
                showNotification('Error al generar la imagen: ' + error.message, 'error');
            });
        }
        
        function showNotification(message, type) {
            // Crear elemento de notificación
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#27ae60' : '#e74c3c'};
                color: white;
                padding: 15px 25px;
                border-radius: 8px;
                z-index: 1001;
                font-weight: bold;
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                animation: slideIn 0.3s ease-out;
                max-width: 300px;
            `;
            
            // Agregar estilos de animación
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes fadeOut {
                    from { opacity: 1; }
                    to { opacity: 0; }
                }
            `;
            document.head.appendChild(style);
            
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                ${message}
            `;
            
            document.body.appendChild(notification);
            
            // Remover notificación después de 3 segundos
            setTimeout(() => {
                notification.style.animation = 'fadeOut 0.3s ease-out';
                setTimeout(() => {
                    if (notification.parentNode) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }
        
        // Eventos del teclado para mejor control
        document.addEventListener('keydown', function(event) {
            switch(event.key) {
                case '1':
                    toggleDataset(0);
                    break;
                case '2':
                    toggleDataset(1);
                    break;
                case 'l':
                case 'L':
                    changeChartType('line');
                    break;
                case 'b':
                case 'B':
                    changeChartType('bar');
                    break;
                case 'r':
                case 'R':
                    resetZoom();
                    break;
                case 'Escape':
                    hideExportModal();
                    break;
                case 'e':
                case 'E':
                    if (event.ctrlKey || event.metaKey) {
                        event.preventDefault();
                        showExportModal();
                    }
                    break;
            }
        });
        
        // Cerrar modal al hacer clic fuera
        document.getElementById('exportModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideExportModal();
            }
        });
        
        // Generar reporte de diferencias en consola (para debugging)
        console.log("=== REPORTE DE ANÁLISIS TEMPORAL ===");
        console.log("Comparativa 2024 vs 2025 por mes:");
        
        meses.forEach((mes, index) => {
            const valor2024 = datos2024[index];
            const valor2025 = datos2025[index];
            const diferencia = valor2025 - valor2024;
            const porcentaje = valor2024 > 0 ? 
                ((diferencia / valor2024) * 100).toFixed(1) : 'N/A';
            
            console.log(`${mes}:`);
            console.log(`  2024: ${valor2024} registros`);
            console.log(`  2025: ${valor2025} registros`);
            console.log(`  Diferencia: ${diferencia > 0 ? '+' : ''}${diferencia}`);
            console.log(`  Variación: ${diferencia > 0 ? '+' : ''}${porcentaje}%`);
            console.log('---');
        });
        
        // Calcular estadísticas generales
        const total2024 = datos2024.reduce((a, b) => a + b, 0);
        const total2025 = datos2025.reduce((a, b) => a + b, 0);
        const diferenciaTotal = total2025 - total2024;
        const porcentajeTotal = total2024 > 0 ? 
            ((diferenciaTotal / total2024) * 100).toFixed(1) : 'N/A';
        
        console.log("\n=== ESTADÍSTICAS GENERALES ===");
        console.log(`Total 2024: ${total2024} registros`);
        console.log(`Total 2025: ${total2025} registros`);
        console.log(`Diferencia total: ${diferenciaTotal > 0 ? '+' : ''}${diferenciaTotal}`);
        console.log(`Variación total: ${diferenciaTotal > 0 ? '+' : ''}${porcentajeTotal}%`);
    </script>
</body>
</html>