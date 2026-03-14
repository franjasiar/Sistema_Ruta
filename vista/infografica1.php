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

// Consultas para obtener estadísticas
$total_registros = $conn->query("SELECT COUNT(*) as total FROM formulario")->fetch_assoc()['total'];
$comunas_con_registros = $conn->query("SELECT COUNT(DISTINCT comuna) as comunas FROM formulario WHERE comuna IS NOT NULL AND comuna != ''")->fetch_assoc()['comunas'];

// Obtener la comuna con más casos
$comuna_mas_casos = $conn->query("SELECT comuna, COUNT(*) as total FROM formulario WHERE comuna IS NOT NULL AND comuna != '' GROUP BY comuna ORDER BY total DESC LIMIT 1")->fetch_assoc();

// Consultas por género
$casos_mujeres = $conn->query("SELECT COUNT(*) as total FROM formulario WHERE genero = 'F'")->fetch_assoc()['total'];
$casos_hombres = $conn->query("SELECT COUNT(*) as total FROM formulario WHERE genero = 'M'")->fetch_assoc()['total'];
$porcentaje_mujeres = round(($casos_mujeres / $total_registros) * 100, 1);
$porcentaje_hombres = round(($casos_hombres / $total_registros) * 100, 1);

// Consulta para discapacidad
$casos_discapacidad = $conn->query("SELECT COUNT(*) as total FROM formulario WHERE discapacidad = 'SI'")->fetch_assoc()['total'];

// Consulta para población étnica
$poblacion_etnica = $conn->query("SELECT COUNT(*) as total FROM formulario WHERE grupo_etnico = 'SI'")->fetch_assoc()['total'];
$porcentaje_etnica = round(($poblacion_etnica / $total_registros) * 100, 1);

// Consulta para orientaciones psicosociales
$orientaciones_psicosociales = $conn->query("SELECT COUNT(*) as total FROM formulario WHERE orientacion_psicosocial = 'SI'")->fetch_assoc()['total'];

// Consultas para las tablas de datos
$comuna_genero = $conn->query("SELECT comuna, genero, COUNT(*) as cantidad FROM formulario WHERE comuna IS NOT NULL AND comuna != '' AND genero IS NOT NULL GROUP BY comuna, genero ORDER BY comuna, genero");

$etnia_genero = $conn->query("SELECT grupo_etnico, otro_grupo_etnico, genero, COUNT(*) as cantidad FROM formulario WHERE (grupo_etnico = 'SI' OR otro_grupo_etnico != 'NO' AND otro_grupo_etnico IS NOT NULL) AND genero IS NOT NULL GROUP BY grupo_etnico, otro_grupo_etnico, genero");

$discapacidad_comuna = $conn->query("SELECT comuna, discapacidad, descripcion_discapacidad, COUNT(*) as cantidad FROM formulario WHERE discapacidad = 'SI' AND comuna IS NOT NULL AND comuna != '' GROUP BY comuna, discapacidad, descripcion_discapacidad");

$situacion_riesgo = $conn->query("SELECT comuna, situacion_riesgo, COUNT(*) as cantidad FROM formulario WHERE situacion_riesgo IS NOT NULL AND situacion_riesgo != '' AND comuna IS NOT NULL AND comuna != '' GROUP BY comuna, situacion_riesgo");

$presuntos_autores = $conn->query("SELECT comuna, presuntos_autores, COUNT(*) as cantidad FROM formulario WHERE presuntos_autores IS NOT NULL AND presuntos_autores != '' AND comuna IS NOT NULL AND comuna != '' GROUP BY comuna, presuntos_autores");

$victimas = $conn->query("SELECT comuna, victima, COUNT(*) as cantidad FROM formulario WHERE victima IS NOT NULL AND victima != '' AND comuna IS NOT NULL AND comuna != '' GROUP BY comuna, victima");

$orientacion_psicosocial = $conn->query("SELECT comuna, orientacion_psicosocial, COUNT(*) as cantidad FROM formulario WHERE orientacion_psicosocial IS NOT NULL AND orientacion_psicosocial != '' AND comuna IS NOT NULL AND comuna != '' GROUP BY comuna, orientacion_psicosocial");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infografía Ejecutiva - Secretaría de Paz y Cultura Ciudadana</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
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
            height: 300px;
            margin: 30px 0;
            background: linear-gradient(90deg, #EBF5FB 0%, #D6EAF8 100%);
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .chart-placeholder {
            color: #2E86C1;
            font-weight: bold;
            text-align: center;
            padding: 20px;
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
                <p>Este informe presenta un análisis integral de los datos del Sistema de Información de la Ruta Distrital de Atención, Prevención y Protección de DDHH. Incluye información desagregada por comuna, género, grupo étnico, discapacidad, situación de riesgo, presuntos autores, víctimas y orientación psicosocial. El análisis de estos datos permite identificar patrones demográficos y territoriales en la afectación de derechos humanos en el distrito, fundamentales para la toma de decisiones informadas y el diseño de políticas públicas con enfoque diferencial.</p>
            </div>
            
            <div class="section-title">DATOS DESTACADOS</div>
            <div class="stats-highlights">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_registros; ?></div>
                    <div class="stat-label">TOTAL DE REGISTROS</div>
                </div>
                <div class="stat-card primary">
                    <div class="stat-number"><?php echo $comunas_con_registros; ?></div>
                    <div class="stat-label">COMUNAS CON REGISTROS</div>
                </div>
                <div class="stat-card accent">
                    <div class="stat-number"><?php echo $comuna_mas_casos['comuna']; ?></div>
                    <div class="stat-label">COMUNA CON MÁS CASOS (<?php echo $comuna_mas_casos['total']; ?>)</div>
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
            
            <div class="chart-container">
                <div class="chart-placeholder">
                    <h3>Distribución de casos por categorías</h3>
                    <p>Gráfico interactivo que muestra la distribución porcentual de todos los casos según las diferentes variables analizadas</p>
                </div>
            </div>
            
            <div class="data-tabs">
                <div class="tab-buttons">
                    <button class="tab-btn active" data-tab="tab1">Comuna x Género</button>
                    <button class="tab-btn" data-tab="tab2">Étnia x Género</button>
                    <button class="tab-btn" data-tab="tab3">Discapacidad</button>
                    <button class="tab-btn" data-tab="tab4">Situación Riesgo</button>
                    <button class="tab-btn" data-tab="tab5">Presuntos Autores</button>
                    <button class="tab-btn" data-tab="tab6">Víctimas</button>
                    <button class="tab-btn" data-tab="tab7">Orientación Psicosocial</button>
                </div>
                
                <div class="tab-content active" id="tab1-content">
                    <h3>Distribución por Comuna y Género</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Comuna</th>
                                <th>Género</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($comuna_genero->num_rows > 0) {
                                while($row = $comuna_genero->fetch_assoc()) {
                                    $porcentaje = round(($row['cantidad'] / $total_registros) * 100, 1);
                                    echo "<tr>
                                        <td>".$row['comuna']."</td>
                                        <td>".$row['genero']."</td>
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
                    <h3>Distribución por Grupo Étnico y Género</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Grupo Étnico</th>
                                <th>Género</th>
                                <th>Cantidad</th>
                                <th>Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($etnia_genero->num_rows > 0) {
                                while($row = $etnia_genero->fetch_assoc()) {
                                    $grupo_etnico = ($row['grupo_etnico'] == 'SI') ? $row['otro_grupo_etnico'] : 'No especificado';
                                    $porcentaje = round(($row['cantidad'] / $total_registros) * 100, 1);
                                    echo "<tr>
                                        <td>".$grupo_etnico."</td>
                                        <td>".$row['genero']."</td>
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
                                    $porcentaje = round(($row['cantidad'] / $total_registros) * 100, 1);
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
                                    $porcentaje = round(($row['cantidad'] / $total_registros) * 100, 1);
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
                                    $porcentaje = round(($row['cantidad'] / $total_registros) * 100, 1);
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
                                    $porcentaje = round(($row['cantidad'] / $total_registros) * 100, 1);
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
                                    $porcentaje = round(($row['cantidad'] / $total_registros) * 100, 1);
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
            </div>
            
            <div class="section-title">OBSERVACIONES</div>
            <div class="observations">
                <p>Los datos presentados en este informe corresponden a los registros del Sistema de Información de la Ruta Distrital de Atención, Prevención y Protección de DDHH. Este reporte ha sido generado automáticamente y debe ser utilizado como herramienta de análisis para la toma de decisiones informadas en materia de derechos humanos.</p>
                <p>Se recomienda focalizar acciones en las comunas con mayor número de casos, considerando los enfoques diferenciales de género, étnico y de discapacidad identificados en el análisis. Es fundamental fortalecer las estrategias de prevención en los territorios con mayor presencia de situaciones de riesgo y presuntos autores de vulneraciones.</p>
            </div>
        </div>
        
        <div class="footer">
            <p>Sistema de Información de la Ruta Distrital de Atención, Prevención y Protección de DDHH</p>
            <p>Secretaría de Paz y Cultura Ciudadana - Alcaldía de Santiago de Cali</p>
            <p>www.cali.gov.co/pazyculturaciudadana</p>
        </div>
    </div>

    <script>
        // Establecer fecha actual
        document.getElementById('current-date').textContent = new Date().toLocaleDateString('es-ES', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        // Funcionalidad de pestañas
        const tabButtons = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tabId = button.getAttribute('data-tab');
                
                // Desactivar todas las pestañas
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));
                
                // Activar la pestaña seleccionada
                button.classList.add('active');
                document.getElementById(`${tabId}-content`).classList.add('active');
            });
        });
        
        // Descargar como PDF
        document.getElementById('download-pdf').addEventListener('click', () => {
            const element = document.getElementById('infografia');
            const options = {
                margin: 10,
                filename: 'informe_ejecutivo_completo.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            
            html2pdf().set(options).from(element).save();
        });
        
        // Restablecer vista
        document.getElementById('reset-view').addEventListener('click', () => {
            // Reactivar la primera pestaña
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));
            
            tabButtons[0].classList.add('active');
            tabContents[0].classList.add('active');
            
            // Scroll to top
            window.scrollTo(0, 0);
        });
    </script>
</body>
</html>

<?php
// Cerrar conexión
$conn->close();
?>