<?php
$conexion = new mysqli("localhost", "root", "", "juridico");

$query = "
    SELECT 
        DATE_FORMAT(STR_TO_DATE(`Fecha del Seguimiento`, '%Y-%m-%d'), '%Y-%m') AS mes,
        COUNT(*) AS cantidad
    FROM tbl_seguimiento
    GROUP BY mes
    ORDER BY mes ASC
";

$resultado = $conexion->query($query);

$meses = [];
$valores = [];

while ($fila = $resultado->fetch_assoc()) {
    $meses[] = $fila['mes'];
    $valores[] = $fila['cantidad'];
}

$total_registros = array_sum($valores);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gráfico de Seguimiento</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f7fa;
      margin: 30px;
      text-align: center;
    }

    .card {
      background-color: #1e88e5;
      color: white;
      padding: 20px;
      border-radius: 15px;
      width: 300px;
      margin: 0 auto 30px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      font-size: 1.5em;
    }

    canvas {
      max-width: 800px;
      margin: auto;
      background-color: white;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <div class="card">
    Total registros: <strong><?= $total_registros ?></strong>
  </div>

  <canvas id="graficoSeguimiento"></canvas>

  <script>
    const ctx = document.getElementById('graficoSeguimiento').getContext('2d');

    const grafico = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($meses) ?>,
        datasets: [
          {
            label: 'Registros por mes (Barras)',
            data: <?= json_encode($valores) ?>,
            backgroundColor: 'rgba(33, 150, 243, 0.5)',
            borderColor: 'rgba(33, 150, 243, 1)',
            borderWidth: 2
          },
          {
            label: 'Tendencia (Línea)',
            data: <?= json_encode($valores) ?>,
            type: 'line',
            borderColor: 'rgba(255, 99, 132, 1)',
            borderWidth: 2,
            fill: false,
            tension: 0.3
          }
        ]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1
            }
          }
        },
        plugins: {
          legend: {
            labels: {
              color: '#333'
            }
          },
          title: {
            display: true,
            text: 'Seguimientos Registrados por Mes',
            font: {
              size: 20
            }
          }
        }
      }
    });
  </script>

</body>
</html>
