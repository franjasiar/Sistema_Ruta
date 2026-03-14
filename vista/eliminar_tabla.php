<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "juridico";
$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM formulario WHERE id_formulario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo "Registro eliminado correctamente. <a href='variables.php'>Volver</a>";
    $stmt->close();
} else {
    echo "ID no especificado.";
}

$conn->close();
?>
