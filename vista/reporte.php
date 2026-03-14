<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Gráfico - Formulario</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial; margin: 0; padding: 0; background:rgb(239, 242, 252); }
        header { background:rgb(3, 116, 215); color: white; padding: 10px 20px; }
        h1 { margin: 0; }
        #menu {
            display: flex; gap: 10px; padding: 15px;
            background:rgb(220, 223, 224); border-bottom: 2px solid #ccc;
        }
        #menu select, #menu button {
            padding: 10px; border-radius: 5px; border: 1px solid #aaa;
            font-size: 14px;
        }
        #chart-container { padding: 300px; }
        canvas { background: white; padding: 10px; border-radius: 10px; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <header><h1>Reporte Dinámico de Formulario</h1></header>

    <!-- 🔹 Menú dinámico -->
    <div id="menu">
        <label>Variable:</label>
        <select id="variable">
            <option value="fecha_recepcion">Fecha de Recepción (mes/año)</option>
            <option value="comuna">Comuna</option>
            <option value="estado_civil">Estado Civil</option>
            <option value="grupo_etnico">Grupo Étnico</option>
            <option value="discapacidad">Discapacidad</option>
            <option value="presuntos_autores">Presuntos Autores</option>
            <option value="presencia_en_territorio">Presencia en Territorio</option>
            <option value="remision_caso">Remisión Caso</option>
            <option value="entidad_remision">Entidad Remisión</option>
            <option value="orientacion_psicosocial">Orientación Psicosocial</option>
        </select>

        <label>Tipo de gráfico:</label>
        <select id="tipo">
            <option value="bar">Barras</option>
            <option value="pie">Torta</option>
        </select>

        <button onclick="generarGrafico()">Generar</button>
         <form id="pdfForm" method="post" action="generar_pdf.php" style="margin-left:auto;">
        <input type="hidden" name="variable" id="pdfVariable">
        <input type="hidden" name="grafico" id="pdfGrafico">
        <button type="submit">📥 Descargar PDF</button>
        </form>

        <script>
        document.getElementById('pdfForm').addEventListener('submit', function(e) {
         const variable = document.getElementById('variable').value;
        document.getElementById('pdfVariable').value = variable;

        // Obtener imagen en base64 del gráfico
        const canvas = document.getElementById('grafico');
        document.getElementById('pdfGrafico').value = canvas.toDataURL('image/png');
});
</script>





        <form id="pdfForm" method="post" action="generar_pdf.php" style="margin-left:auto;">
            <input type="hidden" name="variable" id="pdfVariable">
            <input type="hidden" name="grafico" id="pdfGrafico">
            
        </form>



        </form>
    </div>

    <!-- 🔹 Contenedor para gráfico -->
    <div id="chart-container">
        <canvas id="grafico"></canvas>
    </div>

    <script>
        let chartInstance = null;

       function generarGrafico() {
    const variable = document.getElementById('variable').value;
    const tipo = document.getElementById('tipo').value;

    fetch(`reporte_data.php?variable=${variable}&tipo=${tipo}`)
        .then(res => res.json())
        .then(data => {
            if(chartInstance) chartInstance.destroy();
            const ctx = document.getElementById('grafico').getContext('2d');
            chartInstance = new Chart(ctx, {
                type: tipo,
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: tipo === 'pie' ? '% Distribución' : 'Cantidad',
                        data: data.values,
                        backgroundColor: ['#3498db','#e74c3c','#2ecc71','#9b59b6','#f1c40f','#1abc9c','#e67e22']
                    }]
                },
                options: {
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    if(tipo === 'pie') {
                                        return context.label + ': ' + context.raw + '%';
                                    } else {
                                        return context.label + ': ' + context.raw;
                                    }
                                }
                            }
                        }
                    }
                }
            });
        });
}


        // Genera el primer gráfico por defecto
        generarGrafico();
    </script>
</body>
</html>
