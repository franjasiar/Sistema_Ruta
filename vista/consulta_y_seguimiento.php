<?php
// ============================================
// CONFIGURACIÓN Y CONEXIÓN A LA BASE DE DATOS
// ============================================
session_start();

// Configuración de conexión
$host = "localhost";
$usuario = "root";
$password = "";
$base_datos = "juridico";

// Conexión a la base de datos
$conexion = new mysqli($host, $usuario, $password, $base_datos);
$conexion->set_charset("utf8");

// Verificar conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// ============================================
// OBTENER NOMBRES REALES DE COLUMNAS
// ============================================
$columnas_result = $conexion->query("SHOW COLUMNS FROM tbl_seguimiento");
$columnas_disponibles = [];
$nombres_columnas = [];
$columna_fecha = null;
$columna_codigo = null;
$columna_tipo = null;

while ($col = $columnas_result->fetch_assoc()) {
    $columnas_disponibles[] = $col['Field'];
    $nombres_columnas[$col['Field']] = $col['Field'];
    
    // Detectar columnas por patrón
    $field_lower = strtolower($col['Field']);
    
    if (strpos($field_lower, 'fecha') !== false && strpos($field_lower, 'seguimiento') !== false) {
        $columna_fecha = $col['Field'];
    }
    if (strpos($field_lower, 'codigo') !== false || strpos($field_lower, 'código') !== false) {
        $columna_codigo = $col['Field'];
    }
    if (strpos($field_lower, 'tipo') !== false && strpos($field_lower, 'seguimiento') !== false) {
        $columna_tipo = $col['Field'];
    }
    if (strpos($field_lower, 'fecha') !== false && $columna_fecha === null) {
        $columna_fecha = $col['Field'];
    }
    if (strpos($field_lower, 'codigo') !== false && $columna_codigo === null) {
        $columna_codigo = $col['Field'];
    }
}

// Si no se detectó, usar valores por defecto
if (!$columna_fecha) $columna_fecha = isset($columnas_disponibles[1]) ? $columnas_disponibles[1] : 'id';
if (!$columna_codigo) $columna_codigo = isset($columnas_disponibles[0]) ? $columnas_disponibles[0] : 'id';

// ============================================
// MANEJO DE BÚSQUEDA Y FILTROS
// ============================================
$consulta_base = "SELECT * FROM tbl_seguimiento";
$filtro = "";
$condiciones = [];

// Filtrar por código de caso
if (isset($_GET['codigo_caso']) && trim($_GET['codigo_caso']) !== "") {
    $codigo = $conexion->real_escape_string(trim($_GET['codigo_caso']));
    $condiciones[] = "`$columna_codigo` LIKE '%$codigo%'";
    $filtro = $codigo;
}

// Filtrar por tipo de seguimiento
if (isset($_GET['tipo_seguimiento']) && trim($_GET['tipo_seguimiento']) !== "" && $columna_tipo) {
    $tipo = $conexion->real_escape_string(trim($_GET['tipo_seguimiento']));
    $condiciones[] = "`$columna_tipo` LIKE '%$tipo%'";
}

// Construir consulta completa
if (!empty($condiciones)) {
    $consulta_base .= " WHERE " . implode(" AND ", $condiciones);
}

// Ordenar por columna de fecha o primera columna disponible
$consulta_base .= " ORDER BY `$columna_fecha` DESC";

// Ejecutar consulta
$resultado = $conexion->query($consulta_base);
$total_registros = $resultado ? $resultado->num_rows : 0;

// Obtener estadísticas
$consulta_estadisticas = "SELECT 
    COUNT(*) as total,
    COUNT(DISTINCT `$columna_codigo`) as casos_unicos
    FROM tbl_seguimiento" . (!empty($condiciones) ? " WHERE " . implode(" AND ", $condiciones) : "");

$estadisticas_result = $conexion->query($consulta_estadisticas);
$estadisticas = $estadisticas_result ? $estadisticas_result->fetch_assoc() : [];

// Obtener tipos de seguimiento únicos para el filtro
if ($columna_tipo) {
    $tipos_result = $conexion->query("SELECT DISTINCT `$columna_tipo` FROM tbl_seguimiento ORDER BY `$columna_tipo`");
    $tipos_seguimiento = [];
    while ($row = $tipos_result->fetch_assoc()) {
        if (!empty($row[$columna_tipo])) {
            $tipos_seguimiento[] = $row[$columna_tipo];
        }
    }
} else {
    $tipos_seguimiento = [];
}

// Función para obtener nombres amigables de columnas
function obtenerNombreAmigable($columna) {
    $nombres_amigables = [
        'codigo' => 'Código',
        'fecha' => 'Fecha',
        'tipo' => 'Tipo',
        'accion' => 'Acción',
        'medio' => 'Medio',
        'profesional' => 'Profesional',
        'hora_inicio' => 'Hora Inicio',
        'hora_cierre' => 'Hora Cierre',
        'observaciones' => 'Observaciones'
    ];
    
    $columna_lower = strtolower($columna);
    foreach ($nombres_amigables as $key => $value) {
        if (strpos($columna_lower, $key) !== false) {
            return $value;
        }
    }
    
    return ucfirst(str_replace('_', ' ', $columna));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Jurídico - Consulta de Seguimientos</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --success-color: #27ae60;
            --warning-color: #f39c12;
        }
        
        body {
            background: linear-gradient(135deg, #ffffffff 0%, #e7e8eeff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        
        .main-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            animation: fadeIn 0.8s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .glass-header {
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.9), rgba(41, 128, 185, 0.9));
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        
        .header-title {
            font-weight: 700;
            font-size: 2.2rem;
            margin: 0;
        }
        
        .header-subtitle {
            font-size: 1.1rem;
            margin-top: 10px;
            opacity: 0.9;
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            border-top: 4px solid var(--secondary-color);
            text-align: center;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 15px;
            color: white;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .stats-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--dark-color);
            margin: 10px 0;
        }
        
        .stats-label {
            color: #7f8c8d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        
        .filter-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin: 25px;
            border-left: 5px solid var(--secondary-color);
        }
        
        .filter-title {
            color: var(--dark-color);
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-label {
            font-weight: 600;
            color: #34495e;
            margin-bottom: 8px;
        }
        
        .custom-input {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s;
            font-size: 1rem;
            width: 100%;
        }
        
        .custom-input:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
            outline: none;
        }
        
        .btn-custom {
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            text-decoration: none;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .btn-secondary-custom {
            background: linear-gradient(135deg, #bdc3c7, #95a5a6);
            color: white;
        }
        
        .btn-secondary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(189, 195, 199, 0.4);
            color: white;
        }
        
        .search-badge {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 5px;
        }
        
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin: 25px;
            overflow-x: auto;
        }
        
        .table-header {
            background: linear-gradient(135deg, var(--primary-color), #34495e);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .table-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin: 0;
            color: white;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table thead th {
            background: #f8f9fa;
            color: var(--dark-color);
            font-weight: 700;
            padding: 15px;
            border-bottom: 2px solid #e0e0e0;
            text-align: left;
        }
        
        .data-table tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid #f1f1f1;
            vertical-align: middle;
        }
        
        .data-table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .badge-type {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .badge-inicial {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
        }
        
        .badge-seguimiento {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }
        
        .badge-cierre {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }
        
        .time-badge {
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #34495e;
        }
        
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
        }
        
        .no-results-icon {
            font-size: 4rem;
            color: #bdc3c7;
            margin-bottom: 20px;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        .action-btn {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            color: white;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-view {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }
        
        .scrollable-content {
            max-height: 80px;
            overflow-y: auto;
            padding-right: 5px;
        }
        
        .scrollable-content::-webkit-scrollbar {
            width: 5px;
        }
        
        .scrollable-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .scrollable-content::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }
        
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .modal-header {
            background: linear-gradient(135deg, var(--primary-color), #34495e);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px;
        }
        
        .modal-title {
            font-weight: 700;
        }
        
        .footer {
            background: var(--primary-color);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 0 0 20px 20px;
            margin-top: 30px;
        }
        
        .footer p {
            margin: 0;
            opacity: 0.9;
        }
        
        .debug-info {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 15px;
            margin: 10px 25px;
            font-family: monospace;
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        @media (max-width: 768px) {
            .header-title {
                font-size: 1.8rem;
            }
            
            .table-header {
                flex-direction: column;
                text-align: center;
            }
            
            .data-table {
                display: block;
                overflow-x: auto;
            }
            
            body {
                padding: 10px;
            }
            
            .filter-card, .table-container {
                margin: 15px;
            }
        }
    </style>
</head>
<body>

<div class="main-container">
    <!-- Encabezado -->
    <div class="glass-header">
        <h1 class="header-title">
            <i class="fas fa-clipboard-list me-2"></i>
            Sistema Jurídico - Consulta de Seguimientos
        </h1>
        <p class="header-subtitle">
            <i class="fas fa-search me-1"></i>
            Gestión y seguimiento de casos jurídicos
        </p>
    </div>

    <!-- Información de depuración (opcional) -->
    <?php if (isset($_GET['debug']) && $_GET['debug'] == 1): ?>
    <div class="debug-info">
        <strong>Columnas detectadas:</strong><br>
        <?php foreach ($columnas_disponibles as $col): ?>
            • <?= $col ?><br>
        <?php endforeach; ?>
        <br>
        <strong>Columnas clave detectadas:</strong><br>
        • Código: <?= $columna_codigo ?><br>
        • Fecha: <?= $columna_fecha ?><br>
        • Tipo: <?= $columna_tipo ?: 'No detectada' ?><br>
    </div>
    <?php endif; ?>

    <div class="container-fluid py-4">
        <!-- Panel de estadísticas -->
        <div class="row g-4 mb-4 px-3">
            <div class="col-md-6 col-sm-12">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="stats-number"><?= number_format($total_registros) ?></div>
                    <div class="stats-label">Total Seguimientos</div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-folder"></i>
                    </div>
                    <div class="stats-number"><?= number_format($estadisticas['casos_unicos'] ?? 0) ?></div>
                    <div class="stats-label">Casos Únicos</div>
                </div>
            </div>
        </div>

        <!-- Panel de filtros -->
        <div class="filter-card">
            <h3 class="filter-title">
                <i class="fas fa-filter"></i> Filtros de Búsqueda
            </h3>
            <form method="get" id="formBusqueda">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="codigo_caso" class="form-label">
                            <i class="fas fa-hashtag me-1"></i> Código del Caso
                        </label>
                        <input 
                            type="text" 
                            class="form-control custom-input" 
                            id="codigo_caso" 
                            name="codigo_caso"
                            placeholder="Buscar por código..."
                            value="<?= htmlspecialchars($filtro) ?>"
                        >
                    </div>
                    <?php if (!empty($tipos_seguimiento)): ?>
                    <div class="col-md-6">
                        <label for="tipo_seguimiento" class="form-label">
                            <i class="fas fa-tag me-1"></i> Tipo de Seguimiento
                        </label>
                        <select class="form-control custom-input" id="tipo_seguimiento" name="tipo_seguimiento">
                            <option value="">Todos los tipos</option>
                            <?php foreach ($tipos_seguimiento as $tipo): ?>
                                <option value="<?= htmlspecialchars($tipo) ?>" 
                                    <?= (isset($_GET['tipo_seguimiento']) && $_GET['tipo_seguimiento'] == $tipo) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($tipo) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="col-12">
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn btn-primary-custom btn-custom">
                                <i class="fas fa-search me-1"></i> Buscar
                            </button>
                            <button type="button" class="btn btn-secondary-custom btn-custom" onclick="limpiarFiltros()">
                                <i class="fas fa-broom me-1"></i> Limpiar
                            </button>
                            <?php if (!empty($filtro) || isset($_GET['tipo_seguimiento'])): ?>
                                <a href="?" class="btn btn-custom" style="background: linear-gradient(135deg, #2ecc71, #27ae60); color: white;">
                                    <i class="fas fa-eye me-1"></i> Ver Todos
                                </a>
                            <?php endif; ?>
                            <a href="?debug=1" class="btn btn-custom" style="background: linear-gradient(135deg, #f39c12, #e67e22); color: white;">
                                <i class="fas fa-bug me-1"></i> Debug
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Indicadores de búsqueda activa -->
        <?php if (!empty($filtro) || isset($_GET['tipo_seguimiento'])): ?>
        <div class="alert alert-info d-flex align-items-center mb-4 mx-3" role="alert" style="border-radius: 10px; border-left: 5px solid #3498db;">
            <i class="fas fa-info-circle me-3 fs-4"></i>
            <div>
                <h5 class="alert-heading mb-1">Filtros aplicados:</h5>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    <?php if (!empty($filtro)): ?>
                        <span class="search-badge">
                            <i class="fas fa-filter"></i> Código: <?= htmlspecialchars($filtro) ?>
                        </span>
                    <?php endif; ?>
                    <?php if (isset($_GET['tipo_seguimiento']) && !empty($_GET['tipo_seguimiento'])): ?>
                        <span class="search-badge" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">
                            <i class="fas fa-tag"></i> Tipo: <?= htmlspecialchars($_GET['tipo_seguimiento']) ?>
                        </span>
                    <?php endif; ?>
                    <span class="search-badge" style="background: linear-gradient(135deg, #2c3e50, #34495e);">
                        <i class="fas fa-database"></i> Resultados: <?= $total_registros ?>
                    </span>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Tabla de resultados -->
        <div class="table-container">
            <div class="table-header">
                <h3 class="table-title">
                    <i class="fas fa-table me-2"></i> Lista de Seguimientos
                </h3>
                <div>
                    <a href="index.php" class="btn btn-custom btn-secondary-custom me-2">
                        <i class="fas fa-home me-1"></i> Inicio
                    </a>
                    <button class="btn btn-custom btn-primary-custom" onclick="window.print()">
                        <i class="fas fa-print me-1"></i> Imprimir
                    </button>
                </div>
            </div>

            <div class="p-3">
                <?php if ($resultado && $total_registros > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <?php 
                                // Mostrar solo las primeras 8 columnas para no sobrecargar
                                $columnas_mostrar = array_slice($columnas_disponibles, 0, 8);
                                foreach ($columnas_mostrar as $columna): ?>
                                    <th><?= obtenerNombreAmigable($columna) ?></th>
                                <?php endforeach; ?>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($fila = $resultado->fetch_assoc()): ?>
                                <tr>
                                    <?php foreach ($columnas_mostrar as $columna): 
                                        $valor = $fila[$columna] ?? '';
                                        $valor_mostrar = htmlspecialchars($valor);
                                        
                                        // Truncar texto largo
                                        if (strlen($valor_mostrar) > 50) {
                                            $valor_mostrar = substr($valor_mostrar, 0, 50) . '...';
                                        }
                                        
                                        // Aplicar formato especial a ciertas columnas
                                        if (strpos(strtolower($columna), 'fecha') !== false && !empty($valor)) {
                                            $valor_mostrar = date('d/m/Y', strtotime($valor));
                                        }
                                        
                                        if (strpos(strtolower($columna), 'tipo') !== false && !empty($valor)) {
                                            $tipo_lower = strtolower($valor);
                                            $clase = 'badge-seguimiento';
                                            if (strpos($tipo_lower, 'inicial') !== false) $clase = 'badge-inicial';
                                            if (strpos($tipo_lower, 'cierre') !== false) $clase = 'badge-cierre';
                                    ?>
                                        <td><span class="badge-type <?= $clase ?>"><?= $valor_mostrar ?></span></td>
                                    <?php } elseif (strpos(strtolower($columna), 'hora') !== false && !empty($valor)) { ?>
                                        <td><span class="time-badge"><?= $valor_mostrar ?></span></td>
                                    <?php } else { ?>
                                        <td>
                                            <div class="scrollable-content" title="<?= htmlspecialchars($fila[$columna] ?? '') ?>">
                                                <?= $valor_mostrar ?>
                                            </div>
                                        </td>
                                    <?php } endforeach; ?>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="action-btn btn-view" onclick="verDetalles(<?= htmlspecialchars(json_encode($fila)) ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-results">
                        <div class="no-results-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="mb-3" style="color: #7f8c8d;">No se encontraron resultados</h3>
                        <p class="mb-4">No hay seguimientos que coincidan con los criterios de búsqueda.</p>
                        <a href="?" class="btn btn-primary-custom btn-custom">
                            <i class="fas fa-eye me-1"></i> Ver Todos los Seguimientos
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                <i class="fas fa-database me-2"></i>
                Sistema de Gestión Jurídica | 
                <strong><?= number_format($total_registros) ?></strong> registros encontrados | 
                <?= date('d/m/Y H:i:s') ?>
            </p>
            <p class="mt-2" style="font-size: 0.9rem;">
                <i class="fas fa-info-circle me-1"></i>
                Columnas detectadas: <?= count($columnas_disponibles) ?>
            </p>
        </div>
    </div>
</div>

<!-- Modal para ver detalles -->
<div class="modal fade" id="detallesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-file-alt me-2"></i> Detalles del Seguimiento</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detallesContenido">
                <!-- Los detalles se cargarán aquí dinámicamente -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary-custom btn-custom" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Función para limpiar filtros
    function limpiarFiltros() {
        document.getElementById('codigo_caso').value = '';
        <?php if (!empty($tipos_seguimiento)): ?>
        document.getElementById('tipo_seguimiento').value = '';
        <?php endif; ?>
        document.getElementById('formBusqueda').submit();
    }

    // Función para ver detalles
    function verDetalles(datos) {
        let contenido = '<div class="row">';
        
        // Mostrar todas las columnas disponibles
        <?php foreach ($columnas_disponibles as $columna): ?>
        if (datos['<?= $columna ?>'] !== undefined) {
            let valor = datos['<?= $columna ?>'] || 'N/A';
            let nombreAmigable = '<?= obtenerNombreAmigable($columna) ?>';
            
            contenido += `
                <div class="col-md-6 mb-3">
                    <label class="form-label"><strong>${nombreAmigable}:</strong></label>
                    <div class="form-control-static p-2 border rounded">
                        ${valor}
                    </div>
                </div>
            `;
        }
        <?php endforeach; ?>
        
        contenido += '</div>';
        
        document.getElementById('detallesContenido').innerHTML = contenido;
        const detallesModal = new bootstrap.Modal(document.getElementById('detallesModal'));
        detallesModal.show();
    }

    // Animación para las tarjetas de estadísticas
    document.addEventListener('DOMContentLoaded', function() {
        const statsCards = document.querySelectorAll('.stats-card');
        statsCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
    });
</script>

</body>
</html>

<?php
// Cerrar conexión
if (isset($conexion)) {
    $conexion->close();
}
?>