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

// Función para obtener estadísticas básicas




function obtenerEstadisticas($pdo, $tabla, $columna) {
    // Backticks para evitar error con espacios o caracteres especiales
    $sql = "SELECT `$columna`, COUNT(*) as total FROM `$tabla` GROUP BY `$columna`";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}










// Procesar solicitudes
$tabla_seleccionada = $_GET['tabla'] ?? 'formulario';
$accion = $_GET['accion'] ?? 'ver';

// Obtener datos según la tabla seleccionada
$datos = [];
$estadisticas = [];

switch ($tabla_seleccionada) {
    case 'formulario':
        $datos = obtenerDatosTabla($pdo, 'formulario');
        $estadisticas['genero'] = obtenerEstadisticas($pdo, 'formulario', 'genero');
        $estadisticas['discapacidad'] = obtenerEstadisticas($pdo, 'formulario', 'discapacidad');
        $estadisticas['victima'] = obtenerEstadisticas($pdo, 'formulario', 'victima');
        break;
    case 'tbl_fuentes':
        $datos = obtenerDatosTabla($pdo, 'tbl_fuentes');
        $estadisticas['fuente_informacion'] = obtenerEstadisticas($pdo, 'tbl_fuentes', 'Fuente de Información');
        break;
    case 'tbl_psicosocial':
        $datos = obtenerDatosTabla($pdo, 'tbl_psicosocial');
        $estadisticas['medio_atencion'] = obtenerEstadisticas($pdo, 'tbl_psicosocial', 'Medio de Atención');
        break;
    case 'tbl_remision':
        $datos = obtenerDatosTabla($pdo, 'tbl_remision');
        $estadisticas['orientacion_psicosocial'] = obtenerEstadisticas($pdo, 'tbl_remision', 'Orientación Psicosocial');
        break;
    default:
        $datos = obtenerDatosTabla($pdo, 'formulario');
        break;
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
    $html = '<h1>Reporte - ' . ucfirst($tabla_seleccionada) . '</h1>';
    $html .= '<p>Generado el: ' . date('Y-m-d H:i:s') . '</p>';
    $html .= '<table border="1" cellpadding="4">';
    
    // Encabezados de la tabla
    if (!empty($datos)) {
        $html .= '<tr>';
        foreach (array_keys($datos[0]) as $columna) {
            $html .= '<th>' . htmlspecialchars($columna) . '</th>';
        }
        $html .= '</tr>';
        
        // Datos de la tabla
        foreach ($datos as $fila) {
            $html .= '<tr>';
            foreach ($fila as $valor) {
                $html .= '<td>' . htmlspecialchars(substr($valor, 0, 50)) . '</td>';
            }
            $html .= '</tr>';
        }
    }
    
    $html .= '</table>';
    
    // Escribir contenido HTML
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Salida del PDF
    $pdf->Output('reporte_' . $tabla_seleccionada . '.pdf', 'D');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Información Ruta de Atencion, Prevención y Proteccion de DDHH - Secretaría de Paz y Cultura Ciudadana de Cali</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- amCharts -->
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffffff;
        }
        .navbar {
            background-color: #0d47a1;
        }
        .sidebar {
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            min-height: calc(100vh - 56px);
        }
        .sidebar .nav-link {
            color: #333;
            padding: 10px 15px;
            border-left: 3px solid transparent;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #f0f0f0;
            border-left: 3px solid #a19c0dff;
        }
        .card {
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border: none;
            margin-bottom: 20px;
        }
        .chart-container {
            width: 100%;
            height: 300px;
        }
        .logo {
            height: 40px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCAxMDAgNDAiPjx0ZXh0IHg9IjUwIiB5PSIyMCIgZG9taW5hbnQtYmFzZWxpbmU9Im1pZGRsZSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEwIiBmaWxsPSJ3aGl0ZSI+U2VjcmV0YXLDrWEgZGUgUGF6IHkgQ3VsdHVyYSBDaXVkYWRhbmEgZGUgQ2FsaTwvdGV4dD48L3N2Zz4=" alt="Logo Secretaría de Paz" class="logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="index.php" href="?tabla=formulario">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="generarPDF">Generar PDF</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0 sidebar">
                <div class="list-group list-group-flush">
                    <a href="?tabla=formulario" class="list-group-item list-group-item-action <?= $tabla_seleccionada == 'formulario' ? 'active' : '' ?>">Formatos - Jurídico</a>
                    <a href="?tabla=tbl_fuentes" class="list-group-item list-group-item-action <?= $tabla_seleccionada == 'tbl_fuentes' ? 'active' : '' ?>">Formatos - Otras Fuentes</a>
                    <a href="?tabla=tbl_psicosocial" class="list-group-item list-group-item-action <?= $tabla_seleccionada == 'tbl_psicosocial' ? 'active' : '' ?>">Formatos - Psicosocial</a>
                    <a href="?tabla=tbl_remision" class="list-group-item list-group-item-action <?= $tabla_seleccionada == 'tbl_remision' ? 'active' : '' ?>">Formatos - Remisión</a>
                </div>
            </div>

            <!-- Contenido principal -->
            <div class="col-md-10 p-4">
                <h2 class="mb-4"><?= ucfirst(str_replace('_', ' ', $tabla_seleccionada)) ?></h2>
                
                <!-- Gráficas -->
                <div class="row">
                    <?php foreach ($estadisticas as $campo => $datos_estadistica): ?>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Distribución de <?= ucfirst(str_replace('_', ' ', $campo)) ?></h5>
                            </div>
                            <div class="card-body">
                                <div id="chart-<?= $campo ?>" class="chart-container"></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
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
                                            <?php foreach (array_keys($datos[0]) as $columna): ?>
                                                <th><?= $columna ?></th>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($datos as $fila): ?>
                                        <tr>
                                            <?php foreach ($fila as $valor): ?>
                                                <td title="<?= htmlspecialchars($valor) ?>">
                                                    <?= strlen($valor) > 50 ? htmlspecialchars(substr($valor, 0, 50)) . '...' : htmlspecialchars($valor) ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Generar gráficas con amCharts
        document.addEventListener('DOMContentLoaded', function() {
            <?php foreach ($estadisticas as $campo => $datos_estadistica): ?>
            // Datos para la gráfica
            var chartData_<?= str_replace(' ', '_', $campo) ?> = [
                <?php foreach ($datos_estadistica as $dato): ?>
                {
                    category: "<?= addslashes($dato[$campo] ?? 'Sin información') ?>",
                    value: <?= $dato['total'] ?>
                },
                <?php endforeach; ?>
            ];

            // Crear gráfica circular
            am5.ready(function() {
                var root = am5.Root.new("chart-<?= $campo ?>");
                root.setThemes([am5themes_Animated.new(root)]);
                
                var chart = root.container.children.push(am5percent.PieChart.new(root, {
                    layout: root.verticalLayout
                }));
                
                var series = chart.series.push(am5percent.PieSeries.new(root, {
                    valueField: "value",
                    categoryField: "category"
                }));
                
                series.data.setAll(chartData_<?= str_replace(' ', '_', $campo) ?>);
                
                var legend = chart.children.push(am5.Legend.new(root, {
                    centerX: am5.percent(50),
                    x: am5.percent(50),
                    layout: root.horizontalLayout
                }));
                
                legend.data.setAll(series.dataItems);
            });
            <?php endforeach; ?>

            // Evento para generar PDF
            document.getElementById('generarPDF').addEventListener('click', function() {
                window.location.href = '?tabla=<?= $tabla_seleccionada ?>&accion=pdf';
            });
        });
    </script>
</body>
</html>