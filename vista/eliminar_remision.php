<?php
// Configuración de la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "juridico";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener ID del registro a eliminar
$id = $_POST['id'];

// Consulta para eliminar el registro
$sql = "DELETE FROM tbl_remision WHERE id_remision = $id";

if ($conn->query($sql)) {
    header("Location: registros_remision.php?message=Registro eliminado correctamente");
} else {
    header("Location: registros_remision.php?error=Error al eliminar el registro");
}

// Cerrar conexión
$conn->close();
?>