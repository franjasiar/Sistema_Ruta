<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Casos por Año</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        canvas {
            max-width: 800px;
            margin: auto;
        }
    </style>
</head>
<body>

<h2>Casos registrados por año</h2>

<canvas id="graficoCasos"></canvas>

<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "juridico";

$conn = new mysqli($host, $usuario, $contrasena, $base_datos);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Consultar número de casos por año
$sql = "SELECT YEAR(fecha_del_hecho) AS anio, COUNT(*) AS cantidad
        FROM formulario
        WHERE fecha_del_hecho IS NOT NULL
        GROUP BY anio
        ORDER BY anio ASC";

$resultado = $conn->query($sql);

$anios = [];
$valores = [];

while ($fila = $resultado->fetch_assoc()) {
    $anios[] = $fila['anio'];
    $valores[] = $fila['cantidad'];
}

$conn->close();
?>

<script>
    const ctx = document.getElementById('graficoCasos').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($anios); ?>,
            datasets: [{
                label: 'Número de casos',
                data: <?php echo json_encode($valores); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: 'Casos registrados por año'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    stepSize: 1
                }
            }
        }
    });
</script>

</body>
</html>