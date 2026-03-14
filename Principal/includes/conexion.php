<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'alcaldia_derechos_humanos');

// Crear conexión
$conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Establecer charset
$conexion->set_charset("utf8mb4");

// Función para escapar datos
function escapar($datos) {
    global $conexion;
    return $conexion->real_escape_string($datos);
}

// Función para ejecutar consultas
function ejecutarConsulta($sql) {
    global $conexion;
    return $conexion->query($sql);
}

// Función para obtener último ID insertado
function ultimoId() {
    global $conexion;
    return $conexion->insert_id;
}

// Función para contar filas afectadas
function filasAfectadas() {
    global $conexion;
    return $conexion->affected_rows;
}
?>