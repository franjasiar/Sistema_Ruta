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

// Cargar FPDF
require("../fpdf/fpdf.php");

// ============================================
// DETECTAR NOMBRES REALES DE COLUMNAS
// ============================================
// Obtener columnas de la tabla tbl_seguimiento
$columnas_result = $conexion->query("SHOW COLUMNS FROM tbl_seguimiento");
$columnas_tbl_seguimiento = [];
while ($col = $columnas_result->fetch_assoc()) {
    $columnas_tbl_seguimiento[] = $col['Field'];
}

// Mapear nombres de columnas esperados a nombres reales
$columnas_mapeadas = [
    'Código Caso' => null,
    'Fecha del Seguimiento' => null,
    'Tipo de Seguimiento' => null,
    'Acción Desarrollada' => null,
    'Objetivo del Seguimiento' => null,
    'Medio de Atención' => null,
    'Entidad' => null,
    'Profesional que hace seguimiento' => null,
    'Profesión' => null,
    'Número de Tarjeta Profesional' => null,
    'Proyecto' => null,
    'Organismo' => null,
    'Hora Inicio' => null,
    'Hora Cierre' => null,
    'Observaciones' => null,
    'Tareas y Compromisos' => null,
    'Evidencias' => null,
    'Id_Caso' => null
];

// Buscar coincidencias aproximadas
foreach ($columnas_tbl_seguimiento as $columna_real) {
    $col_lower = strtolower($columna_real);
    
    // Buscar código caso
    if (strpos($col_lower, 'codigo') !== false || strpos($col_lower, 'código') !== false) {
        $columnas_mapeadas['Código Caso'] = $columna_real;
    }
    // Buscar fecha
    if (strpos($col_lower, 'fecha') !== false) {
        $columnas_mapeadas['Fecha del Seguimiento'] = $columna_real;
    }
    // Buscar tipo seguimiento
    if (strpos($col_lower, 'tipo') !== false) {
        $columnas_mapeadas['Tipo de Seguimiento'] = $columna_real;
    }
    // Buscar acción
    if (strpos($col_lower, 'accion') !== false || strpos($col_lower, 'acción') !== false) {
        $columnas_mapeadas['Acción Desarrollada'] = $columna_real;
    }
    // Buscar objetivo
    if (strpos($col_lower, 'objetivo') !== false) {
        $columnas_mapeadas['Objetivo del Seguimiento'] = $columna_real;
    }
    // Buscar medio atención
    if (strpos($col_lower, 'medio') !== false) {
        $columnas_mapeadas['Medio de Atención'] = $columna_real;
    }
    // Buscar entidad
    if (strpos($col_lower, 'entidad') !== false) {
        $columnas_mapeadas['Entidad'] = $columna_real;
    }
    // Buscar profesional
    if (strpos($col_lower, 'profesional') !== false) {
        $columnas_mapeadas['Profesional que hace seguimiento'] = $columna_real;
    }
    // Buscar profesión
    if (strpos($col_lower, 'profesión') !== false || strpos($col_lower, 'profesion') !== false) {
        $columnas_mapeadas['Profesión'] = $columna_real;
    }
    // Buscar tarjeta profesional
    if (strpos($col_lower, 'tarjeta') !== false) {
        $columnas_mapeadas['Número de Tarjeta Profesional'] = $columna_real;
    }
    // Buscar proyecto
    if (strpos($col_lower, 'proyecto') !== false) {
        $columnas_mapeadas['Proyecto'] = $columna_real;
    }
    // Buscar organismo
    if (strpos($col_lower, 'organismo') !== false) {
        $columnas_mapeadas['Organismo'] = $columna_real;
    }
    // Buscar hora inicio
    if (strpos($col_lower, 'hora') !== false && strpos($col_lower, 'inicio') !== false) {
        $columnas_mapeadas['Hora Inicio'] = $columna_real;
    }
    // Buscar hora cierre
    if (strpos($col_lower, 'hora') !== false && strpos($col_lower, 'cierre') !== false) {
        $columnas_mapeadas['Hora Cierre'] = $columna_real;
    }
    // Buscar observaciones
    if (strpos($col_lower, 'observaciones') !== false) {
        $columnas_mapeadas['Observaciones'] = $columna_real;
    }
    // Buscar tareas
    if (strpos($col_lower, 'tareas') !== false || strpos($col_lower, 'compromisos') !== false) {
        $columnas_mapeadas['Tareas y Compromisos'] = $columna_real;
    }
    // Buscar evidencias
    if (strpos($col_lower, 'evidencias') !== false) {
        $columnas_mapeadas['Evidencias'] = $columna_real;
    }
    // Buscar id caso
    if (strpos($col_lower, 'id') !== false && strpos($col_lower, 'caso') !== false) {
        $columnas_mapeadas['Id_Caso'] = $columna_real;
    }
}

// Si alguna columna no se encontró, usar valores por defecto
foreach ($columnas_mapeadas as $key => $value) {
    if ($value === null) {
        // Usar el primer nombre de columna disponible o crear uno por defecto
        $columnas_mapeadas[$key] = $key;
    }
}

// ============================================
// VARIABLES Y MENSAJES
// ============================================
$mensaje = "";
$tipo_mensaje = ""; // success, error, warning
$datos_formulario = [];
$codigo_caso_sugerido = "";

// ============================================
// PROCESAMIENTO DE FORMULARIOS
// ============================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["buscar"])) {
        // Buscar persona por identificación
        $identificacion = $_POST["numero_identificacion"];
        $sql = "SELECT * FROM formulario WHERE numero_identificacion = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $identificacion);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos_formulario = $resultado->fetch_assoc();

        if ($datos_formulario) {
            $mensaje = "Persona encontrada exitosamente.";
            $tipo_mensaje = "success";
            
            // Generar código de caso sugerido
            $columna_codigo_caso = $columnas_mapeadas['Código Caso'];
            $columna_id_caso = $columnas_mapeadas['Id_Caso'];
            
            // Verificar si la columna existe antes de usarla
            if (in_array($columna_codigo_caso, $columnas_tbl_seguimiento) && 
                in_array($columna_id_caso, $columnas_tbl_seguimiento)) {
                
                $query = "SELECT MAX(`$columna_codigo_caso`) as ultimo FROM tbl_seguimiento WHERE `$columna_id_caso` = " . $datos_formulario['id_formulario'];
                $ultimo_seguimiento = $conexion->query($query);
                
                if ($ultimo_seguimiento && $fila = $ultimo_seguimiento->fetch_assoc()) {
                    $codigo_caso_sugerido = $fila['ultimo'] ? ($fila['ultimo'] + 1) : 1;
                } else {
                    $codigo_caso_sugerido = 1;
                }
            } else {
                // Si no existen las columnas, usar un valor por defecto
                $codigo_caso_sugerido = $datos_formulario['id_formulario'] . "_" . date("Ymd");
            }
        } else {
            $mensaje = "No se encontró ninguna persona con esa identificación.";
            $tipo_mensaje = "error";
        }

    } elseif (isset($_POST["guardar"])) {
        // Validar campos requeridos
        $campos_requeridos = [
            'codigo_caso', 'fecha_seguimiento', 'tipo_seguimiento',
            'accion_desarrollada', 'objetivo', 'medio_atencion',
            'entidad', 'profesional', 'profesion', 'id_caso'
        ];
        
        $campos_faltantes = [];
        foreach ($campos_requeridos as $campo) {
            if (empty($_POST[$campo])) {
                $campos_faltantes[] = $campo;
            }
        }
        
        if (!empty($campos_faltantes)) {
            $mensaje = "Por favor complete todos los campos requeridos.";
            $tipo_mensaje = "error";
        } else {
            // Procesar archivo de evidencia
            $evidencia_data = null;
            $evidencia_nombre = null;
            
            if (isset($_FILES['evidencias']) && $_FILES['evidencias']['error'] == 0) {
                // Crear carpeta evidencias si no existe
                $directorio = "evidencias";
                if (!is_dir($directorio)) {
                    mkdir($directorio, 0777, true);
                }
                
                // Validar tipo de archivo
                $tipos_permitidos = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                $tipo_archivo = $_FILES['evidencias']['type'];
                
                if (in_array($tipo_archivo, $tipos_permitidos)) {
                    $evidencia_data = file_get_contents($_FILES['evidencias']['tmp_name']);
                    $evidencia_nombre = basename($_FILES['evidencias']['name']);
                    $ruta_archivo = $directorio . "/" . date("Ymd_His") . "_" . $evidencia_nombre;
                    move_uploaded_file($_FILES['evidencias']['tmp_name'], $ruta_archivo);
                } else {
                    $mensaje = "Tipo de archivo no permitido. Solo se aceptan PDF, JPG y PNG.";
                    $tipo_mensaje = "error";
                }
            }
            
            if ($tipo_mensaje != "error") {
                // Insertar seguimiento en la base de datos
                try {
                    // Construir la consulta dinámicamente usando las columnas mapeadas
                    $columnas_insert = [];
                    $valores_insert = [];
                    $tipos_insert = "";
                    $parametros_insert = [];
                    
                    // Mapear campos del formulario a columnas de la tabla
                    $mapeo_campos = [
                        'codigo_caso' => $columnas_mapeadas['Código Caso'],
                        'fecha_seguimiento' => $columnas_mapeadas['Fecha del Seguimiento'],
                        'tipo_seguimiento' => $columnas_mapeadas['Tipo de Seguimiento'],
                        'accion_desarrollada' => $columnas_mapeadas['Acción Desarrollada'],
                        'objetivo' => $columnas_mapeadas['Objetivo del Seguimiento'],
                        'medio_atencion' => $columnas_mapeadas['Medio de Atención'],
                        'entidad' => $columnas_mapeadas['Entidad'],
                        'profesional' => $columnas_mapeadas['Profesional que hace seguimiento'],
                        'profesion' => $columnas_mapeadas['Profesión'],
                        'tarjeta_profesional' => $columnas_mapeadas['Número de Tarjeta Profesional'],
                        'proyecto' => $columnas_mapeadas['Proyecto'],
                        'organismo' => $columnas_mapeadas['Organismo'],
                        'hora_inicio' => $columnas_mapeadas['Hora Inicio'],
                        'hora_cierre' => $columnas_mapeadas['Hora Cierre'],
                        'observaciones' => $columnas_mapeadas['Observaciones'],
                        'tareas' => $columnas_mapeadas['Tareas y Compromisos'],
                        'id_caso' => $columnas_mapeadas['Id_Caso']
                    ];
                    
                    // Construir arrays para la consulta preparada
                    foreach ($mapeo_campos as $campo_form => $columna_tabla) {
                        if ($columna_tabla) {
                            $columnas_insert[] = "`$columna_tabla`";
                            
                            if ($campo_form == 'id_caso') {
                                $valores_insert[] = $_POST[$campo_form];
                                $tipos_insert .= "i";
                            } else {
                                $valores_insert[] = $_POST[$campo_form] ?? '';
                                $tipos_insert .= "s";
                            }
                        }
                    }
                    
                    // Agregar evidencia si existe
                    if ($evidencia_data !== null) {
                        $columnas_insert[] = "`" . $columnas_mapeadas['Evidencias'] . "`";
                        $valores_insert[] = $evidencia_data;
                        $tipos_insert .= "s";
                    }
                    
                    // Construir la consulta SQL
                    $columnas_sql = implode(", ", $columnas_insert);
                    $placeholders = implode(", ", array_fill(0, count($valores_insert), "?"));
                    
                    $sql = "INSERT INTO tbl_seguimiento ($columnas_sql) VALUES ($placeholders)";
                    $stmt = $conexion->prepare($sql);
                    
                    if ($stmt) {
                        // Enlazar parámetros
                        $stmt->bind_param($tipos_insert, ...$valores_insert);
                        
                        if ($stmt->execute()) {
                            // Crear carpeta de PDFs si no existe
                            $pdf_dir = 'pdf_guardados';
                            if (!is_dir($pdf_dir)) {
                                mkdir($pdf_dir, 0777, true);
                            }

                            // Generar PDF
                            $pdf = new FPDF();
                            $pdf->AddPage();

                            // Logo
                            $logo_path = 'img/LOGO_SPCC.jpeg';
                            if (file_exists($logo_path)) {
                                $pdf->Image($logo_path, 90, 10, 30);
                            }
                            $pdf->Ln(40);

                            // Título
                            $pdf->SetFont('Arial','B',14);
                            $pdf->SetTextColor(0, 51, 102);
                            $pdf->Cell(0, 10, 'SEGUIMIENTO DE CASO', 0, 1, 'C');
                            $pdf->Cell(0, 10, 'SECRETARÍA DE PAZ Y CULTURA CIUDADANA', 0, 1, 'C');
                            $pdf->Ln(10);

                            // Marco
                            $marcoX = 15;
                            $marcoY = 70;
                            $marcoW = 180;
                            $marcoH = 200;
                            $pdf->SetDrawColor(0, 102, 204);
                            $pdf->Rect($marcoX, $marcoY, $marcoW, $marcoH);
                            $pdf->Rect($marcoX + 1.5, $marcoY + 1.5, $marcoW - 3, $marcoH - 3);

                            // Contenido
                            $pdf->SetFont('Arial', '', 12);
                            $pdf->SetXY($marcoX + 7, $marcoY + 10);
                            
                            // Usar nombres amigables para el PDF
                            $campos_pdf = [
                                'Código Caso' => $_POST["codigo_caso"],
                                'Fecha del Seguimiento' => $_POST["fecha_seguimiento"],
                                'Tipo de Seguimiento' => $_POST["tipo_seguimiento"],
                                'Acción Desarrollada' => $_POST["accion_desarrollada"],
                                'Objetivo' => $_POST["objetivo"],
                                'Medio de Atención' => $_POST["medio_atencion"],
                                'Entidad' => $_POST["entidad"],
                                'Profesional' => $_POST["profesional"],
                                'Profesión' => $_POST["profesion"],
                                'Tarjeta Profesional' => $_POST["tarjeta_profesional"] ?? '',
                                'Proyecto' => $_POST["proyecto"] ?? '',
                                'Organismo' => $_POST["organismo"] ?? '',
                                'Hora Inicio' => $_POST["hora_inicio"] ?? '',
                                'Hora Cierre' => $_POST["hora_cierre"] ?? '',
                                'Observaciones' => $_POST["observaciones"] ?? '',
                                'Tareas y Compromisos' => $_POST["tareas"] ?? ''
                            ];

                            foreach ($campos_pdf as $campo => $valor) {
                                $pdf->SetX($marcoX + 7);
                                $pdf->MultiCell($marcoW - 14, 8, mb_convert_encoding("$campo: $valor", 'ISO-8859-1', 'UTF-8'));
                                $pdf->Ln(1);
                            }

                            // Pie de página
                            $pdf->SetY(-37);
                            $pdf->SetDrawColor(200, 200, 200);
                            $pdf->SetFont('Arial', 'I', 10);
                            $pdf->Cell(0, 10, 'Sistema de Seguimiento al Caso - Alcaldía de Santiago de Cali', 0, 0, 'C');

                            // Guardar y mostrar
                            $nombre_pdf = "seguimiento_" . $_POST["codigo_caso"] . "_" . date("Ymd_His") . ".pdf";
                            $ruta_pdf = $pdf_dir . "/" . $nombre_pdf;
                            $pdf->Output("F", $ruta_pdf); // Guardar en servidor
                            
                            // Guardar información de éxito en sesión
                            $_SESSION['mensaje_exito'] = "Seguimiento registrado exitosamente y PDF generado.";
                            $_SESSION['nombre_pdf'] = $nombre_pdf;
                            
                            // Redireccionar para evitar reenvío del formulario
                            header("Location: " . $_SERVER['PHP_SELF'] . "?exito=1&codigo=" . $_POST["codigo_caso"]);
                            exit;
                        } else {
                            throw new Exception("Error al registrar seguimiento: " . $stmt->error);
                        }
                    } else {
                        throw new Exception("Error al preparar la consulta: " . $conexion->error);
                    }
                } catch (Exception $e) {
                    $mensaje = $e->getMessage();
                    $tipo_mensaje = "error";
                }
            }
        }
    }
}

// Recuperar mensaje de éxito de sesión
if (isset($_SESSION['mensaje_exito'])) {
    $mensaje = $_SESSION['mensaje_exito'];
    $tipo_mensaje = "success";
    $nombre_pdf = $_SESSION['nombre_pdf'];
    
    unset($_SESSION['mensaje_exito']);
    unset($_SESSION['nombre_pdf']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Jurídico - Registrar Seguimiento</title>
    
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
            background: linear-gradient(135deg, #ebedf5ff 0%, #b8c6f4ff 100%);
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
            margin: 20px auto;
            max-width: 1200px;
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
        
        .content-container {
            padding: 30px;
        }
        
        .form-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            border-left: 5px solid var(--secondary-color);
        }
        
        .section-title {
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
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .required::after {
            content: " *";
            color: #e74c3c;
        }
        
        .custom-input, .custom-select, .custom-textarea {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s;
            font-size: 1rem;
            width: 100%;
        }
        
        .custom-input:focus, .custom-select:focus, .custom-textarea:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
            outline: none;
        }
        
        .custom-textarea {
            min-height: 120px;
            resize: vertical;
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
            background: linear-gradient(135deg, #0c1953ff, #020b43ff);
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
        
        .btn-success-custom {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
        }
        
        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(39, 174, 96, 0.4);
            color: white;
        }
        
        .btn-warning-custom {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }
        
        .btn-warning-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(243, 156, 18, 0.4);
            color: white;
        }
        
        .mensaje {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            animation: slideIn 0.5s ease-out;
        }
        
        .mensaje.success {
            background: linear-gradient(135deg, rgba(39, 174, 96, 0.1), rgba(46, 204, 113, 0.1));
            color: #27ae60;
            border-left: 5px solid #27ae60;
        }
        
        .mensaje.error {
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.1), rgba(192, 57, 43, 0.1));
            color: #e74c3c;
            border-left: 5px solid #e74c3c;
        }
        
        .mensaje.warning {
            background: linear-gradient(135deg, rgba(243, 156, 18, 0.1), rgba(230, 126, 34, 0.1));
            color: #f39c12;
            border-left: 5px solid #f39c12;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .info-card {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 5px solid #3498db;
        }
        
        .info-card h5 {
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-item {
            display: flex;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .info-label {
            font-weight: 600;
            color: #34495e;
            min-width: 150px;
        }
        
        .info-value {
            color: #2c3e50;
            flex: 1;
        }
        
        .nav-custom {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .nav-link-custom {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-link-custom:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateY(-2px);
        }
        
        .file-input-container {
            border: 2px dashed #3498db;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            background: #f8f9fa;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .file-input-container:hover {
            background: #e9ecef;
            border-color: #2980b9;
        }
        
        .file-input-container input[type="file"] {
            display: none;
        }
        
        .file-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        
        .file-icon {
            font-size: 2.5rem;
            color: #3498db;
        }
        
        .file-info {
            color: #7f8c8d;
            font-size: 0.9rem;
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
        
        @media (max-width: 768px) {
            .header-title {
                font-size: 1.8rem;
            }
            
            .content-container {
                padding: 15px;
            }
            
            .form-section {
                padding: 20px;
            }
            
            body {
                padding: 10px;
            }
            
            .info-item {
                flex-direction: column;
            }
            
            .info-label {
                min-width: auto;
                margin-bottom: 5px;
            }
        }
        
        .progress-container {
            margin: 20px 0;
        }
        
        .progress-step {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            padding: 15px;
            border-radius: 10px;
            background: #f8f9fa;
            transition: all 0.3s;
        }
        
        .progress-step.active {
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.1), rgba(41, 128, 185, 0.1));
            border-left: 5px solid #3498db;
        }
        
        .progress-step.completed {
            background: linear-gradient(135deg, rgba(39, 174, 96, 0.1), rgba(46, 204, 113, 0.1));
            border-left: 5px solid #27ae60;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
            color: #7f8c8d;
        }
        
        .progress-step.active .step-number {
            background: #3498db;
            color: white;
        }
        
        .progress-step.completed .step-number {
            background: #27ae60;
            color: white;
        }
    </style>
</head>
<body>

<div class="main-container">
    <!-- Encabezado -->
    <div class="glass-header">
        <h1 class="header-title">
            <i class="fas fa-clipboard-check me-2"></i>
            Sistema Jurídico - Registrar Seguimiento
        </h1>
        <p class="header-subtitle">
            <i class="fas fa-user-plus me-1"></i>
            Búsqueda de personas y registro de seguimiento de casos
        </p>
    </div>

    <!-- Navegación -->
    <div class="nav-custom">
        <a href="index.php" class="nav-link-custom">
            <i class="fas fa-home"></i> Volver al Inicio
        </a>
        <a href="consulta_y_seguimiento.php" class="nav-link-custom">
            <i class="fas fa-search"></i> Consultar Seguimientos
        </a>
    </div>

    <div class="content-container">
        <!-- Mensajes del sistema -->
        <?php if (!empty($mensaje)): ?>
        <div class="mensaje <?= $tipo_mensaje ?>">
            <div>
                <i class="fas fa-<?= $tipo_mensaje == 'success' ? 'check-circle' : ($tipo_mensaje == 'error' ? 'exclamation-circle' : 'info-circle') ?> me-2"></i>
                <?= htmlspecialchars($mensaje) ?>
                <?php if (isset($nombre_pdf)): ?>
                    <br><small>Archivo generado: <?= htmlspecialchars($nombre_pdf) ?></small>
                <?php endif; ?>
            </div>
            <button class="btn btn-sm" onclick="this.parentElement.style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <?php endif; ?>

        <!-- Indicador de progreso -->
        <div class="progress-container">
            <div class="progress-step <?= empty($datos_formulario) ? 'active' : 'completed' ?>">
                <div class="step-number">1</div>
                <div>
                    <h5 class="mb-1">Buscar Persona</h5>
                    <p class="mb-0">Ingrese el número de identificación para buscar la persona</p>
                </div>
            </div>
            <div class="progress-step <?= !empty($datos_formulario) ? 'active' : '' ?>">
                <div class="step-number">2</div>
                <div>
                    <h5 class="mb-1">Registrar Seguimiento</h5>
                    <p class="mb-0">Complete el formulario de seguimiento</p>
                </div>
            </div>
        </div>

        <!-- Formulario de búsqueda -->
        <div class="form-section">
            <h3 class="section-title">
                <i class="fas fa-search"></i> Paso 1: Buscar Persona
            </h3>
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="numero_identificacion" class="form-label required">
                            <i class="fas fa-id-card"></i> Número de Identificación
                        </label>
                        <input 
                            type="number" 
                            class="form-control custom-input" 
                            id="numero_identificacion" 
                            name="numero_identificacion" 
                            required
                            placeholder="Ingrese el número de identificación"
                            value="<?= isset($_POST['numero_identificacion']) ? htmlspecialchars($_POST['numero_identificacion']) : '' ?>"
                        >
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" name="buscar" class="btn btn-primary-custom btn-custom w-100">
                            <i class="fas fa-search me-1"></i> Buscar Persona
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Información de la persona encontrada -->
        <?php if (!empty($datos_formulario)): ?>
        <div class="info-card">
            <h5>
                <i class="fas fa-user-check"></i> Información de la Persona Encontrada
            </h5>
            <div class="info-item">
                <span class="info-label"><i class="fas fa-user"></i> Nombre:</span>
                <span class="info-value"><?= htmlspecialchars($datos_formulario['nombre']) ?></span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fas fa-building"></i> Organización:</span>
                <span class="info-value"><?= htmlspecialchars($datos_formulario['nombre_organizacion']) ?></span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fas fa-landmark"></i> Entidad:</span>
                <span class="info-value"><?= htmlspecialchars($datos_formulario['entidad']) ?></span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fas fa-id-badge"></i> ID Caso:</span>
                <span class="info-value"><?= htmlspecialchars($datos_formulario['id_formulario']) ?></span>
            </div>
        </div>

        <!-- Formulario de seguimiento -->
        <div class="form-section">
            <h3 class="section-title">
                <i class="fas fa-clipboard-list"></i> Paso 2: Registrar Seguimiento
            </h3>
            <form method="post" enctype="multipart/form-data" id="formSeguimiento">
                <input type="hidden" name="id_caso" value="<?= $datos_formulario['id_formulario'] ?>">
                
                <div class="row g-3">
                    <!-- Columna izquierda -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="codigo_caso" class="form-label required">
                                <i class="fas fa-hashtag"></i> Código Caso
                            </label>
                            <input 
                                type="text" 
                                class="form-control custom-input" 
                                id="codigo_caso" 
                                name="codigo_caso" 
                                required
                                value="<?= $codigo_caso_sugerido ?>"
                                placeholder="Código único del caso"
                            >
                            <small class="text-muted">Código sugerido: <?= $codigo_caso_sugerido ?></small>
                        </div>

                        <div class="mb-3">
                            <label for="fecha_seguimiento" class="form-label required">
                                <i class="fas fa-calendar-alt"></i> Fecha del Seguimiento
                            </label>
                            <input 
                                type="date" 
                                class="form-control custom-input" 
                                id="fecha_seguimiento" 
                                name="fecha_seguimiento" 
                                required
                                value="<?= date('Y-m-d') ?>"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="tipo_seguimiento" class="form-label required">
                                <i class="fas fa-tag"></i> Tipo de Seguimiento
                            </label>
                            <select class="form-control custom-select" id="tipo_seguimiento" name="tipo_seguimiento" required>
                                <option value="" disabled selected>Seleccione una opción</option>
                                <option value="Jurídico">Jurídico</option>
                                <option value="Psicosocial">Psicosocial</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="accion_desarrollada" class="form-label required">
                                <i class="fas fa-tasks"></i> Acción Desarrollada
                            </label>
                            <textarea 
                                class="form-control custom-textarea" 
                                id="accion_desarrollada" 
                                name="accion_desarrollada" 
                                required
                                placeholder="Describa la acción desarrollada en el seguimiento"
                            ></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="objetivo" class="form-label required">
                                <i class="fas fa-bullseye"></i> Objetivo del Seguimiento
                            </label>
                            <input 
                                type="text" 
                                class="form-control custom-input" 
                                id="objetivo" 
                                name="objetivo" 
                                required
                                placeholder="Objetivo principal del seguimiento"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="medio_atencion" class="form-label required">
                                <i class="fas fa-phone"></i> Medio de Atención
                            </label>
                            <select class="form-control custom-select" id="medio_atencion" name="medio_atencion" required>
                                <option value="" disabled selected>Seleccione una opción</option>
                                <option value="Presencial">Presencial</option>
                                <option value="Virtual">Virtual</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="entidad" class="form-label required">
                                <i class="fas fa-landmark"></i> Entidad Responsable
                            </label>
                            <select class="form-control custom-select" id="entidad" name="entidad" required>
                                <option value="" disabled selected>Seleccione una opción</option>
                                <option value="Secretaría de Seguridad y Justicia">Secretaría de Seguridad y Justicia</option>
                                <option value="Policia Nacional">Policía Nacional</option>
                                <option value="Fiscalía General de la Nación">Fiscalía General de la Nación</option>
                                <option value="Defensoría del Pueblo">Defensoría del Pueblo</option>
                                <option value="Personería">Personería</option>
                                <option value="Unidad Nacional de Protección">Unidad Nacional de Protección</option>
                                <option value="Gobernación">Gobernación</option>
                                <option value="Otra">Otra</option>
                            </select>
                        </div>
                    </div>

                    <!-- Columna derecha -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="profesional" class="form-label required">
                                <i class="fas fa-user-tie"></i> Profesional Responsable
                            </label>
                            <input 
                                type="text" 
                                class="form-control custom-input" 
                                id="profesional" 
                                name="profesional" 
                                required
                                placeholder="Nombre del profesional"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="profesion" class="form-label required">
                                <i class="fas fa-graduation-cap"></i> Profesión
                            </label>
                            <input 
                                type="text" 
                                class="form-control custom-input" 
                                id="profesion" 
                                name="profesion" 
                                required
                                placeholder="Profesión del responsable"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="tarjeta_profesional" class="form-label">
                                <i class="fas fa-id-card"></i> Tarjeta Profesional
                            </label>
                            <input 
                                type="text" 
                                class="form-control custom-input" 
                                id="tarjeta_profesional" 
                                name="tarjeta_profesional"
                                placeholder="Número de tarjeta profesional"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="proyecto" class="form-label">
                                <i class="fas fa-project-diagram"></i> Proyecto
                            </label>
                            <input 
                                type="text" 
                                class="form-control custom-input" 
                                id="proyecto" 
                                name="proyecto"
                                placeholder="Proyecto al que pertenece"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="organismo" class="form-label">
                                <i class="fas fa-university"></i> Organismo
                            </label>
                            <input 
                                type="text" 
                                class="form-control custom-input" 
                                id="organismo" 
                                name="organismo"
                                placeholder="Organismo al que representa"
                            >
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="hora_inicio" class="form-label">
                                    <i class="fas fa-clock"></i> Hora Inicio
                                </label>
                                <input 
                                    type="time" 
                                    class="form-control custom-input" 
                                    id="hora_inicio" 
                                    name="hora_inicio"
                                >
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="hora_cierre" class="form-label">
                                    <i class="fas fa-clock"></i> Hora Cierre
                                </label>
                                <input 
                                    type="time" 
                                    class="form-control custom-input" 
                                    id="hora_cierre" 
                                    name="hora_cierre"
                                >
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="observaciones" class="form-label">
                                <i class="fas fa-comment"></i> Observaciones
                            </label>
                            <textarea 
                                class="form-control custom-textarea" 
                                id="observaciones" 
                                name="observaciones"
                                placeholder="Observaciones adicionales"
                            ></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="tareas" class="form-label">
                                <i class="fas fa-clipboard-check"></i> Tareas y Compromisos
                            </label>
                            <textarea 
                                class="form-control custom-textarea" 
                                id="tareas" 
                                name="tareas"
                                placeholder="Tareas pendientes y compromisos adquiridos"
                            ></textarea>
                        </div>

                        <!-- Subida de archivos -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-paperclip"></i> Evidencias (Opcional)
                            </label>
                            <div class="file-input-container" onclick="document.getElementById('evidencias').click()">
                                <div class="file-label">
                                    <div class="file-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <div>
                                        <strong>Haga clic para subir archivos</strong>
                                        <div class="file-info">
                                            Formatos permitidos: PDF, JPG, PNG
                                        </div>
                                        <div class="file-info">
                                            Tamaño máximo: 10MB
                                        </div>
                                    </div>
                                </div>
                                <input type="file" id="evidencias" name="evidencias" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                            <div id="file-name" class="mt-2" style="display: none;">
                                <i class="fas fa-file me-1"></i>
                                <span id="selected-file"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <div class="d-flex gap-3 justify-content-end mt-4">
                    <button type="button" class="btn btn-secondary-custom btn-custom" onclick="limpiarFormulario()">
                        <i class="fas fa-broom me-1"></i> Limpiar Formulario
                    </button>
                    <button type="button" class="btn btn-warning-custom btn-custom" onclick="validarFormulario()">
                        <i class="fas fa-check-circle me-1"></i> Validar Formulario
                    </button>
                    <button type="submit" name="guardar" class="btn btn-success-custom btn-custom">
                        <i class="fas fa-save me-1"></i> Registrar Seguimiento y Generar PDF
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>
            <i class="fas fa-database me-2"></i>
            Sistema de Gestión Jurídica - Registro de Seguimientos
        </p>
        <p class="mt-2" style="font-size: 0.9rem;">
            <i class="fas fa-info-circle me-1"></i>
            Todos los campos marcados con <span style="color: #e74c3c;">*</span> son obligatorios
        </p>
    </div>
</div>

<!-- JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mostrar nombre del archivo seleccionado
    document.getElementById('evidencias').addEventListener('change', function(e) {
        if (this.files.length > 0) {
            document.getElementById('selected-file').textContent = this.files[0].name;
            document.getElementById('file-name').style.display = 'block';
        }
    });

    // Función para limpiar el formulario
    function limpiarFormulario() {
        if (confirm('¿Está seguro de que desea limpiar todo el formulario? Se perderán todos los datos ingresados.')) {
            document.getElementById('formSeguimiento').reset();
            document.getElementById('file-name').style.display = 'none';
            
            // Restaurar fecha actual
            document.getElementById('fecha_seguimiento').value = '<?= date("Y-m-d") ?>';
            
            // Mostrar mensaje
            mostrarMensaje('Formulario limpiado exitosamente.', 'warning');
        }
    }

    // Función para validar el formulario
    function validarFormulario() {
        let formulario = document.getElementById('formSeguimiento');
        let camposRequeridos = formulario.querySelectorAll('[required]');
        let camposVacios = [];
        
        camposRequeridos.forEach(campo => {
            if (!campo.value.trim()) {
                camposVacios.push(campo.previousElementSibling.textContent.trim());
                campo.style.borderColor = '#e74c3c';
                campo.style.boxShadow = '0 0 0 0.25rem rgba(231, 76, 60, 0.25)';
            } else {
                campo.style.borderColor = '';
                campo.style.boxShadow = '';
            }
        });
        
        if (camposVacios.length > 0) {
            mostrarMensaje('Por favor complete los siguientes campos requeridos: ' + camposVacios.join(', '), 'error');
        } else {
            mostrarMensaje('¡Formulario validado correctamente! Todos los campos requeridos están completos.', 'success');
        }
    }

    // Función para mostrar mensajes
    function mostrarMensaje(texto, tipo) {
        // Crear elemento de mensaje
        let mensajeDiv = document.createElement('div');
        mensajeDiv.className = `mensaje ${tipo}`;
        mensajeDiv.innerHTML = `
            <div>
                <i class="fas fa-${tipo === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                ${texto}
            </div>
            <button class="btn btn-sm" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        // Insertar al principio del contenedor de contenido
        let contentContainer = document.querySelector('.content-container');
        contentContainer.insertBefore(mensajeDiv, contentContainer.firstChild);
        
        // Eliminar mensaje después de 5 segundos
        setTimeout(() => {
            if (mensajeDiv.parentNode) {
                mensajeDiv.remove();
            }
        }, 5000);
    }

    // Validar horas
    document.getElementById('hora_inicio').addEventListener('change', function() {
        let horaInicio = this.value;
        let horaCierre = document.getElementById('hora_cierre').value;
        
        if (horaInicio && horaCierre && horaInicio >= horaCierre) {
            mostrarMensaje('La hora de cierre debe ser posterior a la hora de inicio.', 'warning');
        }
    });

    document.getElementById('hora_cierre').addEventListener('change', function() {
        let horaInicio = document.getElementById('hora_inicio').value;
        let horaCierre = this.value;
        
        if (horaInicio && horaCierre && horaInicio >= horaCierre) {
            mostrarMensaje('La hora de cierre debe ser posterior a la hora de inicio.', 'warning');
        }
    });

    // Confirmación antes de enviar
    document.querySelector('button[name="guardar"]').addEventListener('click', function(e) {
        if (!confirm('¿Está seguro de que desea registrar el seguimiento y generar el PDF? Esta acción no se puede deshacer.')) {
            e.preventDefault();
        }
    });

    // Animación al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        // Animar elementos del formulario
        const inputs = document.querySelectorAll('.custom-input, .custom-select, .custom-textarea');
        inputs.forEach((input, index) => {
            input.style.animationDelay = `${index * 0.05}s`;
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