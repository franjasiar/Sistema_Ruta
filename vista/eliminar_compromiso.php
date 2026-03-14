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

// Verificar que se recibió el ID
if (isset($_POST['id'])) {
    $id = intval($_POST['id']); // Convertir a entero para mayor seguridad

    // Consulta preparada para evitar inyección SQL
    $sql = "DELETE FROM tbl_compromiso WHERE id_compromiso = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: registros_compromiso.php?message=Registro eliminado correctamente");
        exit();
    } else {
        header("Location: registros_compromiso.php?error=Error al eliminar el registro");
        exit();
    }

    $stmt->close();
} else {
    header("Location: registros_compromiso.php?error=ID no especificado");
    exit();
}

// Cerrar conexión
$conn->close();
?>
