<?php
session_start();
include 'includes/conexion.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    
    $sql = "SELECT id FROM citas WHERE fecha = '$fecha' AND hora = '$hora' AND disponible = 1";
    $result = $conexion->query($sql);
    
    if ($result->num_rows > 0) {
        echo json_encode(['disponible' => true]);
    } else {
        echo json_encode(['disponible' => false]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['fecha'])) {
    $fecha = $_GET['fecha'];
    
    $sql = "SELECT hora FROM citas WHERE fecha = '$fecha' AND disponible = 1 ORDER BY hora";
    $result = $conexion->query($sql);
    
    $horarios = [];
    while ($row = $result->fetch_assoc()) {
        $horarios[] = $row['hora'];
    }
    
    echo json_encode(['horarios' => $horarios]);
}
?>