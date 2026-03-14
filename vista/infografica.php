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

// Consultas para obtener estadísticas (solo de formulario)
$comunas_con_registros = $conn->query("SELECT COUNT(DISTINCT comuna) as comunas FROM formulario WHERE comuna IS NOT NULL AND comuna != ''")->fetch_assoc()['comunas'];

// Obtener la comuna con más casos
$comuna_mas_casos_result = $conn->query("SELECT comuna, COUNT(*) as total FROM formulario WHERE comuna IS NOT NULL AND comuna != '' GROUP BY comuna ORDER BY total DESC LIMIT 1");
$comuna_mas_casos = $comuna_mas_casos_result->fetch_assoc();
$comuna_mas_casos_nombre = $comuna_mas_casos ? $comuna_mas_casos['comuna'] : 'No hay datos';
$comuna_mas_casos_total = $comuna_mas_casos ? $comuna_mas_casos['total'] : 0;

// Consultas por sexo
$casos_mujeres = $conn->query("SELECT COUNT(*) as total FROM formulario WHERE sexo = 'Femenino'")->fetch_assoc()['total'];
$casos_hombres = $conn->query("SELECT COUNT(*) as total FROM formulario WHERE sexo = 'Masculino'")->fetch_assoc()['total'];
$porcentaje_mujeres = $total_formulario > 0 ? round(($casos_mujeres / $total_formulario) * 100, 1) : 0;
$porcentaje_hombres = $total_formulario > 0 ? round(($casos_hombres / $total_formulario) * 100, 1) : 0;

// Consulta para discapacidad
$casos_discapacidad = $conn->query("SELECT COUNT(*) as total FROM formulario WHERE discapacidad = 'SI'")->fetch_assoc()['total'];

// Consulta para población étnica
$poblacion_etnica = $conn->query("SELECT COUNT(*) as total FROM formulario WHERE grupo_etnico = 'SI'")->fetch_assoc()['total'];
$porcentaje_etnica = $total_formulario > 0 ? round(($poblacion_etnica / $total_formulario) * 100, 1) : 0;

// Consulta para orientaciones psicosociales
$orientaciones_psicosociales = $conn->query("SELECT COUNT(*) as total FROM formulario WHERE orientacion_psicosocial = 'SI'")->fetch_assoc()['total'];

// Consultas para las tablas de datos con las nuevas variables (solo de formulario)
$comuna_sexo = $conn->query("SELECT comuna, sexo, COUNT(*) as cantidad FROM formulario WHERE comuna IS NOT NULL AND comuna != '' AND sexo IS NOT NULL GROUP BY comuna, sexo ORDER BY comuna, sexo");

$etnia_sexo = $conn->query("SELECT grupo_etnico, otro_grupo_etnico, sexo, COUNT(*) as cantidad FROM formulario WHERE (grupo_etnico = 'SI' OR otro_grupo_etnico != 'NO' AND otro_grupo_etnico IS NOT NULL) AND sexo IS NOT NULL GROUP BY grupo_etnico, otro_grupo_etnico, sexo");

$discapacidad_comuna = $conn->query("SELECT comuna, discapacidad, descripcion_discapacidad, COUNT(*) as cantidad FROM formulario WHERE discapacidad = 'SI' AND comuna IS NOT NULL AND comuna != '' GROUP BY comuna, discapacidad, descripcion_discapacidad");

$situacion_riesgo = $conn->query("SELECT comuna, situacion_riesgo, COUNT(*) as cantidad FROM formulario WHERE situacion_riesgo IS NOT NULL AND situacion_riesgo != '' AND comuna IS NOT NULL AND comuna != '' GROUP BY comuna, situacion_riesgo");

$presuntos_autores = $conn->query("SELECT comuna, presuntos_autores, COUNT(*) as cantidad FROM formulario WHERE presuntos_autores IS NOT NULL AND presuntos_autores != '' AND comuna IS NOT NULL AND comuna != '' GROUP BY comuna, presuntos_autores");

$victimas = $conn->query("SELECT comuna, victima, COUNT(*) as cantidad FROM formulario WHERE victima IS NOT NULL AND victima != '' AND comuna IS NOT NULL AND comuna != '' GROUP BY comuna, victima");

$orientacion_psicosocial = $conn->query("SELECT comuna, orientacion_psicosocial, COUNT(*) as cantidad FROM formulario WHERE orientacion_psicosocial IS NOT NULL AND orientacion_psicosocial != '' AND comuna IS NOT NULL AND comuna != '' GROUP BY comuna, orientacion_psicosocial");

// Nuevas consultas para las variables adicionales 
$estado_civil = $conn->query("SELECT estado_civil, COUNT(*) as cantidad FROM formulario WHERE estado_civil IS NOT NULL AND estado_civil != '' GROUP BY estado_civil");
$territorio = $conn->query("SELECT territorio, COUNT(*) as cantidad FROM formulario WHERE territorio IS NOT NULL AND territorio != '' GROUP BY territorio");

$presencia_territorio = $conn->query("SELECT presencia_en_territorio, COUNT(*) as cantidad FROM formulario WHERE presencia_en_territorio IS NOT NULL AND presencia_en_territorio != '' GROUP BY presencia_en_territorio");
$remision_caso = $conn->query("SELECT remision_caso, COUNT(*) as cantidad FROM formulario WHERE remision_caso IS NOT NULL AND remision_caso != '' GROUP BY remision_caso");
$entidad_remision = $conn->query("SELECT entidad_remision, COUNT(*) as cantidad FROM formulario WHERE entidad_remision IS NOT NULL AND entidad_remision != '' GROUP BY entidad_remision");

// Consulta para obtener datos para el gráfico general 
$datos_grafico = [];
$categorias = ['sexo', 'comuna', 'estado_civil', 'grupo_etnico', 'discapacidad', 'victima', 'situacion_riesgo', 'presuntos_autores', 'presencia_en_territorio', 'remision_caso', 'entidad_remision', 'orientacion_psicosocial'];

foreach ($categorias as $categoria) {
    $resultado = $conn->query("SELECT $categoria as categoria, COUNT(*) as cantidad FROM formulario WHERE $categoria IS NOT NULL AND $categoria != '' GROUP BY $categoria");
    $datos_grafico[$categoria] = [];
    while ($fila = $resultado->fetch_assoc()) {
        // Limpiar y formatear los valores para el gráfico
        $fila['categoria'] = $fila['categoria'] ?: 'No especificado';
        $datos_grafico[$categoria][] = $fila;
    }
}

// Preparar datos para el gráfico amCharts
$datos_grafico_json = json_encode($datos_grafico);

// Cerrar conexión
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infografía Ejecutiva - Secretaría de Paz y Cultura Ciudadana</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <!-- Incluir amCharts -->
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    <style>
        :root {
            --color-primary: #1A5276;
            --color-secondary: #2E86C1;
            --color-accent: #F39C12;
            --color-light: #EBF5FB;
            --color-dark: #154360;
            --color-success: #27AE60;
            --color-warning: #E67E22;
            --color-danger: #CB4335;
            --color-purple: #8E44AD;
            --color-pink: #E83E8C;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        
        .controls {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .btn {
            background-color: var(--color-primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            margin: 0 10px;
        }
        
        .btn:hover {
            background-color: var(--color-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-download {
            background-color: var(--color-success);
        }
        
        .btn-reset {
            background-color: var(--color-warning);
        }
        
        .infographic-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: white;
            padding: 25px;
            display: flex;
            align-items: center;
            position: relative;
        }
        
        .logo {
            width: 100px;
            height: 100px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }
        
        .logo-placeholder {
            font-size: 40px;
            color: var(--color-primary);
            font-weight: bold;
        }
        
        .header-text {
            flex: 1;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 5px;
            font-weight: 700;
        }
        
        .header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .divider {
            height: 4px;
            background: linear-gradient(90deg, var(--color-accent), transparent);
            margin: 5px 0 15px;
        }
        
        .report-title {
            text-align: center;
            padding: 25px;
            background-color: var(--color-light);
        }
        
        .report-title h2 {
            color: var(--color-primary);
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .report-title p {
            color: var(--color-dark);
            font-size: 16px;
        }
        
        .content-section {
            padding: 25px;
        }
        
        .section-title {
            background-color: var(--color-light);
            padding: 12px 20px;
            border-left: 5px solid var(--color-secondary);
            margin-bottom: 20px;
            color: var(--color-dark);
            font-weight: 600;
            font-size: 20px;
        }
        
        .executive-summary {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid var(--color-success);
        }
        
        .stats-highlights {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
            border-top: 5px solid var(--color-secondary);
        }
        
        .stat-card.primary {
            border-top-color: var(--color-primary);
        }
        
        .stat-card.accent {
            border-top-color: var(--color-accent);
        }
        
        .stat-card.success {
            border-top-color: var(--color-success);
        }
        
        .stat-card.warning {
            border-top-color: var(--color-warning);
        }
        
        .stat-card.danger {
            border-top-color: var(--color-danger);
        }
        
        .stat-card.purple {
            border-top-color: var(--color-purple);
        }
        
        .stat-card.pink {
            border-top-color: var(--color-pink);
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: var(--color-primary);
            margin: 10px 0;
        }
        
        .stat-label {
            color: var(--color-dark);
            font-size: 16px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }
        
        .data-table th {
            background-color: var(--color-primary);
            color: white;
            padding: 15px;
            text-align: left;
        }
        
        .data-table tr:nth-child(even) {
            background-color: var(--color-light);
        }
        
        .data-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        
        .observations {
            background-color: #FFF9E6;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            border-left: 4px solid var(--color-warning);
        }
        
        .footer {
            background-color: var(--color-dark);
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }
        
        .chart-container {
            height: 500px;
            margin: 30px 0;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            position: relative;
        }
        
        .chart-controls {
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
        }
        
        .chart-select {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: white;
            font-size: 16px;
            color: var(--color-dark);
        }
        
        .data-tabs {
            margin: 20px 0;
        }
        
        .tab-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .tab-btn {
            padding: 10px 20px;
            background-color: #e9ecef;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .tab-btn.active {
            background-color: var(--color-primary);
            color: white;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .logo {
                margin-right: 0;
                margin-bottom: 15px;
            }
            
            .stats-highlights {
                grid-template-columns: 1fr;
            }
            
            .btn {
                margin-bottom: 10px;
                width: 100%;
            }
            
            .controls {
                display: flex;
                flex-direction: column;
            }
            
            .tab-buttons {
                flex-direction: column;
            }
            
            .chart-container {
                height: 400px;
            }
        }
        
        /* Estilos para impresión/PDF */
        @media print {
            .controls {
                display: none;
            }
            
            body {
                padding: 0;
                background: white;
            }
            
            .infographic-container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .chart-container {
                height: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="controls">
        <button class="btn btn-download" id="download-pdf">Descargar como PDF</button>
        <button class="btn btn-reset" id="reset-view">Restablecer Vista</button>
    </div>

    <div id="infografia" class="infographic-container">
        <div class="header">
            <div class="logo">
                <div class="logo-placeholder">SP</div>
            </div>
            <div class="header-text">
                <h1>SECRETARÍA DE PAZ Y CULTURA CIUDADANA DE CALI</h1>
                <p>Ruta Distrital de Atención, Prevención y Protección de DDHH</p>
            </div>
        </div>
        
        <div class="report-title">
            <h2>INFORME EJECUTIVO COMPLETO</h2>
            <p>Análisis integral de datos de derechos humanos</p>
            <p>Fecha de generación: <span id="current-date"></span></p>
        </div>
        
        <div class="content-section">
            <div class="section-title">RESUMEN EJECUTIVO</div>
            <div class="executive-summary">
                <p>Este informe presenta un análisis integral de los datos del Sistema de Información de la Ruta Distrital de Atención, Prevención y Protección de DDHH. Incluye información desagregada por comuna, sexo, grupo étnico, discapacidad, situación de riesgo, presuntos autores, víctimas y orientación psicosocial. El análisis de estos datos permite identificar patrones demográficos y territoriales en la afectación de derechos humanos en el distrito de Santiago de Cali, fundamentales para la toma de decisiones informadas y el diseño de políticas públicas con enfoque diferencial.</p>
                <p><strong>Nota:</strong> El total de registros incluye datos de recolectados a traves del formulario de atención de casos a traves de formatos oficiales. Las estadísticas detalladas y gráficos se basan únicamente en dicha información, los datos de registro de "Otras Fuentes" no se ha tenido en cuenta en la desagregación de variables, solamente en la sumatoria de casos.</p>
            </div>
            
            <div class="section-title">DATOS DESTACADOS</div>
            <div class="stats-highlights">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_registros; ?></div>
                    <div class="stat-label">TOTAL DE REGISTROS (Formulario + Fuentes)</div>
                </div>
                <div class="stat-card primary">
                    <div class="stat-number"><?php echo $comunas_con_registros; ?></div>
                    <div class="stat-label">COMUNAS CON REGISTROS</div>
                </div>
                <div class="stat-card accent">
                    <div class="stat-number"><?php echo $comuna_mas_casos_nombre; ?></div>
                    <div class="stat-label">COMUNA CON MÁS CASOS (<?php echo $comuna_mas_casos_total; ?>)</div>
                </div>
                <div class="stat-card success">
                    <div class="stat-number"><?php echo $porcentaje_mujeres; ?>%</div>
                    <div class="stat-label">CASOS EN MUJERES</div>
                </div>
                <div class="stat-card warning">
                    <div class="stat-number"><?php echo $porcentaje_hombres; ?>%</div>
                    <div class="stat-label">CASOS EN HOMBRES</div>
                </div>
                <div class="stat-card danger">
                    <div class="stat-number"><?php echo $casos_discapacidad; ?></div>
                    <div class="stat-label">CASOS CON DISCAPACIDAD</div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-number"><?php echo $porcentaje_etnica; ?>%</div>
                    <div class="stat-label">POBLACIÓN ÉTNICA</div>
                </div>
                <div class="stat-card pink">
                    <div class="stat-number"><?php echo $orientaciones_psicosociales; ?></div>
                    <div class="stat-label">ORIENTACIONES PSICOSOCIALES</div>
                </div>
            </div>
            
            <div class="section-title">VISIÓN GENERAL DE DATOS</div>
            
            <div class="chart-controls">
                <select id="chart-category" class="chart-select">
                    <option value="sexo">Distribución por Sexo</option>
                    <option value="comuna">Distribución por Comuna</option>
                    <option value="estado_civil">Distribución por Estado Civil</option>
                    <option value="grupo_etnico">Distribución por Grupo Étnico</option>
                    <option value="discapacidad">Distribución por Discapacidad</option>
                    <option value="victima">Distribución por Tipo de Víctima</option>
                    <option value="situacion_riesgo">Distribución por Situación de Riesgo</option>
                    <option value="presuntos_autores">Distribución por Presuntos Autores</option>
                    <option value="presencia_en_territorio">Distribución por Presencia en Territorio</option>
                    <option value="remision_caso">Distribución por Remisión de Caso</option>
                    <option value="entidad_remision">Distribución por Entidad de Remisión</option>
                    <option value="orientacion_psicosocial">Distribución por Orientación Psicosocial</option>
                </select>
            </div>
            
            <div class="chart-container">
                <div id="chartdiv" style="width: 100%; height: 100%;"></div>
            </div>
            
            <div class="data-tabs">
                <div class="tab-buttons">
                    <button class="tab-btn active" data-tab="tab1">Comuna x Sexo</button>
                    <button class="tab-btn" data-tab="tab2">Étnia x Sexo</button>
                    <button class="tab-btn" data-tab="tab3">Discapacidad</button>
                    <button class="tab-btn" data-tab="tab4">Situación Riesgo</button>
                    <button class="tab-btn" data-tab="tab5">Presuntos Autores</button>
                    <button class="tab-btn" data-tab="tab6">Víctimas</button>
                    <button class="tab-btn" data-tab="tab7">Orientación Psicosocial</button>
                    <button class="tab-btn" data-tab="tab8">Estado Civil</button>
                    <button class="tab-btn" data-tab="tab9">Territorio</button>
                    <button class="tab-btn" data-tab="tab11">Presencia Territorio</button>
                    <button class="tab-btn" data-tab="tab12">Remisión Caso</button>
                    <button class="tab-btn" data-tab="tab13">Entidad Remisión</button>
                </div>
                
                <div class="tab-content active" id="tab1-content">
                    <h3>Distribución por Comuna y Sexo</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Comuna</th>
                                <th>Sexo</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($comuna_sexo->num_rows > 0) {
                                while($row = $comuna_sexo->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['comuna']."</td>
                                        <td>".$row['sexo']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab2-content">
                    <h3>Distribución por Grupo Étnico y Sexo</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Grupo Étnico</th>
                                <th>Sexo</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($etnia_sexo->num_rows > 0) {
                                while($row = $etnia_sexo->fetch_assoc()) {
                                    $grupo_etnico = ($row['grupo_etnico'] == 'SI') ? $row['otro_grupo_etnico'] : 'No especificado';
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$grupo_etnico."</td>
                                        <td>".$row['sexo']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab3-content">
                    <h3>Distribución de Discapacidad por Comuna</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Comuna</th>
                                <th>Discapacidad</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($discapacidad_comuna->num_rows > 0) {
                                while($row = $discapacidad_comuna->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['comuna']."</td>
                                        <td>".$row['descripcion_discapacidad']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab4-content">
                    <h3>Distribución de Situación de Riesgo por Comuna</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Comuna</th>
                                <th>Situación de Riesgo</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($situacion_riesgo->num_rows > 0) {
                                while($row = $situacion_riesgo->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['comuna']."</td>
                                        <td>".$row['situacion_riesgo']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab5-content">
                    <h3>Distribución de Presuntos Autores por Comuna</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Comuna</th>
                                <th>Presuntos Autores</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($presuntos_autores->num_rows > 0) {
                                while($row = $presuntos_autores->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['comuna']."</td>
                                        <td>".$row['presuntos_autores']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab6-content">
                    <h3>Distribución de Víctimas por Comuna</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Comuna</th>
                                <th>Víctima</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($victimas->num_rows > 0) {
                                while($row = $victimas->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['comuna']."</td>
                                        <td>".$row['victima']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab7-content">
                    <h3>Distribución de Orientación Psicosocial por Comuna</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Comuna</th>
                                <th>Orientación Psicosocial</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($orientacion_psicosocial->num_rows > 0) {
                                while($row = $orientacion_psicosocial->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['comuna']."</td>
                                        <td>".$row['orientacion_psicosocial']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab8-content">
                    <h3>Distribución por Estado Civil</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Estado Civil</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($estado_civil->num_rows > 0) {
                                while($row = $estado_civil->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['estado_civil']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab9-content">
                    <h3>Distribución por Territorio</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Territorio</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($territorio->num_rows > 0) {
                                while($row = $territorio->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['territorio']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab10-content">
                    <h3>Distribución por Materialización</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Materialización</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($materializacion->num_rows > 0) {
                                while($row = $materializacion->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab11-content">
                    <h3>Distribución por Presencia en Territorio</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Presencia en Territorio</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($presencia_territorio->num_rows > 0) {
                                while($row = $presencia_territorio->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['presencia_en_territorio']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab12-content">
                    <h3>Distribución por Remisión de Caso</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Remisión de Caso</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($remision_caso->num_rows > 0) {
                                while($row = $remision_caso->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['remision_caso']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="tab-content" id="tab13-content">
                    <h3>Distribución por Entidad de Remisión</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Entidad de Remisión</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($entidad_remision->num_rows > 0) {
                                while($row = $entidad_remision->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_formulario) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['entidad_remision']."</td>
                                        <td>".$row['cantidad']."</td>
                                        <td>".$porcentaje."%</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'>No hay datos disponibles</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="observations">
                <h3>OBSERVACIONES </h3>
                <p>Los datos presentados en este informe corresponden a los registros del Sistema de Información de la Ruta Distrital de Atención, Prevención y Protección de DDHH. Este reporte ha sido generado automáticamente y debe ser utilizado como herramienta de análisis para la toma de decisiones informadas en materia de derechos humanos.</p>
                <p><strong>Nota:</strong> El total de registros incluye datos de las tablas 'formulario' y 'tbl_fuentes'. Las estadísticas detalladas y gráficos se basan únicamente en la tabla 'formulario'.</p>
                <p>Se recomienda focalizar acciones en las comunas con mayor número de casos, considerando los enfoques diferenciales de género, étnico y de discapacidad identificados en el análisis. Es fundamental fortalecer las estrategias de prevención en los territorios con mayor presencia de situaciones de riesgo y presuntos autores de vulneraciones.</p>
            
            </div>

            <div class="observations">
                <h3>RECOMENDACIONES</h3>
                <p>1. Se recomienda focalizar las estrategias de intervención en la comuna <?php echo $comuna_mas_casos['comuna']; ?> por presentar el mayor número de casos registrados.</p>
                <p>2. Es necesario fortalecer los procesos de orientación psicosocial, especialmente en las comunas con menor cobertura.</p>
                <p>3. Se sugiere implementar estrategias diferenciales para la población étnica y personas con discapacidad, considerando sus particularidades.</p>
                <p>4. Se recomienda analizar en profundidad las situaciones de riesgo más recurrentes para diseñar estrategias de prevención efectivas.</p>
                <p>5. Es importante fortalecer los mecanismos de remisión entre entidades para garantizar una atención integral a las víctimas.</p>
            </div>
        </div>
        
        <div class="footer">
            <p>Secretaría de Paz y Cultura Ciudadana de Cali - Sistema de Información de la Ruta Distrital de Atención, Prevención y Protección de DDHH</p>
            <p>© <?php echo date('Y'); ?> - Todos los derechos reservados</p>
        </div>
    </div>

    <script>
        // Establecer fecha actual
        document.getElementById('current-date').textContent = new Date().toLocaleDateString('es-ES');
        
        // Configurar tabs
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', () => {
                
                document.querySelectorAll('.tab-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.remove('active');
                });
                
                
                button.classList.add('active');
                
                
                const tabId = button.getAttribute('data-tab');
                document.getElementById(tabId + '-content').classList.add('active');
            });
        });
        
        // Configurar descarga de PDF
        document.getElementById('download-pdf').addEventListener('click', () => {
            const element = document.getElementById('infografia');
            const options = {
                margin: 10,
                filename: 'informe_ejecutivo_ddhh.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'letter', orientation: 'portrait' }
            };
            
            html2pdf().set(options).from(element).save();
        });
        
        // Configurar botón de reset
        document.getElementById('reset-view').addEventListener('click', () => {
            // Restablecer tabs
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Activar primera tab
            document.querySelector('.tab-btn').classList.add('active');
            document.getElementById('tab1-content').classList.add('active');
            
            // Restablecer selector de gráfico
            document.getElementById('chart-category').value = 'comuna';
            updateChart();
        });
        
 



        let chart;
let root;

const chartData = <?php echo $datos_grafico_json; ?>;

//  
const customColors = [
  0x1f77b4, // azul
  0x2ca02c, // verde
  0xffc107, // amarillo
  0x17becf, // azul claro
  0x98df8a, // verde claro
  0xffd54f, // amarillo claro
  0x0056b3, // azul oscuro
  0x66bb6a, // verde medio
  0xffeb3b  // amarillo intenso
];

function updateChart() {
  const category = document.getElementById("chart-category").value;
  const data = chartData[category];

  // Si ya existe root, limpiarlo
  if (root) {
    root.dispose();
  }

  root = am5.Root.new("chartdiv");
  root.setThemes([am5themes_Animated.new(root)]);

  const colorSet = am5.ColorSet.new(root, {
    colors: customColors.map(c => am5.color(c)),
    step: 1
  });

  // ================================
  //  GRAFICO DE TORTA 
  // ================================
  chart = root.container.children.push(
  am5percent.PieChart.new(root, {
    layout: root.verticalLayout,
    innerRadius: am5.percent(40) 
  })
);


  const series = chart.series.push(
    am5percent.PieSeries.new(root, {
      name: "Cantidad",
      valueField: "cantidad",
      categoryField: "categoria",
      legendLabelText: "{category}",
      legendValueText: "{value}"
    })
  );

  series.data.setAll(data);
  series.set("fill", colorSet);

  // 🔹 Etiquetas dentro de las porciones
  series.labels.template.setAll({
  text: "{category}: {valuePercentTotal.formatNumber('0.0')}%",
  inside: false,
  radius: 20,
  fontSize: 13,
  fontWeight: "600",
  fill: am5.color(0x000000) // negro para legibilidad
});

series.ticks.template.setAll({
  forceHidden: false // activa las líneas que conectan las etiquetas
});


  series.ticks.template.set("visible", false);

  // Leyenda con datos reales
  const legend = chart.children.push(
    am5.Legend.new(root, {
      centerX: am5.p50,
      x: am5.p50,
      layout: root.gridLayout,
      maxWidth: 900
    })
  );
  legend.data.setAll(series.dataItems);

  // ================================
  //  Título
  // ================================
  chart.children.unshift(
    am5.Label.new(root, {
      text: getCategoryTitle(category),
      fontSize: 18,
      fontWeight: "700",
      textAlign: "center",
      x: am5.p50,
      centerX: am5.p50,
      paddingBottom: 15
    })
  );
}

function getCategoryTitle(category) {
  const titles = {
    sexo: "Distribución por Sexo",
    comuna: "Distribución por Comuna",
    estado_civil: "Distribución por Estado Civil",
    grupo_etnico: "Distribución por Grupo Étnico",
    discapacidad: "Distribución por Discapacidad",
    victima: "Distribución por Tipo de Víctima",
    situacion_riesgo: "Distribución por Situación de Riesgo",
    presuntos_autores: "Distribución por Presuntos Autores",
    presencia_en_territorio: "Distribución por Presencia en Territorio",
    remision_caso: "Distribución por Remisión de Caso",
    entidad_remision: "Distribución por Entidad de Remisión",
    orientacion_psicosocial: "Distribución por Orientación Psicosocial"
  };

  return titles[category] || "Distribución de Datos";
}


// Inicializar el gráfico al cargar la página
updateChart();

        // Inicializar gráfico
        document.getElementById('chart-category').addEventListener('change', updateChart);
        updateChart();
    </script>
</body>
</html>