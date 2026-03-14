<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte General</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial; background:#f4f8fb; margin:0; padding:20px; }
        h1 { text-align:center; color:#0066cc; }
        .chart-box {
                    margin: 20px auto;
                    background: white;
                    padding: 10px;
                    border-radius: 8px;
                    width: 90%; /* 🔹 ancho relativo */
                    max-width: 500px; /* 🔹 límite máximo */
                    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                }

        .chart-box canvas {
    width: 90% !important;   /* 🔹 se adapta al contenedor */
    height: auto !important;  /* 🔹 mantiene proporción */
}

        button { padding:10px 20px; background:#0066cc; color:white; border:none; border-radius:5px; cursor:pointer; }
        button:hover { background:#004a99; }
    </style>
</head>
<body>
    <h1>Reporte General - Formulario</h1>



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

    <form id="pdfForm" method="post" action="generar_reporte_general.php">
        <input type="hidden" name="imagenes" id="imagenes">
        <button type="submit">📥 Generar PDF General</button>
    </form>

    <div id="graficos">
        <div class="chart-box"><canvas id="fecha_recepcion"></canvas></div>
        <div class="chart-box"><canvas id="comuna"></canvas></div>
        <div class="chart-box"><canvas id="estado_civil"></canvas></div>
        <div class="chart-box"><canvas id="grupo_etnico"></canvas></div>
        <div class="chart-box"><canvas id="discapacidad"></canvas></div>
        <div class="chart-box"><canvas id="presuntos_autores"></canvas></div>
        <div class="chart-box"><canvas id="presencia_en_territorio"></canvas></div>
        <div class="chart-box"><canvas id="remision_caso"></canvas></div>
        <div class="chart-box"><canvas id="entidad_remision"></canvas></div>
        <div class="chart-box"><canvas id="orientacion_psicosocial"></canvas></div>
    </div>

    <script>
    const variables = [
        'fecha_recepcion','comuna','estado_civil','grupo_etnico',
        'discapacidad','presuntos_autores','presencia_en_territorio',
        'remision_caso','entidad_remision','orientacion_psicosocial'
    ];

    async function cargarGrafico(variable){
        const tipo = (['estado_civil','grupo_etnico','discapacidad','presuntos_autores','presencia_en_territorio','remision_caso','entidad_remision','orientacion_psicosocial'].includes(variable)) ? 'pie':'bar';
        const res = await fetch(`reporte_data.php?variable=${variable}&tipo=${tipo}`);
        const data = await res.json();
        new Chart(document.getElementById(variable).getContext('2d'), {
            type: tipo,
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.values,
                    backgroundColor: ['#3498db','#e74c3c','#2ecc71','#9b59b6','#f1c40f','#1abc9c','#e67e22']
                }]
            },
            options: {
                plugins: {
                    title: {
                        display: true,
                        text: 'Variable: ' + variable.replace(/_/g,' '),
                        font: { size: 16, weight: 'bold' },
                        color: '#0066cc'
                    },
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // Generar todos los gráficos
    (async () => {
        for(let v of variables){
            await cargarGrafico(v);
        }
    })();

    // Capturar gráficos como imágenes y enviar al servidor
    document.getElementById('pdfForm').addEventListener('submit', function(){
        const imagenes = {};
        variables.forEach(v => {
            const canvas = document.getElementById(v);
            imagenes[v] = canvas.toDataURL('image/png');
        });
        document.getElementById('imagenes').value = JSON.stringify(imagenes);
    });
    </script>
</body>
</html>
