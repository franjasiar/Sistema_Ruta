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

// Obtener ID del usuario a eliminar
$id = $_POST['id'];

// Consulta para eliminar el usuario
$sql = "DELETE FROM tbl_registro WHERE id_Registro = $id";

if ($conn->query($sql)) {
    header("Location: registro_usuarios.php?message=Usuario eliminado correctamente");
} else {
    header("Location: registro_usuarios.php?error=Error al eliminar el usuario");
}

// Cerrar conexión
$conn->close();
?>