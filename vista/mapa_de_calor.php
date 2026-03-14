<?php
// config.php - Configuración de conexión a la base de datos
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'juridico';

// Crear conexión
$conn = new mysqli($host, $user, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Establecer charset
$conn->set_charset("utf8");

// --- VERIFICAR SI LAS FUNCIONES YA EXISTEN ANTES DE DEFINIRLAS ---

// Función para obtener datos con filtros
if (!function_exists('obtenerDatosFiltrados')) {
    function obtenerDatosFiltrados($conn, $filtros = []) {
        $where = "WHERE 1=1";
        $params = [];
        
        // Aplicar filtros si existen
        if (!empty($filtros['comuna']) && $filtros['comuna'] != '') {
            $where .= " AND comuna = ?";
            $params[] = $filtros['comuna'];
        }
        
        if (!empty($filtros['genero']) && $filtros['genero'] != '') {
            $where .= " AND genero = ?";
            $params[] = $filtros['genero'];
        }
        
        if (!empty($filtros['situacion_riesgo']) && $filtros['situacion_riesgo'] != '') {
            $where .= " AND situacion_riesgo = ?";
            $params[] = $filtros['situacion_riesgo'];
        }
        
        // Solo datos válidos
        $where .= " AND comuna IS NOT NULL AND comuna != '' AND comuna != 'N/A'";
        
        return ['where' => $where, 'params' => $params];
    }
}

// Obtener filtros del formulario
$filtros = [
    'comuna' => $_GET['comuna_filtro'] ?? '',
    'genero' => $_GET['genero_filtro'] ?? '',
    'situacion_riesgo' => $_GET['situacion_filtro'] ?? '',
    'variable' => $_GET['variable'] ?? 'comuna'
];

// Construir cláusula WHERE con filtros
$filtroData = obtenerDatosFiltrados($conn, $filtros);
$whereClause = $filtroData['where'];
$params = $filtroData['params'];

// Función para ejecutar consultas con filtros
if (!function_exists('ejecutarConsulta')) {
    function ejecutarConsulta($conn, $sql, $params = []) {
        $stmt = $conn->prepare($sql);
        
        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        return $stmt->get_result();
    }
}

// Obtener datos con filtros aplicados
if (!function_exists('obtenerDatosPorVariableFiltrados')) {
    function obtenerDatosPorVariableFiltrados($conn, $columna, $whereClause, $params) {
        $datos = array();
        
        $sql = "SELECT $columna, COUNT(*) as total 
                FROM formulario 
                $whereClause 
                GROUP BY $columna 
                ORDER BY total DESC 
                LIMIT 15";
        
        $result = ejecutarConsulta($conn, $sql, $params);
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $datos[$row[$columna]] = $row['total'];
            }
        }
        
        return $datos;
    }
}

// Obtener valores únicos para los filtros
if (!function_exists('obtenerValoresUnicosFiltrados')) {
    function obtenerValoresUnicosFiltrados($conn, $columna, $whereClause = "WHERE 1=1", $params = []) {
        $valores = array();
        
        $sql = "SELECT DISTINCT $columna 
                FROM formulario 
                $whereClause 
                ORDER BY $columna";
        
        $result = ejecutarConsulta($conn, $sql, $params);
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                if (!empty($row[$columna]) && $row[$columna] != 'N/A') {
                    $valores[] = $row[$columna];
                }
            }
        }
        
        return $valores;
    }
}

// Obtener datos para Population Pyramid (edad y género)
if (!function_exists('obtenerDatosPiramidePoblacional')) {
    function obtenerDatosPiramidePoblacional($conn, $whereClause, $params) {
        $datos = array();
        
        // Verificar si existe la columna de edad
        $check_age = $conn->query("SHOW COLUMNS FROM formulario LIKE 'edad'");
        if ($check_age->num_rows === 0) {
            // Intentar con otras posibles columnas de edad
            $check_age = $conn->query("SHOW COLUMNS FROM formulario LIKE '%edad%'");
        }
        
        if ($check_age->num_rows > 0) {
            $columna_edad = 'edad';
            // Buscar el nombre exacto de la columna
            $columnas = $check_age->fetch_all(MYSQLI_ASSOC);
            foreach ($columnas as $col) {
                if (strpos(strtolower($col['Field']), 'edad') !== false) {
                    $columna_edad = $col['Field'];
                    break;
                }
            }
            
            $sql = "SELECT 
                        COALESCE(NULLIF(TRIM(genero), ''), 'Sin información') AS genero,
                        CASE 
                            WHEN $columna_edad IS NULL OR $columna_edad = '' OR $columna_edad = '0' THEN 'Sin información'
                            WHEN CAST($columna_edad AS UNSIGNED) <= 12 THEN '0-12'
                            WHEN CAST($columna_edad AS UNSIGNED) <= 17 THEN '13-17'
                            WHEN CAST($columna_edad AS UNSIGNED) <= 25 THEN '18-25'
                            WHEN CAST($columna_edad AS UNSIGNED) <= 35 THEN '26-35'
                            WHEN CAST($columna_edad AS UNSIGNED) <= 50 THEN '36-50'
                            WHEN CAST($columna_edad AS UNSIGNED) <= 65 THEN '51-65'
                            ELSE '66+'
                        END AS grupo_edad,
                        COUNT(*) as total
                    FROM formulario 
                    $whereClause
                    GROUP BY genero, grupo_edad
                    ORDER BY 
                        CASE genero 
                            WHEN 'Femenino' THEN 1
                            WHEN 'Masculino' THEN 2
                            ELSE 3
                        END,
                        CASE grupo_edad
                            WHEN '0-12' THEN 1
                            WHEN '13-17' THEN 2
                            WHEN '18-25' THEN 3
                            WHEN '26-35' THEN 4
                            WHEN '36-50' THEN 5
                            WHEN '51-65' THEN 6
                            WHEN '66+' THEN 7
                            ELSE 8
                        END";
            
            $result = ejecutarConsulta($conn, $sql, $params);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $datos[] = $row;
                }
            }
        }
        
        return $datos;
    }
}

// Obtener datos para gráfico de red de presuntos autores
if (!function_exists('obtenerDatosRedAutores')) {
    function obtenerDatosRedAutores($conn, $whereClause, $params) {
        $datos = array();
        
        // Obtener los 20 presuntos autores más frecuentes
        $sql = "SELECT presuntos_autores, COUNT(*) as total 
                FROM formulario 
                $whereClause 
                AND presuntos_autores IS NOT NULL 
                AND presuntos_autores != '' 
                AND presuntos_autores != 'N/A'
                GROUP BY presuntos_autores 
                ORDER BY total DESC 
                LIMIT 20";
        
        $result = ejecutarConsulta($conn, $sql, $params);
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $datos[] = $row;
            }
        }
        
        return $datos;
    }
}

// Obtener datos cruzados con filtros
if (!function_exists('obtenerDatosCruzadosFiltrados')) {
    function obtenerDatosCruzadosFiltrados($conn, $var1, $var2, $whereClause, $params) {
        $datos = array();
        
        $sql = "SELECT $var1, $var2, COUNT(*) as total 
                FROM formulario 
                $whereClause 
                  AND $var2 IS NOT NULL AND $var2 != '' AND $var2 != 'N/A'
                GROUP BY $var1, $var2 
                ORDER BY $var1, $var2";
        
        $result = ejecutarConsulta($conn, $sql, $params);
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                if (!isset($datos[$row[$var1]])) {
                    $datos[$row[$var1]] = array();
                }
                $datos[$row[$var1]][$row[$var2]] = $row['total'];
            }
        }
        
        return $datos;
    }
}

// --- AGREGAR: Función para obtener datos de fecha_recepcion ---
if (!function_exists('obtenerDatosFechas')) {
    function obtenerDatosFechas($conn, $whereClause, $params) {
        $datos = array();
        
        // Verificar si existe la columna fecha_recepcion
        $check_date = $conn->query("SHOW COLUMNS FROM formulario LIKE 'fecha_recepcion'");
        if ($check_date->num_rows === 0) {
            // Intentar con otras posibles columnas de fecha
            $check_date = $conn->query("SHOW COLUMNS FROM formulario LIKE '%fecha%'");
        }
        
        if ($check_date->num_rows > 0) {
            $columna_fecha = 'fecha_recepcion';
            // Buscar el nombre exacto de la columna
            $columnas = $check_date->fetch_all(MYSQLI_ASSOC);
            foreach ($columnas as $col) {
                if (strpos(strtolower($col['Field']), 'fecha') !== false) {
                    $columna_fecha = $col['Field'];
                    break;
                }
            }
            
            // Consulta para agrupar por fecha_recepcion
            $sql = "SELECT 
                        DATE($columna_fecha) as fecha,
                        COUNT(*) as total
                    FROM formulario 
                    $whereClause 
                    AND $columna_fecha IS NOT NULL 
                    AND $columna_fecha != ''
                    GROUP BY DATE($columna_fecha)
                    ORDER BY fecha";
            
            $result = ejecutarConsulta($conn, $sql, $params);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $datos[$row['fecha']] = $row['total'];
                }
            }
        }
        
        return $datos;
    }
}

// --- AGREGAR: Función para obtener datos de fecha_recepcion por categorías ---
if (!function_exists('obtenerDatosFechasPorCategoria')) {
    function obtenerDatosFechasPorCategoria($conn, $categoria, $whereClause, $params) {
        $datos = array();
        
        // Verificar si existe la columna fecha_recepcion
        $check_date = $conn->query("SHOW COLUMNS FROM formulario LIKE 'fecha_recepcion'");
        if ($check_date->num_rows === 0) {
            $check_date = $conn->query("SHOW COLUMNS FROM formulario LIKE '%fecha%'");
        }
        
        if ($check_date->num_rows > 0) {
            $columna_fecha = 'fecha_recepcion';
            $columnas = $check_date->fetch_all(MYSQLI_ASSOC);
            foreach ($columnas as $col) {
                if (strpos(strtolower($col['Field']), 'fecha') !== false) {
                    $columna_fecha = $col['Field'];
                    break;
                }
            }
            
            // Verificar si existe la categoría
            $check_cat = $conn->query("SHOW COLUMNS FROM formulario LIKE '$categoria'");
            if ($check_cat->num_rows === 0) {
                return $datos;
            }
            
            $sql = "SELECT 
                        DATE($columna_fecha) as fecha,
                        $categoria,
                        COUNT(*) as total
                    FROM formulario 
                    $whereClause 
                    AND $columna_fecha IS NOT NULL 
                    AND $columna_fecha != ''
                    AND $categoria IS NOT NULL 
                    AND $categoria != ''
                    GROUP BY DATE($columna_fecha), $categoria
                    ORDER BY fecha, $categoria";
            
            $result = ejecutarConsulta($conn, $sql, $params);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    if (!isset($datos[$row[$categoria]])) {
                        $datos[$row[$categoria]] = array();
                    }
                    $datos[$row[$categoria]][$row['fecha']] = $row['total'];
                }
            }
        }
        
        return $datos;
    }
}

// Función para generar gradiente azul
if (!function_exists('generarGradienteAzul')) {
    function generarGradienteAzul($valor, $max) {
        global $bluePalette;
        
        if ($max == 0) return $bluePalette[0];
        
        $intensidad = $valor / $max;
        $index = floor($intensidad * 9); // Usar primeros 10 tonos para intensidad
        
        return $bluePalette[$index];
    }
}

// --- CÓDIGO PRINCIPAL ---

// Obtener datos para diferentes variables con filtros
$comunas = obtenerDatosPorVariableFiltrados($conn, 'comuna', $whereClause, $params);
$generos = obtenerDatosPorVariableFiltrados($conn, 'genero', $whereClause, $params);
$situaciones_riesgo = obtenerDatosPorVariableFiltrados($conn, 'situacion_riesgo', $whereClause, $params);
$grupos_etnicos = obtenerDatosPorVariableFiltrados($conn, 'grupo_etnico', $whereClause, $params);
$victimas = obtenerDatosPorVariableFiltrados($conn, 'victima', $whereClause, $params);
$remisiones = obtenerDatosPorVariableFiltrados($conn, 'remision_caso', $whereClause, $params);
$autores = obtenerDatosPorVariableFiltrados($conn, 'presuntos_autores', $whereClause, $params);
$territorios = obtenerDatosPorVariableFiltrados($conn, 'territorio', $whereClause, $params);

// Obtener datos para pirámide poblacional
$piramide_data = obtenerDatosPiramidePoblacional($conn, $whereClause, $params);
$has_age_data = !empty($piramide_data);

// Obtener datos para gráfico de red de autores
$red_autores_data = obtenerDatosRedAutores($conn, $whereClause, $params);
$has_autores_data = !empty($red_autores_data) && count($red_autores_data) > 0;

// --- AGREGAR: Obtener datos de fechas ---
$fechas_data = obtenerDatosFechas($conn, $whereClause, $params);
$fechas_comuna_data = obtenerDatosFechasPorCategoria($conn, 'comuna', $whereClause, $params);
$fechas_genero_data = obtenerDatosFechasPorCategoria($conn, 'genero', $whereClause, $params);
$has_fecha_data = !empty($fechas_data);

// Obtener valores únicos para los dropdowns (sin filtros)
$comunas_lista = obtenerValoresUnicosFiltrados($conn, 'comuna');
$generos_lista = obtenerValoresUnicosFiltrados($conn, 'genero');
$situaciones_lista = obtenerValoresUnicosFiltrados($conn, 'situacion_riesgo');

$comuna_genero = obtenerDatosCruzadosFiltrados($conn, 'comuna', 'genero', $whereClause, $params);
$comuna_situacion = obtenerDatosCruzadosFiltrados($conn, 'comuna', 'situacion_riesgo', $whereClause, $params);

// Obtener estadísticas generales con filtros
$total_casos_sql = "SELECT COUNT(*) as total FROM formulario $whereClause";
$total_result = ejecutarConsulta($conn, $total_casos_sql, $params);
$total_casos = $total_result->fetch_assoc()['total'];

// Paleta de colores azules
$bluePalette = [
    '#1E3A8A', '#1E40AF', '#1D4ED8', '#2563EB', '#3B82F6',
    '#60A5FA', '#93C5FD', '#BFDBFE', '#DBEAFE', '#EFF6FF',
    '#0369A1', '#0EA5E9', '#38BDF8', '#7DD3FC', '#BAE6FD',
    '#0C4A6E', '#0369A1', '#0284C7', '#0EA5E9', '#38BDF8'
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌊 Dashboard Azul - Análisis Jurídico Inteligente</title>
    
    <!-- ApexCharts CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.35.0/dist/apexcharts.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Select2 para dropdowns mejorados -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <!-- amCharts 5 para gráficos especiales -->
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/radar.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    
    <style>
        :root {
            --primary-blue: #1E3A8A;
            --secondary-blue: #2563EB;
            --accent-blue: #3B82F6;
            --light-blue: #60A5FA;
            --lighter-blue: #DBEAFE;
            --dark-blue: #1E40AF;
            --gradient-primary: linear-gradient(135deg, #1E3A8A 0%, #3B82F6 100%);
            --gradient-secondary: linear-gradient(135deg, #0EA5E9 0%, #38BDF8 100%);
            --gradient-light: linear-gradient(135deg, #DBEAFE 0%, #EFF6FF 100%);
            --gradient-card: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            --shadow-blue: 0 10px 25px rgba(30, 64, 175, 0.1);
            --shadow-blue-hover: 0 20px 40px rgba(30, 64, 175, 0.2);
            --border-radius-lg: 20px;
            --border-radius-md: 12px;
            --border-radius-sm: 8px;
            --timeline-color: #8B5CF6;
            --timeline-gradient: linear-gradient(135deg, #8B5CF6 0%, #A78BFA 100%);
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            color: #1e293b;
            line-height: 1.6;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1800px;
            margin: 0 auto;
            padding: 25px;
        }
        
        /* Header Azul */
        .dashboard-header {
            background: var(--gradient-primary);
            color: white;
            padding: 50px 40px;
            border-radius: var(--border-radius-lg);
            margin-bottom: 40px;
            box-shadow: var(--shadow-blue);
            position: relative;
            overflow: hidden;
            animation: fadeInDown 0.8s ease-out;
        }
        
        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,192L48,197.3C96,203,192,213,288,229.3C384,245,480,267,576,250.7C672,235,768,181,864,181.3C960,181,1056,235,1152,234.7C1248,235,1344,181,1392,154.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            opacity: 0.3;
            animation: wave 20s linear infinite;
        }
        
        @keyframes wave {
            0% { background-position-x: 0; }
            100% { background-position-x: 1440px; }
        }
        
        .header-content {
            position: relative;
            z-index: 2;
        }
        
        .dashboard-header h1 {
            font-size: 3.2rem;
            margin-bottom: 15px;
            font-weight: 800;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.2);
            animation: slideInLeft 0.8s ease-out;
        }
        
        .dashboard-header p {
            font-size: 1.3rem;
            opacity: 0.95;
            max-width: 800px;
            margin: 0 auto;
            animation: slideInRight 0.8s ease-out 0.2s both;
        }
        
        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: var(--gradient-card);
            border-radius: var(--border-radius-lg);
            padding: 30px;
            box-shadow: var(--shadow-blue);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(59, 130, 246, 0.1);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: var(--gradient-secondary);
        }
        
        .stat-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: var(--shadow-blue-hover);
        }
        
        .stat-card i {
            font-size: 2.8rem;
            margin-bottom: 20px;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-card h3 {
            color: #475569;
            margin-bottom: 15px;
            font-size: 1.1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stat-number {
            font-size: 3.2rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin: 15px 0;
        }
        
        /* Filtros Mejorados */
        .filters-section {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 35px;
            margin-bottom: 40px;
            box-shadow: var(--shadow-blue);
            border: 1px solid #e2e8f0;
            animation: fadeIn 0.8s ease-out 0.3s both;
        }
        
        .section-title {
            font-size: 2rem;
            color: var(--primary-blue);
            margin: 40px 0 25px 0;
            padding-bottom: 15px;
            border-bottom: 3px solid;
            border-image: var(--gradient-primary) 1;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: fadeInLeft 0.6s ease-out;
        }
        
        .section-title i {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .filter-group label {
            font-weight: 600;
            color: var(--primary-blue);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
        }
        
        .filter-group label i {
            color: var(--secondary-blue);
        }
        
        /* Select2 personalizado */
        .select2-container--default .select2-selection--single {
            border: 2px solid #e2e8f0;
            border-radius: var(--border-radius-sm);
            height: 52px;
            padding: 5px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: var(--secondary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 40px;
            color: #334155;
            font-weight: 500;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 50px;
        }
        
        /* Botones */
        .button-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 25px;
        }
        
        .btn {
            padding: 16px 28px;
            border: none;
            border-radius: var(--border-radius-sm);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            min-width: 200px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .btn-primary {
            background: var(--gradient-primary);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(30, 64, 175, 0.3);
        }
        
        .btn-secondary {
            background: var(--gradient-secondary);
            color: white;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #059669 0%, #10B981 100%);
            color: white;
        }
        
        .btn-reset {
            background: linear-gradient(135deg, #6B7280 0%, #9CA3AF 100%);
            color: white;
        }
        
        /* Botón Temporal - NUEVO */
        .btn-temporal {
            background: linear-gradient(135deg, #8B5CF6 0%, #A78BFA 100%);
            color: white;
        }
        
        .btn-temporal:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(139, 92, 246, 0.3);
        }
        
        /* Grid de Gráficos */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(650px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        @media (max-width: 1400px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .chart-card {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 30px;
            box-shadow: var(--shadow-blue);
            position: relative;
            border: 1px solid #e2e8f0;
            animation: fadeInUp 0.6s ease-out;
            transition: transform 0.3s ease;
        }
        
        .chart-card:hover {
            transform: translateY(-5px);
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f1f5f9;
        }
        
        .chart-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .chart-title i {
            color: var(--secondary-blue);
            font-size: 1.8rem;
        }
        
        /* Heatmap Mejorado */
        .heatmap-section {
            animation: fadeIn 0.8s ease-out 0.4s both;
        }
        
        .heatmap-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }
        
        .heatmap-item {
            background: white;
            border-radius: var(--border-radius-md);
            padding: 22px;
            box-shadow: var(--shadow-blue);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            animation: zoomIn 0.5s ease-out;
        }
        
        .heatmap-item:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: var(--shadow-blue-hover);
        }
        
        .heatmap-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient-primary);
        }
        
        .heatmap-label {
            font-weight: 700;
            margin-bottom: 12px;
            color: var(--primary-blue);
            font-size: 1.2rem;
        }
        
        .heatmap-value {
            font-size: 2.2rem;
            font-weight: 800;
            margin: 15px 0;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Tablas Mejoradas */
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-blue);
            animation: fadeInUp 0.6s ease-out 0.5s both;
        }
        
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: var(--border-radius-lg);
            overflow: hidden;
        }
        
        thead {
            background: var(--gradient-primary);
        }
        
        th {
            color: white;
            padding: 22px;
            text-align: left;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
        }
        
        th:first-child {
            border-top-left-radius: var(--border-radius-lg);
        }
        
        th:last-child {
            border-top-right-radius: var(--border-radius-lg);
        }
        
        td {
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-weight: 500;
        }
        
        tr:hover {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.05) 0%, rgba(37, 99, 235, 0.05) 100%);
        }
        
        /* Footer */
        .dashboard-footer {
            text-align: center;
            margin-top: 60px;
            padding: 40px;
            color: #64748b;
            font-size: 0.95rem;
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-blue);
            animation: fadeIn 0.8s ease-out 0.6s both;
        }
        
        .footer-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }
        
        .footer-stat {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .footer-stat-value {
            font-size: 2rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Animaciones */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        /* Loading */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .loading-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .spinner {
            width: 70px;
            height: 70px;
            border: 6px solid #e2e8f0;
            border-top-color: var(--secondary-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .chart-card {
                padding: 20px;
            }
            
            .heatmap-container {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            }
            
            .dashboard-header h1 {
                font-size: 2.2rem;
            }
            
            .filter-grid {
                grid-template-columns: 1fr;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
        
        /* Tooltips personalizados para gráficos */
        .apexcharts-tooltip {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%) !important;
            border: 1px solid rgba(59, 130, 246, 0.3) !important;
            border-radius: 12px !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2) !important;
        }
        
        .apexcharts-tooltip-title {
            background: transparent !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #94a3b8 !important;
            font-weight: 600 !important;
        }
        
        .apexcharts-tooltip-series-group {
            padding: 10px 15px !important;
        }
        
        /* ESTILOS ESPECÍFICOS PARA GRÁFICOS AMCHARTS CORREGIDOS */
        .special-charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        @media (max-width: 1400px) {
            .special-charts-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 1200px) {
            .special-charts-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .chart-card-special {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 25px;
            box-shadow: var(--shadow-blue);
            position: relative;
            border: 1px solid #e2e8f0;
            animation: fadeInUp 0.6s ease-out;
            transition: transform 0.3s ease;
            height: 600px;
            display: flex;
            flex-direction: column;
        }
        
        .chart-card-special:hover {
            transform: translateY(-5px);
        }
        
        .chart-card-special .chart-header {
            margin-bottom: 15px;
            padding-bottom: 15px;
            flex-shrink: 0;
        }
        
        .pyramid-info,
        .timeline-info {
            font-size: 0.85rem;
            color: #64748b;
            margin: 10px 0;
            padding: 10px 12px;
            background: #f8fafc;
            border-radius: 8px;
            border-left: 4px solid;
            flex-shrink: 0;
        }
        
        .pyramid-info {
            border-left-color: #3B82F6;
        }
        
        .timeline-info {
            border-left-color: var(--timeline-color);
        }
        
        .pyramid-info i {
            margin-right: 8px;
            color: #3B82F6;
        }
        
        .timeline-info i {
            margin-right: 8px;
            color: var(--timeline-color);
        }
        
        /* Contenedores de gráficos ajustados */
        .amchart-container {
            flex: 1;
            width: 100%;
            min-height: 350px;
            position: relative;
            overflow: hidden;
        }
        
        /* AGREGAR: Estilos para el gráfico de timeline */
        .timeline-chart-container {
            flex: 1;
            width: 100%;
            min-height: 380px;
            position: relative;
            overflow: hidden;
        }
        
        #populationPyramidChart,
        #linkedPieCharts,
        #autoresNetworkChart,
        #timelineChart {
            width: 100%;
            height: 100%;
            min-height: 350px;
        }
        
        /* Ajustes específicos para la pirámide */
        .am5chart-container {
            width: 100% !important;
            height: 100% !important;
        }
        
        /* Leyenda para gráficos vinculados */
        .linked-legend,
        .timeline-legend {
            background: #f8fafc;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            margin-top: 15px;
            flex-shrink: 0;
        }
        
        .legend-grid,
        .timeline-legend-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            max-height: 120px;
            overflow-y: auto;
            padding-right: 5px;
        }
        
        .legend-grid::-webkit-scrollbar,
        .timeline-legend-grid::-webkit-scrollbar {
            width: 6px;
        }
        
        .legend-grid::-webkit-scrollbar-track,
        .timeline-legend-grid::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .legend-grid::-webkit-scrollbar-thumb,
        .timeline-legend-grid::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .legend-item,
        .timeline-legend-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .timeline-legend-item:hover {
            background: rgba(139, 92, 246, 0.1);
            border-radius: 5px;
            padding: 6px 10px;
        }
        
        .legend-color,
        .timeline-legend-color {
            width: 14px;
            height: 14px;
            border-radius: 3px;
            flex-shrink: 0;
        }
        
        .timeline-legend-color {
            width: 16px;
            height: 16px;
        }
        
        .legend-text,
        .timeline-legend-text {
            font-size: 0.85rem;
            color: #334155;
            line-height: 1.3;
            transition: all 0.3s ease;
        }
        
        .timeline-legend-item.hidden .timeline-legend-color {
            opacity: 0.3;
        }
        
        .timeline-legend-item.hidden .timeline-legend-text {
            color: #94a3b8;
            text-decoration: line-through;
        }
        
        /* Leyenda para gráfico de autores */
        .autores-legend {
            background: #f8fafc;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            margin-top: 15px;
            flex-shrink: 0;
        }
        
        .autores-legend-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            max-height: 100px;
            overflow-y: auto;
            padding-right: 5px;
        }
        
        .autores-legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 0;
        }
        
        .autores-legend-color {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        
        .autores-legend-text {
            font-size: 0.8rem;
            color: #334155;
            line-height: 1.2;
        }
        
        /* Mensajes de no datos */
        .no-data-message {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex: 1;
            color: #64748b;
            text-align: center;
            padding: 30px 20px;
            height: 100%;
        }
        
        .no-data-message i {
            font-size: 3.5rem;
            margin-bottom: 15px;
            opacity: 0.5;
            color: #94a3b8;
        }
        
        .no-data-message h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: #475569;
        }
        
        .no-data-message p {
            font-size: 0.95rem;
            line-height: 1.5;
            max-width: 400px;
        }
        
        /* Loading para gráficos */
        .chart-loading {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #64748b;
            gap: 15px;
        }
        
        .chart-loading-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #e2e8f0;
            border-top-color: var(--secondary-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        /* Ajustes responsivos para gráficos especiales */
        @media (max-width: 1400px) {
            .chart-card-special {
                height: 550px;
            }
            
            .amchart-container,
            .timeline-chart-container {
                min-height: 300px;
            }
        }
        
        @media (max-width: 768px) {
            .chart-card-special {
                height: auto;
                min-height: 500px;
            }
            
            .special-charts-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .legend-grid,
            .timeline-legend-grid {
                grid-template-columns: 1fr;
                max-height: 150px;
            }
            
            .autores-legend-grid {
                grid-template-columns: 1fr;
                max-height: 120px;
            }
        }
        
        /* Ajustes para evitar desbordamiento */
        .amcharts-chart-div {
            width: 100% !important;
            height: 100% !important;
            overflow: visible !important;
        }
        
        .amcharts-pie-chart-div {
            width: 100% !important;
            height: 100% !important;
        }
        
        /* Estilos para los botones de acción en gráficos */
        .chart-action-btn {
            background: #6c757d;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            margin-left: 8px;
        }
        
        .chart-action-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        .chart-action-btn i {
            font-size: 12px;
        }
        
        /* Ajuste de tamaño de texto en gráficos */
        .am5-axis-label {
            font-size: 11px !important;
        }
        
        .am5-tooltip {
            font-size: 12px !important;
        }
        
        /* Ajuste de leyendas */
        .am5-legend {
            font-size: 11px !important;
        }
        
        /* Estilos específicos para gráfico de red de autores */
        .autores-network-info {
            font-size: 0.85rem;
            color: #64748b;
            margin: 10px 0;
            padding: 10px 12px;
            background: #f8fafc;
            border-radius: 8px;
            border-left: 4px solid #DC2626;
            flex-shrink: 0;
        }
        
        .autores-network-info i {
            margin-right: 8px;
            color: #DC2626;
        }
        
        /* Animación para notificaciones */
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(30px);
            }
        }
    </style>
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>
    
    <div class="container">
        <header class="dashboard-header">
            <div class="header-content">
                <h1><i class="fas fa-chart-network"></i> Dashboard Jurídico Inteligente</h1>
                <p>Análisis visual avanzado con filtros interactivos en tiempo real</p>
            </div>
        </header>
        
        <div class="stats-container">
            <div class="stat-card">
                <i class="fas fa-file-contract"></i>
                <h3>Total de Casos</h3>
                <div class="stat-number" id="totalCasos"><?php echo $total_casos; ?></div>
                <p>Registros analizados</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Comunas Activas</h3>
                <div class="stat-number" id="totalComunas"><?php echo count($comunas); ?></div>
                <p>Áreas geográficas</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Situaciones Únicas</h3>
                <div class="stat-number" id="totalSituaciones"><?php echo count($situaciones_riesgo); ?></div>
                <p>Categorías de riesgo</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-user-secret"></i>
                <h3>Presuntos Autores</h3>
                <div class="stat-number" id="totalAutores"><?php echo count($autores); ?></div>
                <p>Tipos identificados</p>
            </div>
        </div>
        
        <div class="filters-section">
            <h2 class="section-title"><i class="fas fa-sliders-h"></i> Filtros Interactivos</h2>
            <form id="filterForm" method="GET">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label for="comuna_filtro"><i class="fas fa-map"></i> Filtrar por Comuna:</label>
                        <select id="comuna_filtro" name="comuna_filtro" class="js-select2">
                            <option value="">Todas las comunas</option>
                            <?php foreach($comunas_lista as $comuna): ?>
                                <option value="<?php echo htmlspecialchars($comuna); ?>"
                                    <?php echo ($filtros['comuna'] == $comuna) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($comuna); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="genero_filtro"><i class="fas fa-venus-mars"></i> Filtrar por Género:</label>
                        <select id="genero_filtro" name="genero_filtro" class="js-select2">
                            <option value="">Todos los géneros</option>
                            <?php foreach($generos_lista as $genero): ?>
                                <option value="<?php echo htmlspecialchars($genero); ?>"
                                    <?php echo ($filtros['genero'] == $genero) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($genero); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="situacion_filtro"><i class="fas fa-exclamation-circle"></i> Filtrar por Situación:</label>
                        <select id="situacion_filtro" name="situacion_filtro" class="js-select2">
                            <option value="">Todas las situaciones</option>
                            <?php foreach($situaciones_lista as $situacion): ?>
                                <option value="<?php echo htmlspecialchars($situacion); ?>"
                                    <?php echo ($filtros['situacion_riesgo'] == $situacion) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($situacion); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="variable"><i class="fas fa-chart-bar"></i> Variable Principal:</label>
                        <select id="variable" name="variable" class="js-select2">
                            <option value="comuna" <?php echo ($filtros['variable'] == 'comuna') ? 'selected' : ''; ?>>📍 Comuna</option>
                            <option value="territorio" <?php echo ($filtros['variable'] == 'territorio') ? 'selected' : ''; ?>>🗺️ Territorio</option>
                            <option value="grupo_etnico" <?php echo ($filtros['variable'] == 'grupo_etnico') ? 'selected' : ''; ?>>👥 Grupo Étnico</option>
                            <option value="situacion_riesgo" <?php echo ($filtros['variable'] == 'situacion_riesgo') ? 'selected' : ''; ?>>⚠️ Situación de Riesgo</option>
                            <option value="genero" <?php echo ($filtros['variable'] == 'genero') ? 'selected' : ''; ?>>⚧️ Género</option>
                            <option value="presuntos_autores" <?php echo ($filtros['variable'] == 'presuntos_autores') ? 'selected' : ''; ?>>🦹 Presuntos Autores</option>
                        </select>
                    </div>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Aplicar Filtros
                    </button>
                    <button type="button" onclick="resetFilters()" class="btn btn-reset">
                        <i class="fas fa-broom"></i> Limpiar Filtros
                    </button>
                    <button type="button" onclick="exportDashboard()" class="btn btn-success">
                        <i class="fas fa-download"></i> Exportar Reporte
                    </button>
                    <button type="button" onclick="showAdvancedFilters()" class="btn btn-secondary">
                        <i class="fas fa-cogs"></i> Filtros Avanzados
                    </button>
                    
                    <!-- Botón para Análisis Temporal - NUEVO -->
                    <?php
                    // Construir parámetros para mantener los filtros
                    $params = [];
                    if (!empty($filtros['comuna'])) $params[] = 'comuna_filtro=' . urlencode($filtros['comuna']);
                    if (!empty($filtros['genero'])) $params[] = 'genero_filtro=' . urlencode($filtros['genero']);
                    if (!empty($filtros['situacion_riesgo'])) $params[] = 'situacion_filtro=' . urlencode($filtros['situacion_riesgo']);
                    if (!empty($filtros['variable'])) $params[] = 'variable=' . urlencode($filtros['variable']);
                    $query_string = $params ? '?' . implode('&', $params) : '';
                    ?>
                    
                    <a href="series_año.php<?php echo $query_string; ?>" class="btn btn-temporal" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fas fa-calendar-alt"></i> Análisis Temporal de Registros
                    </a>
                </div>
            </form>
        </div>
        
        <!-- Sección de Gráficos Especiales -->
        <h2 class="section-title"><i class="fas fa-chart-pie"></i> Gráficos Especiales</h2>
        
        <div class="special-charts-grid">
            <!-- Population Pyramid para Género y Edad -->
            <div class="chart-card-special">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-people-arrows"></i> Pirámide Poblacional (Género y Edad)
                    </div>
                    <div class="chart-actions">
                        <button type="button" class="chart-action-btn" onclick="refreshPyramidChart()">
                            <i class="fas fa-redo"></i> Actualizar
                        </button>
                    </div>
                </div>
                
                <?php if ($has_age_data): ?>
                    <div class="pyramid-info">
                        <i class="fas fa-info-circle"></i> Distribución por género y grupos de edad
                    </div>
                    <div class="amchart-container">
                        <div id="populationPyramidChart"></div>
                    </div>
                <?php else: ?>
                    <div class="no-data-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Datos no disponibles</h3>
                        <p>No se encontró información de edad en la base de datos.</p>
                        <p>Verifique que exista la columna 'edad' en la tabla 'formulario'.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- AGREGAR: Gráfico de Timeline para fecha_recepcion -->
            <div class="chart-card-special">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-calendar-alt"></i> Serie Temporal - Fecha de Recepción
                    </div>
                    <div class="chart-actions">
                        <button type="button" class="chart-action-btn" onclick="refreshTimelineChart()">
                            <i class="fas fa-redo"></i> Actualizar
                        </button>
                        <button type="button" class="chart-action-btn" onclick="toggleTimelineView()">
                            <i class="fas fa-exchange-alt"></i> Cambiar Vista
                        </button>
                    </div>
                </div>
                
                <?php if ($has_fecha_data): ?>
                    <div class="timeline-info">
                        <i class="fas fa-info-circle"></i> 
                        Evolución temporal de casos recibidos. Pase el cursor sobre la leyenda para resaltar series.
                    </div>
                    <div class="timeline-chart-container">
                        <div id="timelineChart"></div>
                    </div>
                    <div class="timeline-legend">
                        <div class="timeline-legend-grid" id="timelineLegend"></div>
                    </div>
                <?php else: ?>
                    <div class="no-data-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Datos no disponibles</h3>
                        <p>No se encontró información de fecha de recepción en la base de datos.</p>
                        <p>Verifique que exista la columna 'fecha_recepcion' en la tabla 'formulario'.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Two Linked Pie Charts for Victima and Grupo Etnico -->
            <div class="chart-card-special">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-link"></i> Gráficos Vinculados: Víctima y Grupo Étnico
                    </div>
                    <div class="chart-actions">
                        <button type="button" class="chart-action-btn" onclick="refreshLinkedPies()">
                            <i class="fas fa-redo"></i> Actualizar
                        </button>
                    </div>
                </div>
                
                <?php if (!empty($victimas) && !empty($grupos_etnicos)): ?>
                    <div class="amchart-container">
                        <div id="linkedPieCharts"></div>
                    </div>
                    <div class="linked-legend">
                        <div class="legend-grid" id="linkedLegend"></div>
                    </div>
                <?php else: ?>
                    <div class="no-data-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Datos insuficientes</h3>
                        <p>No hay suficiente información para mostrar los gráficos vinculados.</p>
                        <p>Verifique que existan datos en las columnas 'victima' y 'grupo_etnico'.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <h2 class="section-title"><i class="fas fa-chart-line"></i> Visualizaciones Principales</h2>
        <div class="charts-grid">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-map-marked-alt"></i> Distribución por Comuna
                    </div>
                    <div class="chart-actions">
                        <span class="chart-subtitle" id="comunaSubtitle">Top <?php echo min(15, count($comunas)); ?> comunas</span>
                    </div>
                </div>
                <div id="comunaChart" style="height: 450px;"></div>
            </div>
            
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-venus-mars"></i> Distribución por Género
                    </div>
                    <div class="chart-actions">
                        <span class="chart-subtitle">Análisis demográfico</span>
                    </div>
                </div>
                <div id="generoChart" style="height: 450px;"></div>
            </div>
            
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-exclamation-triangle"></i> Situaciones de Riesgo
                    </div>
                    <div class="chart-actions">
                        <span class="chart-subtitle">Frecuencia por tipo</span>
                    </div>
                </div>
                <div id="situacionChart" style="height: 450px;"></div>
            </div>
            
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-users"></i> Grupos Étnicos
                    </div>
                    <div class="chart-actions">
                        <span class="chart-subtitle">Diversidad cultural</span>
                    </div>
                </div>
                <div id="etnicoChart" style="height: 450px;"></div>
            </div>
        </div>
        
        <div class="heatmap-section">
            <h2 class="section-title"><i class="fas fa-fire"></i> Mapa de Calor por Comuna</h2>
            <div class="heatmap-container" id="heatmapContainer">
                <?php
                $max_comuna = max($comunas) ?: 1;
                $i = 0;
                foreach($comunas as $nombre => $cantidad):
                    $blueIndex = min($i, count($bluePalette) - 1);
                    $color = $bluePalette[$blueIndex];
                    $opacity = min(0.3 + ($cantidad/$max_comuna) * 0.7, 1);
                ?>
                <div class="heatmap-item" 
                     style="border-color: <?php echo $color; ?>; 
                            background: linear-gradient(135deg, 
                                <?php echo $color . str_replace(')', ', 0.1)', substr($color, 3)); ?> 0%, 
                                rgba(255, 255, 255, 0.95) 100%);">
                    <div class="heatmap-label"><?php echo htmlspecialchars($nombre); ?></div>
                    <div class="heatmap-value"><?php echo $cantidad; ?></div>
                    <div class="color-bar" style="
                        background: linear-gradient(90deg, 
                            <?php echo $color; ?> 0%, 
                            <?php echo $bluePalette[min($blueIndex + 3, count($bluePalette)-1)]; ?> 100%);
                        height: 10px;
                        border-radius: 5px;
                        margin-top: 12px;
                        width: <?php echo min(100, ($cantidad/$max_comuna)*100); ?>%;
                    "></div>
                    <div style="font-size: 0.95rem; color: #64748b; margin-top: 8px;">
                        <?php echo round(($cantidad/$total_casos)*100, 1); ?>% del total
                    </div>
                </div>
                <?php 
                $i++;
                endforeach; 
                ?>
            </div>
        </div>
        
        <h2 class="section-title"><i class="fas fa-table"></i> Análisis Cruzado: Comuna vs. Género</h2>
        <div class="table-container" id="tablaAnalisis">
            <table>
                <thead>
                    <tr>
                        <th>Comuna / Género</th>
                        <?php 
                        $generos_tabla = array_keys($generos);
                        foreach($generos_tabla as $genero): 
                        ?>
                            <th><?php echo htmlspecialchars($genero); ?></th>
                        <?php endforeach; ?>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $totales_genero = array_fill_keys($generos_tabla, 0);
                    $j = 0;
                    
                    foreach($comuna_genero as $comuna => $datos_genero): 
                        $total_comuna = array_sum($datos_genero);
                        $blueColor = $bluePalette[$j % count($bluePalette)];
                    ?>
                    <tr style="border-left: 4px solid <?php echo $blueColor; ?>;">
                        <td style="font-weight: 700; color: <?php echo $blueColor; ?>;">
                            <?php echo htmlspecialchars($comuna); ?>
                        </td>
                        <?php foreach($generos_tabla as $genero): 
                            $valor = isset($datos_genero[$genero]) ? $datos_genero[$genero] : 0;
                            $totales_genero[$genero] += $valor;
                            $intensidad = $valor > 0 ? min(1, $valor / 10) : 0;
                        ?>
                            <td style="background: linear-gradient(90deg, 
                                rgba(59, 130, 246, <?php echo $intensidad * 0.25; ?>) 0%, 
                                rgba(37, 99, 235, <?php echo $intensidad * 0.15; ?>) 100%);">
                                <?php if($valor > 0): ?>
                                    <strong style="color: <?php echo $intensidad > 0.5 ? 'white' : '#1e293b'; ?>">
                                        <?php echo $valor; ?>
                                    </strong>
                                <?php else: ?>
                                    <span style="color: #cbd5e0;">-</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                        <td style="background: linear-gradient(90deg, 
                            <?php echo $blueColor; ?>20 0%, 
                            <?php echo $blueColor; ?>10 100%); font-weight: 800;">
                            <?php echo $total_comuna; ?>
                        </td>
                    </tr>
                    <?php 
                    $j++;
                    endforeach; 
                    ?>
                    
                    <!-- Fila de totales -->
                    <tr style="background: linear-gradient(90deg, var(--gradient-primary)); color: white; font-weight: 800;">
                        <td>TOTAL</td>
                        <?php foreach($generos_tabla as $genero): ?>
                            <td><?php echo $totales_genero[$genero]; ?></td>
                        <?php endforeach; ?>
                        <td><?php echo array_sum($totales_genero); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="dashboard-footer">
            <div class="footer-stats">
                <div class="footer-stat">
                    <div class="footer-stat-value" id="footerTotal"><?php echo $total_casos; ?></div>
                    <div>Casos Totales</div>
                </div>
                <div class="footer-stat">
                    <div class="footer-stat-value" id="footerComunas"><?php echo count($comunas); ?></div>
                    <div>Comunas</div>
                </div>
                <div class="footer-stat">
                    <div class="footer-stat-value" id="footerGeneros"><?php echo count($generos); ?></div>
                    <div>Géneros</div>
                </div>
                <div class="footer-stat">
                    <div class="footer-stat-value"><?php echo count($autores); ?></div>
                    <div>Presuntos Autores</div>
                </div>
            </div>
            <p><i class="fas fa-database"></i> Base de datos: <?php echo $database; ?> | 
               <i class="fas fa-sync-alt"></i> Última actualización: <?php echo date('d/m/Y H:i:s'); ?></p>
            <p style="margin-top: 10px; font-size: 0.85rem; color: #94a3b8;">
                <i class="fas fa-shield-alt"></i> Dashboard interactivo desarrollado para análisis jurídico
            </p>
        </div>
    </div>

    <!-- ApexCharts JS -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.35.0/dist/apexcharts.min.js"></script>
    
    <!-- jQuery para Select2 -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <!-- FileSaver para exportación -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    
    <!-- html2canvas para capturas -->
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    
    <script>
        // Inicializar Select2
        $(document).ready(function() {
            $('.js-select2').select2({
                width: '100%',
                placeholder: "Seleccione una opción",
                allowClear: true
            });
        });
        
        // Paleta de colores azules
        const bluePalette = [
            '#1E3A8A', '#1E40AF', '#1D4ED8', '#2563EB', '#3B82F6',
            '#60A5FA', '#93C5FD', '#BFDBFE', '#DBEAFE', '#EFF6FF',
            '#0369A1', '#0EA5E9', '#38BDF8', '#7DD3FC', '#BAE6FD',
            '#0C4A6E', '#0369A1', '#0284C7', '#0EA5E9', '#38BDF8'
        ];
        
        // Paleta de colores para gráfico de autores (rojos/naranjas)
        const autoresPalette = [
            '#DC2626', '#EF4444', '#F87171', '#FCA5A5', '#FECACA',
            '#EA580C', '#F97316', '#FB923C', '#FDBA74', '#FED7AA',
            '#B91C1C', '#991B1B', '#7F1D1D', '#9A3412', '#7C2D12'
        ];
        
        // AGREGAR: Paleta de colores para timeline (púrpuras)
        const timelinePalette = [
            '#8B5CF6', '#A78BFA', '#C4B5FD', '#DDD6FE', '#EDE9FE',
            '#7C3AED', '#6D28D9', '#5B21B6', '#4C1D95', '#3730A3',
            '#1E40AF', '#1D4ED8', '#2563EB', '#3B82F6', '#60A5FA',
            '#0EA5E9', '#38BDF8', '#7DD3FC', '#BAE6FD', '#E0F2FE'
        ];
        
        // Datos desde PHP
        const comunasData = <?php echo json_encode($comunas); ?>;
        const generosData = <?php echo json_encode($generos); ?>;
        const situacionesData = <?php echo json_encode($situaciones_riesgo); ?>;
        const etnicosData = <?php echo json_encode($grupos_etnicos); ?>;
        const victimasData = <?php echo json_encode($victimas); ?>;
        const autoresData = <?php echo json_encode($autores); ?>;
        const redAutoresData = <?php echo json_encode($red_autores_data); ?>;
        const piramideData = <?php echo json_encode($piramide_data); ?>;
        const comunaGeneroData = <?php echo json_encode($comuna_genero); ?>;
        const hasAgeData = <?php echo $has_age_data ? 'true' : 'false'; ?>;
        const hasAutoresData = <?php echo $has_autores_data ? 'true' : 'false'; ?>;
        
        // AGREGAR: Datos para timeline
        const fechasData = <?php echo json_encode($fechas_data); ?>;
        const fechasComunaData = <?php echo json_encode($fechas_comuna_data); ?>;
        const fechasGeneroData = <?php echo json_encode($fechas_genero_data); ?>;
        const hasFechaData = <?php echo $has_fecha_data ? 'true' : 'false'; ?>;
        
        // Variables para gráficos especiales
        let pyramidChart = null;
        let linkedPiesChart = null;
        let autoresNetworkChart = null;
        
        // AGREGAR: Variables para gráfico de timeline
        let timelineChart = null;
        let currentTimelineView = 'total'; // 'total', 'comuna', 'genero'
        
        // --- FUNCIONES PARA GRÁFICOS ESPECIALES AJUSTADAS ---
        
        // 1. Population Pyramid - Versión ajustada
        function createPopulationPyramid() {
            if (!hasAgeData) return;
            
            const container = document.getElementById("populationPyramidChart");
            if (!container) return;
            
            // Mostrar loading
            container.innerHTML = `
                <div class="chart-loading">
                    <div class="chart-loading-spinner"></div>
                    <div>Cargando pirámide poblacional...</div>
                </div>
            `;
            
            // Usar setTimeout para asegurar que el DOM esté listo
            setTimeout(() => {
                am5.ready(() => {
                    try {
                        // Limpiar gráfico anterior si existe
                        if (pyramidChart) {
                            pyramidChart.dispose();
                        }
                        
                        // Procesar datos para la pirámide
                        const processedData = processPyramidData(piramideData);
                        if (processedData.length === 0) {
                            container.innerHTML = '<div class="no-data-message">No hay datos suficientes para la pirámide</div>';
                            return;
                        }
                        
                        // Obtener dimensiones del contenedor
                        const containerRect = container.getBoundingClientRect();
                        const availableHeight = containerRect.height - 50;
                        const availableWidth = containerRect.width;
                        
                        // Crear root
                        const root = am5.Root.new(container);
                        root.setThemes([am5themes_Animated.new(root)]);
                        
                        // Ajustar configuración según el tamaño disponible
                        const chart = root.container.children.push(
                            am5xy.XYChart.new(root, {
                                panX: false,
                                panY: false,
                                wheelX: "panX",
                                wheelY: "zoomX",
                                layout: root.verticalLayout,
                                width: am5.percent(100),
                                height: am5.percent(100),
                                paddingLeft: 100,
                                paddingRight: 100,
                                paddingTop: 20,
                                paddingBottom: 40
                            })
                        );
                        
                        // Crear eje Y (grupos de edad)
                        const yAxis = chart.yAxes.push(
                            am5xy.CategoryAxis.new(root, {
                                categoryField: "ageGroup",
                                renderer: am5xy.AxisRendererY.new(root, {
                                    inversed: true,
                                    cellStartLocation: 0.1,
                                    cellEndLocation: 0.9,
                                    minGridDistance: 15
                                })
                            })
                        );
                        
                        yAxis.get("renderer").labels.template.setAll({
                            fontSize: "11px",
                            fontWeight: "400",
                            fill: am5.color("#64748b"),
                            textAlign: "center",
                            maxWidth: 90,
                            oversizedBehavior: "wrap"
                        });
                        
                        // Crear eje X izquierdo (Femenino)
                        const xAxisLeft = chart.xAxes.push(
                            am5xy.ValueAxis.new(root, {
                                renderer: am5xy.AxisRendererX.new(root, {
                                    opposite: false
                                }),
                                min: 0,
                                strictMinMax: true,
                                extraTooltipPrecision: 0,
                                renderer: am5xy.AxisRendererX.new(root, {
                                    minGridDistance: 30
                                })
                            })
                        );
                        
                        xAxisLeft.get("renderer").labels.template.setAll({
                            fontSize: "10px",
                            fill: am5.color("#EF4444")
                        });
                        
                        // Crear eje X derecho (Masculino)
                        const xAxisRight = chart.xAxes.push(
                            am5xy.ValueAxis.new(root, {
                                renderer: am5xy.AxisRendererX.new(root, {
                                    opposite: true
                                }),
                                min: 0,
                                strictMinMax: true,
                                extraTooltipPrecision: 0,
                                renderer: am5xy.AxisRendererX.new(root, {
                                    minGridDistance: 30
                                })
                            })
                        );
                        
                        xAxisRight.get("renderer").labels.template.setAll({
                            fontSize: "10px",
                            fill: am5.color("#3B82F6")
                        });
                        
                        // Serie para mujeres (lado izquierdo)
                        const femaleSeries = chart.series.push(
                            am5xy.ColumnSeries.new(root, {
                                name: "Femenino",
                                xAxis: xAxisLeft,
                                yAxis: yAxis,
                                valueXField: "female",
                                categoryYField: "ageGroup",
                                clustered: false,
                                fill: am5.color("#EF4444"),
                                stroke: am5.color("#EF4444")
                            })
                        );
                        
                        femaleSeries.columns.template.setAll({
                            width: am5.percent(80),
                            strokeOpacity: 0,
                            tooltipText: "Femenino - {categoryY}: {valueX} casos",
                            cornerRadiusBR: 3,
                            cornerRadiusTR: 3
                        });
                        
                        // Serie para hombres (lado derecho)
                        const maleSeries = chart.series.push(
                            am5xy.ColumnSeries.new(root, {
                                name: "Masculino",
                                xAxis: xAxisRight,
                                yAxis: yAxis,
                                valueXField: "male",
                                categoryYField: "ageGroup",
                                clustered: false,
                                fill: am5.color("#3B82F6"),
                                stroke: am5.color("#3B82F6")
                            })
                        );
                        
                        maleSeries.columns.template.setAll({
                            width: am5.percent(80),
                            strokeOpacity: 0,
                            tooltipText: "Masculino - {categoryY}: {valueX} casos",
                            cornerRadiusBL: 3,
                            cornerRadiusTL: 3
                        });
                        
                        // Asignar datos
                        yAxis.data.setAll(processedData);
                        femaleSeries.data.setAll(processedData);
                        maleSeries.data.setAll(processedData);
                        
                        // Agregar leyenda simplificada
                        const legend = chart.children.push(
                            am5.Legend.new(root, {
                                centerX: am5.p50,
                                x: am5.p50,
                                y: am5.p100,
                                centerY: am5.p100,
                                layout: root.horizontalLayout,
                                paddingTop: 10,
                                paddingBottom: 10
                            })
                        );
                        legend.data.setAll([femaleSeries, maleSeries]);
                        
                        // Agregar títulos de ejes más pequeños
                        const femaleLabel = chart.plotContainer.children.push(
                            am5.Label.new(root, {
                                text: "FEMENINO",
                                x: am5.p25,
                                y: am5.p100,
                                centerX: am5.p50,
                                centerY: am5.p50,
                                fill: am5.color("#EF4444"),
                                fontSize: "12px",
                                fontWeight: "bold"
                            })
                        );
                        
                        const maleLabel = chart.plotContainer.children.push(
                            am5.Label.new(root, {
                                text: "MASCULINO",
                                x: am5.p75,
                                y: am5.p100,
                                centerX: am5.p50,
                                centerY: am5.p50,
                                fill: am5.color("#3B82F6"),
                                fontSize: "12px",
                                fontWeight: "bold"
                            })
                        );
                        
                        // Ajustar tooltip
                        chart.set("cursor", am5xy.XYCursor.new(root, {}));
                        
                        // Forzar redimensionamiento
                        chart.root.resize();
                        
                        pyramidChart = root;
                        
                    } catch (error) {
                        console.error("Error creando pirámide:", error);
                        container.innerHTML = `
                            <div class="no-data-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                <h3>Error al cargar la pirámide</h3>
                                <p>Por favor, intente actualizar la página.</p>
                            </div>
                        `;
                    }
                });
            }, 100);
        }
        
        function processPyramidData(rawData) {
            const ageGroups = [
                '0-12', '13-17', '18-25', '26-35', 
                '36-50', '51-65', '66+', 'Sin información'
            ];
            
            const processed = {};
            
            // Inicializar estructura
            ageGroups.forEach(group => {
                processed[group] = {
                    ageGroup: group,
                    female: 0,
                    male: 0,
                    unknown: 0
                };
            });
            
            // Procesar datos crudos
            rawData.forEach(item => {
                const group = item.grupo_edad || 'Sin información';
                const gender = item.genero || 'Sin información';
                const count = parseInt(item.total) || 0;
                
                if (!processed[group]) {
                    processed[group] = {
                        ageGroup: group,
                        female: 0,
                        male: 0,
                        unknown: 0
                    };
                }
                
                const genderLower = gender.toLowerCase();
                if (genderLower.includes('femenino') || genderLower.includes('mujer') || gender === 'F') {
                    processed[group].female += count;
                } else if (genderLower.includes('masculino') || genderLower.includes('hombre') || gender === 'M') {
                    processed[group].male += count;
                } else {
                    processed[group].unknown += count;
                }
            });
            
            // Filtrar grupos que tienen datos
            return Object.values(processed).filter(item => 
                item.female > 0 || item.male > 0
            );
        }
        
        function refreshPyramidChart() {
            createPopulationPyramid();
        }
        
        // 2. Two Linked Pie Charts - Versión ajustada
        function createLinkedPieCharts() {
            const container = document.getElementById("linkedPieCharts");
            const legendContainer = document.getElementById("linkedLegend");
            
            if (!container) return;
            
            // Verificar datos
            if (Object.keys(victimasData).length === 0 || Object.keys(etnicosData).length === 0) {
                container.innerHTML = '<div class="no-data-message">No hay datos para mostrar gráficos vinculados</div>';
                return;
            }
            
            // Mostrar loading
            container.innerHTML = `
                <div class="chart-loading">
                    <div class="chart-loading-spinner"></div>
                    <div>Cargando gráficos vinculados...</div>
                </div>
            `;
            
            legendContainer.innerHTML = '';
            
            // Usar setTimeout para asegurar que el DOM esté listo
            setTimeout(() => {
                am5.ready(() => {
                    try {
                        // Limpiar gráfico anterior si existe
                        if (linkedPiesChart) {
                            linkedPiesChart.dispose();
                        }
                        
                        // Preparar datos
                        const victimaLabels = Object.keys(victimasData);
                        const victimaValues = Object.values(victimasData);
                        const etnicoLabels = Object.keys(etnicosData);
                        const etnicoValues = Object.values(etnicosData);
                        
                        // Obtener dimensiones del contenedor
                        const containerRect = container.getBoundingClientRect();
                        
                        // Crear root
                        const root = am5.Root.new(container);
                        root.setThemes([am5themes_Animated.new(root)]);
                        
                        // Crear contenedor principal con layout horizontal
                        const mainContainer = am5.Container.new(root, {
                            width: am5.percent(100),
                            height: am5.percent(100),
                            layout: root.horizontalLayout,
                            paddingLeft: 5,
                            paddingRight: 5,
                            paddingTop: 10,
                            paddingBottom: 10
                        });
                        
                        root.container.children.push(mainContainer);
                        
                        // Colores para víctima (tonos azules)
                        const victimaColors = [
                            am5.color("#1E3A8A"),
                            am5.color("#2563EB"),
                            am5.color("#3B82F6"),
                            am5.color("#60A5FA"),
                            am5.color("#93C5FD"),
                            am5.color("#BFDBFE")
                        ];
                        
                        // Colores para grupo étnico (tonos verdes)
                        const etnicoColors = [
                            am5.color("#059669"),
                            am5.color("#10B981"),
                            am5.color("#34D399"),
                            am5.color("#6EE7B7"),
                            am5.color("#A7F3D0"),
                            am5.color("#D1FAE5")
                        ];
                        
                        // Gráfico de Víctima (izquierda)
                        const victimaChart = mainContainer.children.push(
                            am5percent.PieChart.new(root, {
                                width: am5.percent(48),
                                height: am5.percent(95),
                                innerRadius: am5.percent(45),
                                paddingLeft: 5,
                                paddingRight: 5
                            })
                        );
                        
                        const victimaSeries = victimaChart.series.push(
                            am5percent.PieSeries.new(root, {
                                name: "Víctima",
                                categoryField: "label",
                                valueField: "value",
                                alignLabels: false,
                                tooltip: am5.Tooltip.new(root, {
                                    labelText: "{category}: {value} casos"
                                })
                            })
                        );
                        
                        const victimaChartData = victimaLabels.map((label, i) => ({
                            label: label.length > 20 ? label.substring(0, 20) + '...' : label,
                            value: victimaValues[i],
                            color: victimaColors[i % victimaColors.length]
                        }));
                        
                        victimaSeries.data.setAll(victimaChartData);
                        victimaSeries.slices.template.setAll({
                            stroke: am5.color(0xffffff),
                            strokeWidth: 1,
                            cornerRadius: 3
                        });
                        
                        victimaSeries.slices.template.adapters.add("fill", (fill, target) => {
                            return victimaChartData[target.dataItem.index].color;
                        });
                        
                        // Configurar etiquetas para víctima
                        victimaSeries.labels.template.setAll({
                            text: "{category}",
                            fontSize: "10px",
                            textType: "circular",
                            radius: 5,
                            maxWidth: 70,
                            oversizedBehavior: "wrap"
                        });
                        
                        // Título para gráfico de víctima
                        victimaChart.children.push(
                            am5.Label.new(root, {
                                text: "VÍCTIMA",
                                fontSize: "12px",
                                fontWeight: "bold",
                                y: -10,
                                centerX: am5.p50,
                                fill: am5.color("#1E3A8A")
                            })
                        );
                        
                        // Gráfico de Grupo Étnico (derecha)
                        const etnicoChart = mainContainer.children.push(
                            am5percent.PieChart.new(root, {
                                width: am5.percent(48),
                                height: am5.percent(95),
                                innerRadius: am5.percent(45),
                                paddingLeft: 5,
                                paddingRight: 5
                            })
                        );
                        
                        const etnicoSeries = etnicoChart.series.push(
                            am5percent.PieSeries.new(root, {
                                name: "Grupo Étnico",
                                categoryField: "label",
                                valueField: "value",
                                alignLabels: false,
                                tooltip: am5.Tooltip.new(root, {
                                    labelText: "{category}: {value} casos"
                                })
                            })
                        );
                        
                        const etnicoChartData = etnicoLabels.map((label, i) => ({
                            label: label.length > 20 ? label.substring(0, 20) + '...' : label,
                            value: etnicoValues[i],
                            color: etnicoColors[i % etnicoColors.length]
                        }));
                        
                        etnicoSeries.data.setAll(etnicoChartData);
                        etnicoSeries.slices.template.setAll({
                            stroke: am5.color(0xffffff),
                            strokeWidth: 1,
                            cornerRadius: 3
                        });
                        
                        etnicoSeries.slices.template.adapters.add("fill", (fill, target) => {
                            return etnicoChartData[target.dataItem.index].color;
                        });
                        
                        // Configurar etiquetas para grupo étnico
                        etnicoSeries.labels.template.setAll({
                            text: "{category}",
                            fontSize: "10px",
                            textType: "circular",
                            radius: 5,
                            maxWidth: 70,
                            oversizedBehavior: "wrap"
                        });
                        
                        // Título para gráfico de grupo étnico
                        etnicoChart.children.push(
                            am5.Label.new(root, {
                                text: "GRUPO ÉTNICO",
                                fontSize: "12px",
                                fontWeight: "bold",
                                y: -10,
                                centerX: am5.p50,
                                fill: am5.color("#059669")
                            })
                        );
                        
                        // Crear leyenda combinada
                        createCombinedLegend(legendContainer, victimaChartData, etnicoChartData);
                        
                        // Forzar redimensionamiento
                        root.resize();
                        
                        linkedPiesChart = root;
                        
                    } catch (error) {
                        console.error("Error creando gráficos vinculados:", error);
                        container.innerHTML = `
                            <div class="no-data-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                <h3>Error al cargar gráficos</h3>
                                <p>Por favor, intente actualizar la página.</p>
                            </div>
                        `;
                    }
                });
            }, 100);
        }
        
        function createCombinedLegend(container, victimaData, etnicoData) {
            let legendHTML = '<div class="legend-grid">';
            
            // Leyenda para Víctima
            legendHTML += '<div><strong style="color: #1E3A8A; font-size: 13px;">Víctima:</strong><br>';
            victimaData.forEach((item, index) => {
                const color = item.color;
                const hexColor = am5.color(color).toCSSHex();
                legendHTML += `
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: ${hexColor};"></div>
                        <div class="legend-text">${item.label}: ${item.value}</div>
                    </div>
                `;
            });
            legendHTML += '</div>';
            
            // Leyenda para Grupo Étnico
            legendHTML += '<div><strong style="color: #059669; font-size: 13px;">Grupo Étnico:</strong><br>';
            etnicoData.forEach((item, index) => {
                const color = item.color;
                const hexColor = am5.color(color).toCSSHex();
                legendHTML += `
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: ${hexColor};"></div>
                        <div class="legend-text">${item.label}: ${item.value}</div>
                    </div>
                `;
            });
            legendHTML += '</div>';
            
            legendHTML += '</div>';
            container.innerHTML = legendHTML;
        }
        
        function refreshLinkedPies() {
            createLinkedPieCharts();
        }
        
        // 3. Gráfico de Red para Presuntos Autores
        function createAutoresNetwork() {
            if (!hasAutoresData) return;
            
            const container = document.getElementById("autoresNetworkChart");
            const legendContainer = document.getElementById("autoresLegend");
            
            if (!container) return;
            
            // Mostrar loading
            container.innerHTML = `
                <div class="chart-loading">
                    <div class="chart-loading-spinner"></div>
                    <div>Cargando red de presuntos autores...</div>
                </div>
            `;
            
            legendContainer.innerHTML = '';
            
            // Usar setTimeout para asegurar que el DOM esté listo
            setTimeout(() => {
                am5.ready(() => {
                    try {
                        // Limpiar gráfico anterior si existe
                        if (autoresNetworkChart) {
                            autoresNetworkChart.dispose();
                        }
                        
                        // Procesar datos para la red
                        const processedData = processAutoresData(redAutoresData);
                        if (processedData.length === 0) {
                            container.innerHTML = '<div class="no-data-message">No hay datos suficientes para la red de autores</div>';
                            return;
                        }
                        
                        // Crear root
                        const root = am5.Root.new(container);
                        root.setThemes([am5themes_Animated.new(root)]);
                        
                        // Crear gráfico circular
                        const chart = root.container.children.push(
                            am5percent.PieChart.new(root, {
                                width: am5.percent(100),
                                height: am5.percent(100),
                                innerRadius: am5.percent(30),
                                paddingLeft: 10,
                                paddingRight: 10,
                                paddingTop: 10,
                                paddingBottom: 10
                            })
                        );
                        
                        const series = chart.series.push(
                            am5percent.PieSeries.new(root, {
                                name: "Presuntos Autores",
                                categoryField: "autor",
                                valueField: "total",
                                alignLabels: false,
                                tooltip: am5.Tooltip.new(root, {
                                    labelText: "{category}: {value} casos"
                                })
                            })
                        );
                        
                        // Crear datos del gráfico
                        const chartData = processedData.map((item, i) => ({
                            autor: item.autor.length > 25 ? item.autor.substring(0, 25) + '...' : item.autor,
                            total: item.total,
                            color: autoresPalette[i % autoresPalette.length]
                        }));
                        
                        series.data.setAll(chartData);
                        series.slices.template.setAll({
                            stroke: am5.color(0xffffff),
                            strokeWidth: 2,
                            cornerRadius: 5,
                            tooltipText: "{category}: {value} casos"
                        });
                        
                        series.slices.template.adapters.add("fill", (fill, target) => {
                            return am5.color(chartData[target.dataItem.index].color);
                        });
                        
                        // Configurar etiquetas
                        series.labels.template.setAll({
                            text: "{category}",
                            fontSize: "10px",
                            textType: "circular",
                            radius: 10,
                            maxWidth: 80,
                            oversizedBehavior: "wrap",
                            fill: am5.color("#334155")
                        });
                        
                        // Agregar título
                        chart.children.push(
                            am5.Label.new(root, {
                                text: "PRESUNTOS AUTORES",
                                fontSize: "14px",
                                fontWeight: "bold",
                                y: -15,
                                centerX: am5.p50,
                                fill: am5.color("#DC2626")
                            })
                        );
                        
                        // Crear leyenda para autores
                        createAutoresLegend(legendContainer, chartData);
                        
                        // Configurar interactividad
                        series.slices.template.events.on("click", function(ev) {
                            const slice = ev.target;
                            const dataItem = slice.dataItem;
                            
                            // Resaltar slice seleccionado
                            series.slices.each(function(slice) {
                                slice.set("active", false);
                            });
                            slice.set("active", true);
                            
                            // Mostrar información detallada
                            const tooltipText = `${dataItem.get("category")}: ${dataItem.get("value")} casos`;
                            showAutoresTooltip(tooltipText);
                        });
                        
                        // Forzar redimensionamiento
                        root.resize();
                        
                        autoresNetworkChart = root;
                        
                    } catch (error) {
                        console.error("Error creando red de autores:", error);
                        container.innerHTML = `
                            <div class="no-data-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                <h3>Error al cargar red de autores</h3>
                                <p>Por favor, intente actualizar la página.</p>
                            </div>
                        `;
                    }
                });
            }, 100);
        }
        
        function processAutoresData(rawData) {
            // Ordenar datos por frecuencia descendente
            return rawData
                .map(item => ({
                    autor: item.presuntos_autores || 'Sin información',
                    total: parseInt(item.total) || 0
                }))
                .filter(item => item.autor !== 'Sin información' && item.total > 0)
                .sort((a, b) => b.total - a.total);
        }
        
        function createAutoresLegend(container, autoresData) {
            let legendHTML = '<div class="autores-legend-grid">';
            
            autoresData.forEach((item, index) => {
                const color = item.color;
                const hexColor = am5.color(color).toCSSHex();
                legendHTML += `
                    <div class="autores-legend-item">
                        <div class="autores-legend-color" style="background-color: ${hexColor};"></div>
                        <div class="autores-legend-text">${item.autor}: ${item.total}</div>
                    </div>
                `;
            });
            
            legendHTML += '</div>';
            container.innerHTML = legendHTML;
        }
        
        function showAutoresTooltip(text) {
            // Crear tooltip flotante
            const tooltip = document.createElement('div');
            tooltip.className = 'autores-tooltip';
            tooltip.style.cssText = `
                position: fixed;
                background: #DC2626;
                color: white;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 500;
                z-index: 1000;
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                pointer-events: none;
                transition: opacity 0.3s;
            `;
            tooltip.textContent = text;
            
            document.body.appendChild(tooltip);
            
            // Posicionar tooltip
            const mouseX = event.clientX;
            const mouseY = event.clientY;
            tooltip.style.left = (mouseX + 15) + 'px';
            tooltip.style.top = (mouseY - 40) + 'px';
            
            // Remover tooltip después de 2 segundos
            setTimeout(() => {
                tooltip.style.opacity = '0';
                setTimeout(() => {
                    if (tooltip.parentNode) {
                        tooltip.parentNode.removeChild(tooltip);
                    }
                }, 300);
            }, 2000);
        }
        
        function refreshAutoresNetwork() {
            createAutoresNetwork();
        }
        
        // --- AGREGAR: Funciones para el gráfico de timeline ---
        
        // 4. Timeline Chart - Highlighting Line Chart Series on Legend Hover
        function createTimelineChart() {
            if (!hasFechaData) return;
            
            const container = document.getElementById("timelineChart");
            const legendContainer = document.getElementById("timelineLegend");
            
            if (!container) return;
            
            // Mostrar loading
            container.innerHTML = `
                <div class="chart-loading">
                    <div class="chart-loading-spinner"></div>
                    <div>Cargando serie temporal...</div>
                </div>
            `;
            
            legendContainer.innerHTML = '';
            
            // Usar setTimeout para asegurar que el DOM esté listo
            setTimeout(() => {
                am5.ready(() => {
                    try {
                        // Limpiar gráfico anterior si existe
                        if (timelineChart) {
                            timelineChart.dispose();
                        }
                        
                        // Procesar datos según la vista actual
                        const processedData = processTimelineData(currentTimelineView);
                        if (processedData.series.length === 0) {
                            container.innerHTML = '<div class="no-data-message">No hay datos suficientes para la serie temporal</div>';
                            return;
                        }
                        
                        // Crear root
                        const root = am5.Root.new(container);
                        root.setThemes([am5themes_Animated.new(root)]);
                        
                        // Crear gráfico
                        const chart = root.container.children.push(
                            am5xy.XYChart.new(root, {
                                panX: true,
                                panY: false,
                                wheelX: "panX",
                                wheelY: "zoomX",
                                pinchZoomX: true,
                                paddingLeft: 10,
                                paddingRight: 10,
                                paddingTop: 20,
                                paddingBottom: 30,
                                width: am5.percent(100),
                                height: am5.percent(100)
                            })
                        );
                        
                        // Crear eje X (fechas)
                        const xAxis = chart.xAxes.push(
                            am5xy.DateAxis.new(root, {
                                baseInterval: { timeUnit: "day", count: 1 },
                                renderer: am5xy.AxisRendererX.new(root, {
                                    minGridDistance: 50
                                }),
                                tooltip: am5.Tooltip.new(root, {})
                            })
                        );
                        
                        xAxis.get("renderer").labels.template.setAll({
                            fontSize: "10px",
                            fill: am5.color("#64748b"),
                            rotation: -45,
                            centerY: am5.p100,
                            centerX: am5.p50
                        });
                        
                        // Crear eje Y (total de casos)
                        const yAxis = chart.yAxes.push(
                            am5xy.ValueAxis.new(root, {
                                renderer: am5xy.AxisRendererY.new(root, {
                                    minGridDistance: 30
                                })
                            })
                        );
                        
                        yAxis.get("renderer").labels.template.setAll({
                            fontSize: "10px",
                            fill: am5.color("#64748b")
                        });
                        
                        // Configurar cursor
                        chart.set("cursor", am5xy.XYCursor.new(root, {
                            behavior: "zoomX",
                            xAxis: xAxis
                        }));
                        
                        // Crear series
                        const seriesMap = {};
                        processedData.series.forEach((seriesData, index) => {
                            const color = am5.color(timelinePalette[index % timelinePalette.length]);
                            
                            const series = chart.series.push(
                                am5xy.LineSeries.new(root, {
                                    name: seriesData.name,
                                    xAxis: xAxis,
                                    yAxis: yAxis,
                                    valueYField: "value",
                                    valueXField: "date",
                                    stroke: color,
                                    fill: color,
                                    tooltip: am5.Tooltip.new(root, {
                                        labelText: "{name}: {valueY} casos"
                                    }),
                                    maskBullets: false
                                })
                        );
                        
                        series.strokes.template.setAll({
                            strokeWidth: 2,
                            stroke: color
                        });
                        
                        series.fills.template.setAll({
                            fillOpacity: 0.2,
                            visible: true
                        });
                        
                        // Configurar círculos en los puntos
                        series.bullets.push(function() {
                            const circle = am5.Circle.new(root, {
                                radius: 4,
                                fill: series.get("fill"),
                                stroke: root.interfaceColors.get("background"),
                                strokeWidth: 2
                            });
                            
                            return am5.Bullet.new(root, {
                                sprite: circle
                            });
                        });
                        
                        series.data.setAll(seriesData.data);
                        seriesMap[seriesData.name] = series;
                    });
                    
                    // Configurar leyenda
                    const legend = chart.children.push(
                        am5.Legend.new(root, {
                            centerX: am5.p50,
                            x: am5.p50,
                            y: am5.p100,
                            centerY: am5.p100,
                            layout: root.horizontalLayout,
                            paddingTop: 10,
                            paddingBottom: 10
                        })
                    );
                    
                    legend.data.setAll(chart.series.values);
                    
                    // Configurar evento hover en la leyenda
                    legend.itemContainers.template.events.on("pointerover", (e) => {
                        const itemContainer = e.target;
                        const series = itemContainer.dataItem.dataContext;
                        
                        // Resaltar la serie correspondiente
                        chart.series.each((chartSeries) => {
                            if (chartSeries === series) {
                                chartSeries.strokes.template.setAll({
                                    strokeWidth: 4
                                });
                            } else {
                                chartSeries.strokes.template.setAll({
                                    strokeOpacity: 0.3,
                                    strokeWidth: 1
                                });
                                chartSeries.fills.template.setAll({
                                    fillOpacity: 0.05
                                });
                            }
                        });
                    });
                    
                    legend.itemContainers.template.events.on("pointerout", (e) => {
                        // Restaurar todas las series
                        chart.series.each((chartSeries) => {
                            chartSeries.strokes.template.setAll({
                                strokeOpacity: 1,
                                strokeWidth: 2
                            });
                            chartSeries.fills.template.setAll({
                                fillOpacity: 0.2
                            });
                        });
                    });
                    
                    // Crear leyenda personalizada en el contenedor HTML
                    createTimelineLegend(legendContainer, processedData.series);
                    
                    // Configurar scrollbar
                    const scrollbar = chart.set("scrollbarX", am5xy.XYChartScrollbar.new(root, {
                        orientation: "horizontal",
                        height: 40
                    }));
                    
                    const sbxAxis = scrollbar.chart.xAxes.push(
                        am5xy.DateAxis.new(root, {
                            baseInterval: { timeUnit: "day", count: 1 },
                            renderer: am5xy.AxisRendererX.new(root, {
                                opposite: false,
                                strokeOpacity: 0
                            })
                        })
                    );
                    
                    const sbyAxis = scrollbar.chart.yAxes.push(
                        am5xy.ValueAxis.new(root, {
                            renderer: am5xy.AxisRendererY.new(root, {})
                        })
                    );
                    
                    const sbSeries = scrollbar.chart.series.push(
                        am5xy.LineSeries.new(root, {
                            xAxis: sbxAxis,
                            yAxis: sbyAxis,
                            valueYField: "value",
                            valueXField: "date"
                        })
                    );
                    
                    sbSeries.data.setAll(processedData.series[0].data);
                    
                    // Agregar título
                    const title = chart.plotContainer.children.push(
                        am5.Label.new(root, {
                            text: getTimelineTitle(currentTimelineView),
                            fontSize: "14px",
                            fontWeight: "bold",
                            y: -10,
                            centerX: am5.p50,
                            fill: am5.color("#8B5CF6")
                        })
                    );
                    
                    // Forzar redimensionamiento
                    root.resize();
                    
                    timelineChart = root;
                    
                } catch (error) {
                    console.error("Error creando gráfico de timeline:", error);
                    container.innerHTML = `
                        <div class="no-data-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h3>Error al cargar serie temporal</h3>
                            <p>Por favor, intente actualizar la página.</p>
                        </div>
                    `;
                }
            });
        }, 100);
    }
    
    function processTimelineData(viewType) {
        const series = [];
        
        switch(viewType) {
            case 'total':
                // Serie única con total de casos por fecha
                const totalData = [];
                Object.keys(fechasData).forEach(date => {
                    if (date && date !== '0000-00-00') {
                        totalData.push({
                            date: new Date(date).getTime(),
                            value: fechasData[date]
                        });
                    }
                });
                
                if (totalData.length > 0) {
                    series.push({
                        name: "Total de Casos",
                        data: totalData.sort((a, b) => a.date - b.date)
                    });
                }
                break;
                
            case 'comuna':
                // Series por comuna (top 5)
                const comunas = Object.keys(fechasComunaData);
                const topComunas = comunas
                    .sort((a, b) => {
                        const totalA = Object.values(fechasComunaData[a]).reduce((sum, val) => sum + val, 0);
                        const totalB = Object.values(fechasComunaData[b]).reduce((sum, val) => sum + val, 0);
                        return totalB - totalA;
                    })
                    .slice(0, 5);
                
                topComunas.forEach((comuna, index) => {
                    const comunaData = [];
                    Object.keys(fechasComunaData[comuna]).forEach(date => {
                        if (date && date !== '0000-00-00') {
                            comunaData.push({
                                date: new Date(date).getTime(),
                                value: fechasComunaData[comuna][date]
                            });
                        }
                    });
                    
                    if (comunaData.length > 0) {
                        series.push({
                            name: comuna.length > 20 ? comuna.substring(0, 20) + '...' : comuna,
                            data: comunaData.sort((a, b) => a.date - b.date)
                        });
                    }
                });
                break;
                
            case 'genero':
                // Series por género
                const generos = Object.keys(fechasGeneroData);
                
                generos.forEach((genero, index) => {
                    const generoData = [];
                    Object.keys(fechasGeneroData[genero]).forEach(date => {
                        if (date && date !== '0000-00-00') {
                            generoData.push({
                                date: new Date(date).getTime(),
                                value: fechasGeneroData[genero][date]
                            });
                        }
                    });
                    
                    if (generoData.length > 0) {
                        series.push({
                            name: genero,
                            data: generoData.sort((a, b) => a.date - b.date)
                        });
                    }
                });
                break;
        }
        
        return { series };
    }
    
    function getTimelineTitle(viewType) {
        switch(viewType) {
            case 'total': return "EVOLUCIÓN TEMPORAL - TOTAL DE CASOS";
            case 'comuna': return "EVOLUCIÓN TEMPORAL - POR COMUNA (TOP 5)";
            case 'genero': return "EVOLUCIÓN TEMPORAL - POR GÉNERO";
            default: return "SERIE TEMPORAL";
        }
    }
    
    function createTimelineLegend(container, seriesData) {
        let legendHTML = '<div class="timeline-legend-grid">';
        
        seriesData.forEach((series, index) => {
            const color = timelinePalette[index % timelinePalette.length];
            legendHTML += `
                <div class="timeline-legend-item" data-series="${series.name}">
                    <div class="timeline-legend-color" style="background-color: ${color};"></div>
                    <div class="timeline-legend-text">${series.name}</div>
                </div>
            `;
        });
        
        legendHTML += '</div>';
        container.innerHTML = legendHTML;
        
        // Agregar interactividad a la leyenda HTML
        const legendItems = container.querySelectorAll('.timeline-legend-item');
        legendItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                const seriesName = this.getAttribute('data-series');
                highlightTimelineSeries(seriesName);
            });
            
            item.addEventListener('mouseleave', function() {
                resetTimelineSeries();
            });
            
            item.addEventListener('click', function() {
                const seriesName = this.getAttribute('data-series');
                toggleTimelineSeries(seriesName);
            });
        });
    }
    
    function highlightTimelineSeries(seriesName) {
        if (!timelineChart) return;
        
        const chart = timelineChart.container.children.getIndex(0);
        if (!chart) return;
        
        chart.series.each((series) => {
            if (series.get("name") === seriesName) {
                series.strokes.template.setAll({
                    strokeWidth: 4
                });
            } else {
                series.strokes.template.setAll({
                    strokeOpacity: 0.3,
                    strokeWidth: 1
                });
                series.fills.template.setAll({
                    fillOpacity: 0.05
                });
            }
        });
    }
    
    function resetTimelineSeries() {
        if (!timelineChart) return;
        
        const chart = timelineChart.container.children.getIndex(0);
        if (!chart) return;
        
        chart.series.each((series) => {
            series.strokes.template.setAll({
                strokeOpacity: 1,
                strokeWidth: 2
            });
            series.fills.template.setAll({
                fillOpacity: 0.2
            });
        });
    }
    
    function toggleTimelineSeries(seriesName) {
        if (!timelineChart) return;
        
        const chart = timelineChart.container.children.getIndex(0);
        if (!chart) return;
        
        chart.series.each((series) => {
            if (series.get("name") === seriesName) {
                if (series.isHidden()) {
                    series.show();
                    document.querySelector(`.timeline-legend-item[data-series="${seriesName}"]`)?.classList.remove('hidden');
                } else {
                    series.hide();
                    document.querySelector(`.timeline-legend-item[data-series="${seriesName}"]`)?.classList.add('hidden');
                }
            }
        });
    }
    
    function toggleTimelineView() {
        const views = ['total', 'comuna', 'genero'];
        const currentIndex = views.indexOf(currentTimelineView);
        const nextIndex = (currentIndex + 1) % views.length;
        currentTimelineView = views[nextIndex];
        
        createTimelineChart();
        
        // Mostrar mensaje de vista cambiada
        const message = {
            'total': 'Vista: Total de casos por fecha',
            'comuna': 'Vista: Casos por comuna (top 5)',
            'genero': 'Vista: Casos por género'
        }[currentTimelineView];
        
        showNotification(message);
    }
    
    function refreshTimelineChart() {
        createTimelineChart();
    }
    
    function showNotification(message) {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #8B5CF6;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
            z-index: 9999;
            font-size: 14px;
            font-weight: 500;
            animation: slideInRight 0.3s ease-out;
        `;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease-out forwards';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
    
    // --- FUNCIONES EXISTENTES ---
    
    const chartOptions = {
        chart: {
            type: 'bar',
            height: '100%',
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800,
                animateGradually: {
                    enabled: true,
                    delay: 150
                },
                dynamicAnimation: {
                    enabled: true,
                    speed: 350
                }
            },
            toolbar: {
                show: true,
                tools: {
                    download: true,
                    selection: true,
                    zoom: true,
                    zoomin: true,
                    zoomout: true,
                    pan: true,
                    reset: true
                }
            },
            background: 'transparent'
        },
        colors: bluePalette,
        plotOptions: {
            bar: {
                borderRadius: 8,
                columnWidth: '70%',
                dataLabels: {
                    position: 'top'
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function(val) {
                return val;
            },
            offsetY: -20,
            style: {
                fontSize: '12px',
                colors: ["#1e293b"]
            }
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        grid: {
            borderColor: '#e2e8f0',
            strokeDashArray: 4
        },
        xaxis: {
            labels: {
                style: {
                    colors: '#64748b',
                    fontSize: '13px',
                    fontWeight: 600
                }
            }
        },
        yaxis: {
            labels: {
                style: {
                    colors: '#64748b',
                    fontSize: '13px',
                    fontWeight: 600
                }
            }
        },
        tooltip: {
            theme: 'dark',
            y: {
                formatter: function(val) {
                    return val + " casos";
                }
            }
        }
    };
    
    let comunaChart, generoChart, situacionChart, etnicoChart;
    
    function initializeCharts() {
        // Gráfico de comunas
        const comunaOptions = {
            ...chartOptions,
            series: [{
                name: 'Casos',
                data: Object.values(comunasData)
            }],
            xaxis: {
                categories: Object.keys(comunasData),
                labels: {
                    rotate: -45,
                    style: {
                        fontSize: '11px'
                    }
                }
            },
            title: {
                text: 'Distribución por Comuna',
                align: 'center',
                style: {
                    fontSize: '18px',
                    fontWeight: 'bold',
                    color: '#1E3A8A'
                }
            },
            subtitle: {
                text: `Total: ${Object.values(comunasData).reduce((a, b) => a + b, 0)} casos`,
                align: 'center',
                style: {
                    fontSize: '14px',
                    color: '#64748b'
                }
            }
        };
        
        comunaChart = new ApexCharts(document.querySelector("#comunaChart"), comunaOptions);
        comunaChart.render();
        
        // Gráfico de género
        const generoOptions = {
            chart: {
                ...chartOptions.chart,
                type: 'donut'
            },
            series: Object.values(generosData),
            labels: Object.keys(generosData),
            colors: bluePalette.slice(0, Object.keys(generosData).length),
            plotOptions: {
                pie: {
                    donut: {
                        size: '65%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                color: '#64748b',
                                formatter: function(w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                }
                            }
                        }
                    }
                }
            },
            title: {
                text: 'Distribución por Género',
                align: 'center',
                style: {
                    fontSize: '18px',
                    fontWeight: 'bold',
                    color: '#1E3A8A'
                }
            },
            legend: {
                position: 'right',
                horizontalAlign: 'center'
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };
        
        generoChart = new ApexCharts(document.querySelector("#generoChart"), generoOptions);
        generoChart.render();
        
        // Gráfico de situaciones
        const situacionOptions = {
            ...chartOptions,
            chart: {
                ...chartOptions.chart,
                type: 'area'
            },
            series: [{
                name: 'Casos',
                data: Object.values(situacionesData)
            }],
            xaxis: {
                categories: Object.keys(situacionesData)
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.2,
                    stops: [0, 90, 100]
                }
            },
            title: {
                text: 'Situaciones de Riesgo',
                align: 'center',
                style: {
                    fontSize: '18px',
                    fontWeight: 'bold',
                    color: '#1E3A8A'
                }
            }
        };
        
        situacionChart = new ApexCharts(document.querySelector("#situacionChart"), situacionOptions);
        situacionChart.render();
        
        // Gráfico de grupos étnicos
        const etnicoOptions = {
            ...chartOptions,
            series: [{
                name: 'Casos',
                data: Object.values(etnicosData)
            }],
            xaxis: {
                categories: Object.keys(etnicosData)
            },
            title: {
                text: 'Distribución por Grupo Étnico',
                align: 'center',
                style: {
                    fontSize: '18px',
                    fontWeight: 'bold',
                    color: '#1E3A8A'
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    borderRadius: 10,
                    dataLabels: {
                        position: 'top'
                    }
                }
            }
        };
        
        etnicoChart = new ApexCharts(document.querySelector("#etnicoChart"), etnicoOptions);
        etnicoChart.render();
        
        // Inicializar gráficos especiales
        if (hasAgeData) {
            setTimeout(() => {
                createPopulationPyramid();
            }, 500);
        }
        
        if (Object.keys(victimasData).length > 0 && Object.keys(etnicosData).length > 0) {
            setTimeout(() => {
                createLinkedPieCharts();
            }, 500);
        }
        
        if (hasFechaData) {
            setTimeout(() => {
                createTimelineChart();
            }, 500);
        }
    }
    
    function showLoading() {
        document.getElementById('loadingOverlay').classList.add('active');
    }
    
    function hideLoading() {
        document.getElementById('loadingOverlay').classList.remove('active');
    }
    
    function resetFilters() {
        document.getElementById('comuna_filtro').value = '';
        document.getElementById('genero_filtro').value = '';
        document.getElementById('situacion_filtro').value = '';
        document.getElementById('variable').value = 'comuna';
        
        $('.js-select2').val(null).trigger('change');
        
        window.location.href = window.location.pathname;
    }
    
    function exportDashboard() {
        showLoading();
        
        html2canvas(document.querySelector(".container")).then(canvas => {
            canvas.toBlob(function(blob) {
                saveAs(blob, "dashboard-juridico-" + new Date().toISOString().split('T')[0] + ".png");
                hideLoading();
            });
        });
    }
    
    function showAdvancedFilters() {
        alert('Funcionalidad de filtros avanzados en desarrollo. Incluirá:\n' +
              '• Rango de fechas\n' +
              '• Múltiples selecciones\n' +
              '• Filtros por grupo étnico\n' +
              '• Exportación personalizada');
    }
    
    // Inicializar cuando el DOM esté listo
    document.addEventListener('DOMContentLoaded', function() {
        initializeCharts();
        
        // Efectos de animación
        document.querySelectorAll('.stat-card, .chart-card, .heatmap-item, .chart-card-special').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Actualizar subtítulo de comuna
        const comunaCount = Object.keys(comunasData).length;
        document.getElementById('comunaSubtitle').textContent = 
            comunaCount > 15 ? 'Top 15 comunas' : `${comunaCount} comunas`;
        
        // Redimensionar gráficos especiales cuando cambia el tamaño de la ventana
        window.addEventListener('resize', function() {
            if (pyramidChart) {
                setTimeout(() => {
                    pyramidChart.resize();
                }, 300);
            }
            if (linkedPiesChart) {
                setTimeout(() => {
                    linkedPiesChart.resize();
                }, 300);
            }
            if (timelineChart) {
                setTimeout(() => {
                    timelineChart.resize();
                }, 300);
            }
        });
    });
    
    document.getElementById('filterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        showLoading();
        this.submit();
    });
    
    // Animación de entrada escalonada
    document.querySelectorAll('.stat-card').forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
    
    document.querySelectorAll('.chart-card').forEach((card, index) => {
        card.style.animationDelay = `${index * 0.15 + 0.3}s`;
    });
</script>
</body>
</html>

<?php
// Cerrar conexión
$conn->close();
?>