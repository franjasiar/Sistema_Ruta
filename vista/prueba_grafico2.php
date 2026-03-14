<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php
$conn = new mysqli("localhost", "root", "", "juridico");
$conn->set_charset("utf8");

function contarPorMes($conn) {
    $query = "SELECT DATE_FORMAT(fecha_recepcion, '%Y-%m') as mes, COUNT(*) as cantidad FROM formulario GROUP BY mes";
    $result = $conn->query($query);
    $meses = $cantidades = [];
    while ($row = $result->fetch_assoc()) {
        $meses[] = $row['mes'];
        $cantidades[] = $row['cantidad'];
    }
    return [$meses, $cantidades];
}

function contarPorCampo($conn, $campo) {
    $query = "SELECT $campo as valor, COUNT(*) as cantidad FROM formulario GROUP BY $campo";
    $result = $conn->query($query);
    $labels = $data = [];
    while ($row = $result->fetch_assoc()) {
        $labels[] = $row['valor'] ?: 'No Definido';
        $data[] = $row['cantidad'];
    }
    return [$labels, $data];
}

function totalRegistros($conn) {
    $query = "SELECT COUNT(*) as total FROM formulario";
    return $conn->query($query)->fetch_assoc()['total'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gráficos - Formulario</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background:rgb(255, 255, 255);
            padding: 15px;
        }
        .card {
            background: #e6f0fa;
            color:rgb(4, 43, 83);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 10pxrgb(146, 184, 241);
            margin-bottom: 10px;
        }
        #menu {
            margin-bottom: 30px;
        }
        canvas {
            background: white;
            border-radius: 8px;
            padding: 10px;
            width: 100%;
            max-width: 700px;  /* reducido a la mitad */
            height: auto;
            margin: auto;
            display: block;
        }
    </style>
</head>
<body>
<center>
<div class="card">
    <h2>Número de Registros: <?= totalRegistros($conn) ?></h2>
</div>
</center>
<center>
<div class="card">
    <label for="grafico">Selecciona un gráfico:</label>
    <select id="grafico" onchange="mostrarGrafico()">
        <option value="mensual">Seguimiento mensual</option>
        <option value="territorio">Territorio</option>
        <option value="genero">Género</option>
        <option value="grupo_etnico">Grupo Étnico</option>
        <option value="discapacidad">Discapacidad</option>
        <option value="victima">Víctima</option>
        <option value="situacion_riesgo">Situación de Riesgo</option>
        <option value="presencia_en_territorio">Presencia en Territorio</option>
        <option value="remision_caso">Remisión Caso</option>
        <option value="entidad_remision">Entidad Remisión</option>
        <option value="orientacion_psicosocial">Orientación Psicosocial</option>
    </select>
</div>
</center>

<?php
// Datos PHP -> JS
list($meses, $mensual) = contarPorMes($conn);
$graficos = ['territorio', 'genero', 'grupo_etnico', 'discapacidad', 'victima', 'situacion_riesgo', 'presencia_en_territorio', 'remision_caso', 'entidad_remision', 'orientacion_psicosocial'];
$circulares = ['territorio', 'genero', 'grupo_etnico', 'discapacidad', 'situacion_riesgo', 'presencia_en_territorio', 'orientacion_psicosocial'];
$datos = [];

foreach ($graficos as $campo) {
    list($labels, $data) = contarPorCampo($conn, $campo);
    $datos[$campo] = ['labels' => $labels, 'data' => $data];
}
?>

<canvas id="chart"></canvas>

<script>
let chart;
const circulares = <?= json_encode($circulares) ?>;

function mostrarGrafico() {
    const ctx = document.getElementById('chart').getContext('2d');
    const tipo = document.getElementById('grafico').value;

    if (chart) chart.destroy();

    if (tipo === "mensual") {
        chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($meses) ?>,
                datasets: [
                    {
                        label: 'Casos por Mes',
                        data: <?= json_encode($mensual) ?>,
                        backgroundColor: '#66b3ff'
                    },
                    {
                        type: 'line',
                        label: 'Tendencia',
                        data: <?= json_encode($mensual) ?>,
                        borderColor: '#003366',
                        fill: false
                    }
                ]
            },
            options: {
                plugins: {
                    legend: { position: 'top' }
                },
                animation: { duration: 1000 }
            }
        });
    }

    <?php foreach ($datos as $campo => $info): ?>
    if (tipo === "<?= $campo ?>") {
        const chartType = circulares.includes("<?= $campo ?>") ? 'doughnut' : 'bar';
        chart = new Chart(ctx, {
            type: chartType,
            data: {
                labels: <?= json_encode($info['labels']) ?>,
                datasets: [{
                    label: 'Cantidad',
                    data: <?= json_encode($info['data']) ?>,
                    backgroundColor: [
                        '#1f77b4','#aec7e8','#ff7f0e','#ffbb78','#2ca02c',
                        '#98df8a','#d62728','#ff9896','#9467bd','#c5b0d5',
                        '#8c564b','#c49c94'
                    ]
                }]
            },
            options: {
                plugins: {
                    datalabels: {
                        color: '#000',
                        formatter: (value, ctx) => value,
                        anchor: 'end',
                        align: 'start'
                    },
                    legend: {
                        position: 'right',
                        labels: {
                            color: '#003366',
                            font: {
                                size: 12,
                                family: 'Segoe UI'
                            }
                        }
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeInOutBounce'
                }
            },
            plugins: [ChartDataLabels]
        });
    }
    <?php endforeach; ?>
}

mostrarGrafico(); // inicial
</script>


            <center>
            <li class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>
            </center>

            <center>
            <li class="nav-item">
                <a href="reporte.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-filetype-pdf" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM1.6 11.85H0v3.999h.791v-1.342h.803q.43 0 .732-.173.305-.175.463-.474a1.4 1.4 0 0 0 .161-.677q0-.375-.158-.677a1.2 1.2 0 0 0-.46-.477q-.3-.18-.732-.179m.545 1.333a.8.8 0 0 1-.085.38.57.57 0 0 1-.238.241.8.8 0 0 1-.375.082H.788V12.48h.66q.327 0 .512.181.185.183.185.522m1.217-1.333v3.999h1.46q.602 0 .998-.237a1.45 1.45 0 0 0 .595-.689q.196-.45.196-1.084 0-.63-.196-1.075a1.43 1.43 0 0 0-.589-.68q-.396-.234-1.005-.234zm.791.645h.563q.371 0 .609.152a.9.9 0 0 1 .354.454q.118.302.118.753a2.3 2.3 0 0 1-.068.592 1.1 1.1 0 0 1-.196.422.8.8 0 0 1-.334.252 1.3 1.3 0 0 1-.483.082h-.563zm3.743 1.763v1.591h-.79V11.85h2.548v.653H7.896v1.117h1.606v.638z"/>
                    </svg>
                  </svg>
                  <p>Generar Reporte Variable</p>
                </a>
              </li>
            </center>

            <center>
            <li class="nav-item">
                <a href="reporte_general.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-filetype-pdf" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM1.6 11.85H0v3.999h.791v-1.342h.803q.43 0 .732-.173.305-.175.463-.474a1.4 1.4 0 0 0 .161-.677q0-.375-.158-.677a1.2 1.2 0 0 0-.46-.477q-.3-.18-.732-.179m.545 1.333a.8.8 0 0 1-.085.38.57.57 0 0 1-.238.241.8.8 0 0 1-.375.082H.788V12.48h.66q.327 0 .512.181.185.183.185.522m1.217-1.333v3.999h1.46q.602 0 .998-.237a1.45 1.45 0 0 0 .595-.689q.196-.45.196-1.084 0-.63-.196-1.075a1.43 1.43 0 0 0-.589-.68q-.396-.234-1.005-.234zm.791.645h.563q.371 0 .609.152a.9.9 0 0 1 .354.454q.118.302.118.753a2.3 2.3 0 0 1-.068.592 1.1 1.1 0 0 1-.196.422.8.8 0 0 1-.334.252 1.3 1.3 0 0 1-.483.082h-.563zm3.743 1.763v1.591h-.79V11.85h2.548v.653H7.896v1.117h1.606v.638z"/>
                    </svg>
                  </svg>
                  <p>Generar Reporte Completo</p>
                </a>
              </li>
            </center>

            <center>
            <li class="nav-item">
                <a href="../vista/informe/index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-filetype-pdf" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM1.6 11.85H0v3.999h.791v-1.342h.803q.43 0 .732-.173.305-.175.463-.474a1.4 1.4 0 0 0 .161-.677q0-.375-.158-.677a1.2 1.2 0 0 0-.46-.477q-.3-.18-.732-.179m.545 1.333a.8.8 0 0 1-.085.38.57.57 0 0 1-.238.241.8.8 0 0 1-.375.082H.788V12.48h.66q.327 0 .512.181.185.183.185.522m1.217-1.333v3.999h1.46q.602 0 .998-.237a1.45 1.45 0 0 0 .595-.689q.196-.45.196-1.084 0-.63-.196-1.075a1.43 1.43 0 0 0-.589-.68q-.396-.234-1.005-.234zm.791.645h.563q.371 0 .609.152a.9.9 0 0 1 .354.454q.118.302.118.753a2.3 2.3 0 0 1-.068.592 1.1 1.1 0 0 1-.196.422.8.8 0 0 1-.334.252 1.3 1.3 0 0 1-.483.082h-.563zm3.743 1.763v1.591h-.79V11.85h2.548v.653H7.896v1.117h1.606v.638z"/>
                    </svg>
                  </svg>
                  <p>Informe</p>
                </a>
              </li>
            </center>

</body>        
</html>
