<?php
$conexion = new mysqli("localhost", "root", "", "juridico");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

function contar($conexion, $campo) {
    $datos = [];
    $sql = "SELECT `$campo`, COUNT(*) as cantidad FROM formulario GROUP BY `$campo`";
    $resultado = $conexion->query($sql);
    while ($row = $resultado->fetch_assoc()) {
        $clave = $row[$campo] ?: 'No especificado';
        $datos[$clave] = $row['cantidad'];
    }
    return $datos;
}

$comuna = contar($conexion, "comuna");
$genero = contar($conexion, "genero");
$medio = contar($conexion, "medio_usado");
$fechas = contar($conexion, "fecha_recepcion");


?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gráficas Formulario</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: 'Segoe UI', sans-serif;
            background-color:rgb(255, 255, 255);
        }

        .contenedor {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
        }

        .tarjeta {
            background-color:rgb(229, 232, 232);
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
            transition: transform 0.2s ease;
        }

        .tarjeta:hover {
            transform: scale(1.01);
        }

        h2 {
            color:rgb(5, 5, 95);
            margin-bottom: 10px;
        }

        canvas {
            max-width: 100%;
            height: auto;
        }

        button {
            margin-top: 15px;
            padding: 10px 20px;
            background-color:rgb(14, 3, 95);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color:rgb(226, 165, 10);
        }

        @media (max-width: 600px) {
            .tarjeta {
                padding: 10px;
            }

            h2 {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="contenedor">

        <div class="tarjeta">
            <h2>Gráfica de Comuna</h2>
            <canvas id="comunaChart"></canvas>
            <button onclick="alert('Funcionalidad de Comuna')">Acción Comuna</button>
        </div>

        <div class="tarjeta">
            <h2>Gráfica de Género</h2>
            <canvas id="generoChart"></canvas>
            <button onclick="alert('Funcionalidad de Género')">Acción Género</button>
        </div>

        <div class="tarjeta">
            <h2>Gráfica de Medio Usado</h2>
            <canvas id="medioChart"></canvas>
            <button onclick="alert('Funcionalidad de Medio Usado')">Acción Medio</button>
        </div>

        <div class="tarjeta">
            <h2>Gráfica de Fecha de Recepción</h2>
            <canvas id="fechaChart"></canvas>
            <button onclick="alert('Funcionalidad de Fecha')">Acción Fecha</button>
        </div>

        
    </div>


<?php




$totalRegistros = 0;
if ($conexion && $conexion->connect_errno === 0) {
    $consultaTotal = "SELECT COUNT(*) AS total FROM formulario";
    $resultadoTotal = $conexion->query($consultaTotal);
    if ($resultadoTotal) {
        $fila = $resultadoTotal->fetch_assoc();
        $totalRegistros = $fila['total'];
    }
}
?>




<div style="display: flex; justify-content: center; margin-top: 20px;">
    <div style="background-color:rgb(244, 183, 53); padding: 20px; border-radius: 10px; box-shadow: 0px 2px 5px rgba(0,0,0,0.1); width: 300px; text-align: center;">
        <h1 style="margin-bottom: 10px;">Total de Registros</h1>
        <p style="font-size: 2em; color:rgb(2, 20, 40);"><?php echo $totalRegistros; ?></p>
    </div>
</div>


    <script>
        const datosComuna = <?php echo json_encode($comuna); ?>;
        const datosGenero = <?php echo json_encode($genero); ?>;
        const datosMedio = <?php echo json_encode($medio); ?>;
        const datosFechas = <?php echo json_encode($fechas); ?>;
       

        const colores = ['#42a7f6', '#0920a5', '#90caf9', '#f0d007', '#e3f2fd', '#64b5f6', '#2196f3'];

        function crearTorta(id, datos) {
            new Chart(document.getElementById(id), {
                type: 'pie',
                data: {
                    labels: Object.keys(datos),
                    datasets: [{
                        data: Object.values(datos),
                        backgroundColor: colores,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        function crearBarras(id, datos) {
            new Chart(document.getElementById(id), {
                type: 'bar',
                data: {
                    labels: Object.keys(datos),
                    datasets: [{
                        label: 'Cantidad',
                        data: Object.values(datos),
                        backgroundColor: '#1e88e5'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        crearTorta("comunaChart", datosComuna);
        crearTorta("generoChart", datosGenero);
        crearBarras("medioChart", datosMedio);
        crearBarras("fechaChart", datosFechas);
       
    </script>

    <div class="badge bg-primary text-wrap" style="width: 8rem;">

        <h3>
            <li class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>
        </h3>
     </div>


</body>
</html>
<?php
