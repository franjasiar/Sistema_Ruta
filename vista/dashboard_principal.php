<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'juridico');
define('DB_USER', 'root');
define('DB_PASS', '');

// Conexión a la base de datos
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("set names utf8");
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Función para obtener datos de una tabla
function obtenerDatosTabla($pdo, $tabla) {
    $stmt = $pdo->prepare("SELECT * FROM $tabla");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para obtener estadísticas de campos específicos
function obtenerEstadisticasCampo($pdo, $tabla, $campo) {
    // Para campos con espacios, usar backticks
    if (strpos($campo, ' ') !== false) {
        $campo = "`$campo`";
    }
    
    $query = "SELECT $campo, COUNT(*) as total FROM $tabla WHERE $campo IS NOT NULL AND $campo != '' GROUP BY $campo ORDER BY total DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para obtener estadísticas de fecha (por mes/año)
function obtenerEstadisticasFecha($pdo, $tabla, $campoFecha) {
    // Para campos con espacios, usar backticks
    if (strpos($campoFecha, ' ') !== false) {
        $campoFecha = "`$campoFecha`";
    }
    
    $query = "SELECT 
                YEAR($campoFecha) as año, 
                MONTH($campoFecha) as mes, 
                COUNT(*) as total 
              FROM $tabla 
              WHERE $campoFecha IS NOT NULL 
              GROUP BY YEAR($campoFecha), MONTH($campoFecha) 
              ORDER BY año, mes";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Mapeo de nombres de campos amigables a nombres reales en la base de datos
$mapeo_campos = [
    'formulario' => [
        'comuna' => 'comuna',
        'genero' => 'genero',
        'situacion_riesgo' => 'situacion_riesgo',
        'materializacion' => 'materializacion',
        'presuntos_autores' => 'presuntos_autores'
    ],
    'tbl_fuentes' => [
        'Comuna' => 'Comuna',
        'Presuntos Autores' => 'Presuntos Autores',
        'Medio Usado' => 'Medio Usado',
        'Fecha del Hecho' => 'fecha_del_hecho'
    ],
    'tbl_psicosocial' => [
        'Profesional que Atiende' => 'Profesional que Atiende',
        'Medio de Atención' => 'Medio de Atención',
        'Comuna' => 'Comuna',
        'Ámbito Liderazgo' => 'Ámbito Liderazgo',
        'Fecha Atención' => 'Fecha Atención'
    ],
    'tbl_remision' => [
        'EPS' => 'EPS',
        'IPS' => 'IPS',
        'Afiliación Salud' => 'Afiliación Salud',
        'Comuna' => 'Comuna'
    ]
];

// Procesar solicitudes
$tabla_seleccionada = $_GET['tabla'] ?? 'formulario';
$accion = $_GET['accion'] ?? 'ver';
$campo_grafica = $_GET['campo'] ?? '';

// Obtener datos según la tabla seleccionada
$datos = [];
$estadisticas = [];
$campos_graficas = [];

switch ($tabla_seleccionada) {
    case 'formulario':
        $datos = obtenerDatosTabla($pdo, 'formulario');
        $campos_graficas = array_keys($mapeo_campos['formulario']);
        break;
    case 'tbl_fuentes':
        $datos = obtenerDatosTabla($pdo, 'tbl_fuentes');
        $campos_graficas = array_keys($mapeo_campos['tbl_fuentes']);
        break;
    case 'tbl_psicosocial':
        $datos = obtenerDatosTabla($pdo, 'tbl_psicosocial');
        $campos_graficas = array_keys($mapeo_campos['tbl_psicosocial']);
        break;
    case 'tbl_remision':
        $datos = obtenerDatosTabla($pdo, 'tbl_remision');
        $campos_graficas = array_keys($mapeo_campos['tbl_remision']);
        break;
    default:
        $datos = obtenerDatosTabla($pdo, 'formulario');
        $campos_graficas = array_keys($mapeo_campos['formulario']);
        break;
}

// Obtener estadísticas para el campo seleccionado o el primero por defecto
if (empty($campo_grafica) && !empty($campos_graficas)) {
    $campo_grafica = $campos_graficas[0];
}

// Obtener el nombre real del campo en la base de datos
$campo_real = $mapeo_campos[$tabla_seleccionada][$campo_grafica] ?? $campo_grafica;

// Obtener estadísticas según el tipo de campo
if (!empty($campo_real)) {
    // Verificar si es un campo de fecha
    if (stripos($campo_real, 'fecha') !== false || stripos($campo_grafica, 'fecha') !== false) {
        $estadisticas = obtenerEstadisticasFecha($pdo, $tabla_seleccionada, $campo_real);
    } else {
        $estadisticas = obtenerEstadisticasCampo($pdo, $tabla_seleccionada, $campo_real);
    }
}

// Generar PDF si se solicita
if ($accion == 'pdf') {
    require_once __DIR__ . '/TCPDF-main/tcpdf.php';
    
    // Crear nuevo documento PDF
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
    // Configurar documento
    $pdf->SetCreator('Secretaría de Paz y Cultura Ciudadana de Cali');
    $pdf->SetAuthor('Sistema de Reportes');
    $pdf->SetTitle('Reporte - ' . ucfirst($tabla_seleccionada));
    $pdf->SetHeaderData('', 0, 'Secretaría de Paz y Cultura Ciudadana de Cali', 'Reporte - ' . ucfirst($tabla_seleccionada));
    
    // Agregar página
    $pdf->AddPage();
    
    // Generar contenido HTML para el PDF
    $html = '<h1>Reporte - ' . ucfirst(str_replace('_', ' ', $tabla_seleccionada)) . '</h1>';
    $html .= '<p>Generado el: ' . date('Y-m-d H:i:s') . '</p>';
    
    // Agregar gráfica en PDF (simplificada)
    $html .= '<h3>Distribución de ' . $campo_grafica . '</h3>';
    $html .= '<table border="1" cellpadding="4">';
    $html .= '<tr><th>Valor</th><th>Total</th><th>Porcentaje</th></tr>';
    
    $total_registros = array_sum(array_column($estadisticas, 'total'));
    foreach ($estadisticas as $fila) {
        $valor = isset($fila[$campo_real]) ? $fila[$campo_real] : 
                (isset($fila['año']) ? $fila['año'] . '-' . $fila['mes'] : 'N/A');
        $porcentaje = round(($fila['total'] / $total_registros) * 100, 2);
        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars($valor) . '</td>';
        $html .= '<td>' . $fila['total'] . '</td>';
        $html .= '<td>' . $porcentaje . '%</td>';
        $html .= '</tr>';
    }
    
    $html .= '</table>';
    
    // Escribir contenido HTML
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Salida del PDF
    $pdf->Output('reporte_' . $tabla_seleccionada . '_' . $campo_grafica . '.pdf', 'D');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Secretaría de Paz y Cultura Ciudadana de Cali</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- amCharts -->
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    
    <style>
        :root {
            --color-primary: #0d47a1;
            --color-secondary: #ff6f00;
            --color-light: #f8f9fa;
            --color-dark: #343a40;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        
        .navbar {
            background-color: var(--color-primary);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .sidebar {
            background-color: #fff;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            min-height: calc(100vh - 56px);
            padding: 0;
        }
        
        .sidebar-sticky {
            position: sticky;
            top: 0;
            height: calc(100vh - 56px);
            overflow-y: auto;
        }
        
        .sidebar .nav-link {
            color: var(--color-dark);
            padding: 12px 20px;
            border-left: 4px solid transparent;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover {
            background-color: rgba(13, 71, 161, 0.1);
            border-left: 4px solid var(--color-primary);
        }
        
        .sidebar .nav-link.active {
            background-color: rgba(13, 71, 161, 0.15);
            border-left: 4px solid var(--color-primary);
            font-weight: 600;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .card {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background-color: var(--color-primary);
            color: white;
            border-bottom: none;
            border-radius: 0.5rem 0.5rem 0 0 !important;
        }
        
        .chart-container {
            width: 100%;
            height: 400px;
        }
        
        .logo {
            height: 40px;
        }
        
        .stats-card {
            text-align: center;
            padding: 1.5rem;
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--color-primary);
        }
        
        .stats-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .filter-section {
            background-color: white;
            padding: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }
        
        .btn-download {
            background-color: var(--color-secondary);
            border: none;
            color: white;
        }
        
        .btn-download:hover {
            background-color: #e65100;
            color: white;
        }
        
        .table-responsive {
            border-radius: 0.5rem;
            overflow: hidden;
        }
        
        .table th {
            background-color: var(--color-primary);
            color: white;
        }
        
        .badge-primary {
            background-color: var(--color-primary);
        }
        
        .page-title {
            color: var(--color-primary);
            border-bottom: 2px solid var(--color-secondary);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCAxMDAgNDAiPjx0ZXh0IHg9IjUwIiB5PSIyMCIgZG9taW5hbnQtYmFzZWxpbmU9Im1pZGRsZSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEwIiBmaWxsPSJ3aGl0ZSI+U2VjcmV0YXLDrWEgZGUgUGF6IHkgQ3VsdHVyYSBDaXVkYWRhbmEgZGUgQ2FsaTwvdGV4dD48L3N2Zz4=" alt="Logo Secretaría de Paz" class="logo me-2">
                <span class="d-none d-md-inline">Dashboard Sistema de Información Ruta Distrital de Atención, Prevención y Protección de DDHH</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="?tabla=formulario"><i class="bi bi-house-door"></i> Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="generarPDF"><i class="bi bi-file-earmark-pdf"></i> Generar PDF</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0 sidebar">
                <div class="sidebar-sticky">
                    <div class="list-group list-group-flush">
                        <a href="?tabla=formulario" class="list-group-item list-group-item-action <?= $tabla_seleccionada == 'formulario' ? 'active' : '' ?>">
                            <i class="bi bi-clipboard-data"></i> Formulario
                        </a>
                        <a href="?tabla=tbl_fuentes" class="list-group-item list-group-item-action <?= $tabla_seleccionada == 'tbl_fuentes' ? 'active' : '' ?>">
                            <i class="bi bi-source"></i> Fuentes
                        </a>
                        <a href="?tabla=tbl_psicosocial" class="list-group-item list-group-item-action <?= $tabla_seleccionada == 'tbl_psicosocial' ? 'active' : '' ?>">
                            <i class="bi bi-person-heart"></i> Psicosocial
                        </a>
                        <a href="?tabla=tbl_remision" class="list-group-item list-group-item-action <?= $tabla_seleccionada == 'tbl_remision' ? 'active' : '' ?>">
                            <i class="bi bi-send"></i> Remisión
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contenido principal -->
            <div class="col-md-10 p-4">
                <h2 class="page-title"><?= ucfirst(str_replace('_', ' ', $tabla_seleccionada)) ?></h2>
                
                <!-- Tarjetas de estadísticas -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="card stats-card">
                            <div class="stats-number"><?= count($datos) ?></div>
                            <div class="stats-label">Total de Registros</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card">
                            <div class="stats-number"><?= count($campos_graficas) ?></div>
                            <div class="stats-label">Campos Analizados</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card">
                            <div class="stats-number"><?= count($estadisticas) ?></div>
                            <div class="stats-label">Categorías Únicas</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stats-card">
                            <div class="stats-number">
                                <?= count($estadisticas) > 0 ? round(array_sum(array_column($estadisticas, 'total')) / count($estadisticas), 1) : 0 ?>
                            </div>
                            <div class="stats-label">Promedio por Categoría</div>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="filter-section">
                    <div class="row">
                        <div class="col-md-8">
                            <label for="campoSelect" class="form-label">Seleccionar campo para análisis:</label>
                            <select class="form-select" id="campoSelect">
                                <?php foreach ($campos_graficas as $campo): ?>
                                    <option value="<?= $campo ?>" <?= $campo == $campo_grafica ? 'selected' : '' ?>>
                                        <?= ucfirst(str_replace('_', ' ', $campo)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-download w-100" id="btnActualizar">
                                <i class="bi bi-arrow-repeat"></i> Actualizar Gráfica
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Gráficas -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Distribución de <?= ucfirst(str_replace('_', ' ', $campo_grafica)) ?></h5>
                                <span class="badge bg-light text-dark"><?= count($estadisticas) ?> categorías</span>
                            </div>
                            <div class="card-body">
                                <div id="chartdiv" class="chart-container"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de datos -->
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Datos de la tabla</h5>
                        <span class="badge bg-primary"><?= count($datos) ?> registros</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <?php if (!empty($datos)): ?>
                                            <?php 
                                            // Mostrar solo las primeras 5 columnas para no saturar la vista
                                            $columnas = array_slice(array_keys($datos[0]), 0, 5);
                                            foreach ($columnas as $columna): ?>
                                                <th><?= $columna ?></th>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Mostrar solo los primeros 10 registros para no saturar la vista
                                    $muestra_datos = array_slice($datos, 0, 10);
                                    foreach ($muestra_datos as $fila): ?>
                                        <tr>
                                            <?php foreach ($columnas as $columna): ?>
                                                <td title="<?= htmlspecialchars($fila[$columna]) ?>">
                                                    <?= strlen($fila[$columna]) > 30 ? htmlspecialchars(substr($fila[$columna], 0, 30)) . '...' : htmlspecialchars($fila[$columna]) ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (count($datos) > 10): ?>
                            <div class="alert alert-info m-3">
                                <i class="bi bi-info-circle"></i> Mostrando 10 de <?= count($datos) ?> registros. Descarga el PDF para ver todos los datos.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Datos para la gráfica
        var chartData = [
            <?php foreach ($estadisticas as $dato): ?>
            {
                category: "<?= 
                    isset($dato[$campo_real]) ? addslashes($dato[$campo_real]) : 
                    (isset($dato['año']) ? addslashes($dato['año'] + '-' + $dato['mes']) : 'N/A') 
                ?>",
                value: <?= $dato['total'] ?>
            },
            <?php endforeach; ?>
        ];

        // Crear gráfica con amCharts
        am5.ready(function() {
            var root = am5.Root.new("chartdiv");
            root.setThemes([am5themes_Animated.new(root)]);
            
            // Crear gráfica circular o de barras según el tipo de datos
            var chart = root.container.children.push(am5percent.PieChart.new(root, {
                layout: root.verticalLayout,
                innerRadius: am5.percent(40)
            }));
            
            // Crear serie
            var series = chart.series.push(am5percent.PieSeries.new(root, {
                valueField: "value",
                categoryField: "category",
                alignLabels: false
            }));
            
            series.labels.template.setAll({
                fontSize: 12,
                text: "{category}: {value} ({valuePercentTotal.formatNumber('#.0')}%)"
            });
            
            series.ticks.template.setAll({
                forceHidden: true
            });
            
            series.slices.template.setAll({
                stroke: am5.color(0xffffff),
                strokeWidth: 2
            });
            
            series.data.setAll(chartData);
            
            // Añadir leyenda
            var legend = chart.children.push(am5.Legend.new(root, {
                centerX: am5.percent(50),
                x: am5.percent(50),
                layout: root.horizontalLayout,
                marginTop: 20
            }));
            
            legend.data.setAll(series.dataItems);
            
            // Añadir título
            chart.children.push(am5.Label.new(root, {
                text: "Distribución de <?= addslashes(ucfirst(str_replace('_', ' ', $campo_grafica))) ?>",
                fontSize: 16,
                fontWeight: "500",
                textAlign: "center",
                marginTop: 20
            }));
        });

        // Evento para cambiar campo de gráfica
        document.getElementById('btnActualizar').addEventListener('click', function() {
            var campo = document.getElementById('campoSelect').value;
            window.location.href = '?tabla=<?= $tabla_seleccionada ?>&campo=' + encodeURIComponent(campo);
        });

        // Evento para generar PDF
        document.getElementById('generarPDF').addEventListener('click', function() {
            var campo = document.getElementById('campoSelect').value;
            window.location.href = '?tabla=<?= $tabla_seleccionada ?>&campo=' + encodeURIComponent(campo) + '&accion=pdf';
        });
    </script>
</body>
</html>