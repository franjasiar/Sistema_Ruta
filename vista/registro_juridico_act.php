<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "root"; // Cambiar si es necesario
$password = ""; // Cambiar si es necesario
$dbname = "juridico";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener los registros - MODIFICADA PARA INCLUIR usuario_registro_nombre
$query = "SELECT fecha_recepcion, nombre_organizacion, territorio, nombre, comuna, fecha_del_hecho, hechos, anexos, usuario_registro_nombre 
          FROM formulario 
          ORDER BY fecha_recepcion DESC";
$result = $conn->query($query);

$registros = [];
while($row = $result->fetch_assoc()) {
    $registros[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla Dinámica - Registros de Formulario</title>
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --success-color: #4cc9f0;
            --warning-color: #f72585;
            --gray-color: #6c757d;
            --light-gray: #e9ecef;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fb;
            color: var(--dark-color);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        
        .subtitle {
            margin-top: 5px;
            opacity: 0.9;
            font-size: 16px;
        }
        
        .controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            background-color: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .search-box {
            display: flex;
            align-items: center;
        }
        
        .search-box input {
            padding: 10px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 5px;
            margin-right: 10px;
            width: 250px;
        }
        
        .btn {
            padding: 10px 15px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: var(--secondary-color);
        }
        
        .stats {
            display: flex;
            align-items: center;
            font-size: 14px;
            color: var(--gray-color);
        }
        
        .table-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }
        
        th {
            background-color: var(--light-gray);
            font-weight: 600;
            color: var(--dark-color);
            position: sticky;
            top: 0;
        }
        
        tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }
        
        .btn-link {
            padding: 5px 10px;
            background-color: var(--success-color);
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-link:hover {
            background-color: #3aa5c4;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        
        .pagination button {
            margin: 0 5px;
            padding: 8px 12px;
            background-color: white;
            border: 1px solid var(--light-gray);
            border-radius: 5px;
            cursor: pointer;
        }
        
        .pagination button.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .no-results {
            text-align: center;
            padding: 20px;
            color: var(--gray-color);
        }
        
        @media (max-width: 768px) {
            .controls {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .search-box {
                width: 100%;
                margin-bottom: 15px;
            }
            
            .search-box input {
                width: 100%;
            }
            
            .stats {
                margin-top: 15px;
            }
            
            th, td {
                padding: 8px 10px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Registros - Ruta de Atención Vulneraciones DDHH </h1>
            <div class="subtitle">Visualización y gestión de los registros de las atenciones realizadas desde la Ruta de Atencion </div>
        </header>
        
        <div class="controls">
            <div class="search-box">
                <input type="text" id="search-input" placeholder="Buscar en registros...">
                <button class="btn" id="search-btn">Buscar</button>
            </div>
            <div class="stats">
                Mostrando <span id="current-count">0</span> de <span id="total-count"><?php echo count($registros); ?></span> registros
            </div>
        </div>
        
        <div class="table-container">
            <table id="data-table">
                <thead>
                    <tr>
                        <th>Fecha Recepción</th>
                        <th>Organización</th>
                        <th>Territorio</th>
                        <th>Nombre</th>
                        <th>Comuna</th>
                        <th>Fecha del Hecho</th>
                        <th>Hechos</th>
                        <th>Anexos</th>
                        <th>Usuario Registro</th> <!-- NUEVA COLUMNA AÑADIDA -->
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php foreach ($registros as $registro): ?>
                    <tr>
                        <td><?php echo $registro['fecha_recepcion'] ? $registro['fecha_recepcion'] : 'N/A'; ?></td>
                        <td><?php echo $registro['nombre_organizacion'] ? $registro['nombre_organizacion'] : 'N/A'; ?></td>
                        <td><?php echo $registro['territorio'] ? $registro['territorio'] : 'N/A'; ?></td>
                        <td><?php echo $registro['nombre'] ? $registro['nombre'] : 'N/A'; ?></td>
                        <td><?php echo $registro['comuna'] ? $registro['comuna'] : 'N/A'; ?></td>
                        <td><?php echo $registro['fecha_del_hecho'] ? $registro['fecha_del_hecho'] : 'N/A'; ?></td>
                        <td><?php echo $registro['hechos'] ? substr($registro['hechos'], 0, 100) . (strlen($registro['hechos']) > 100 ? '...' : '') : 'N/A'; ?></td>
                        <td>
                            <?php if ($registro['anexos'] && $registro['anexos'] != 'sin carpeta' && $registro['anexos'] != 'N/A'): ?>
                                <a href="<?php echo $registro['anexos']; ?>" target="_blank" class="btn-link">Ver Anexos</a>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                        <td><?php echo $registro['usuario_registro_nombre'] ? $registro['usuario_registro_nombre'] : 'N/A'; ?></td> <!-- NUEVA CELDA AÑADIDA -->
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div id="no-results" class="no-results" style="display: none;">
                No se encontraron registros que coincidan con la búsqueda.
            </div>
            
            <div class="pagination">
                <button id="prev-btn">&laquo; Anterior</button>
                <div id="page-numbers"></div>
                <button id="next-btn">Siguiente &raquo;</button>
            </div>
        </div>
    </div>

    <script>
        // Datos desde PHP
        const allData = <?php echo json_encode($registros); ?>;
        let currentPage = 1;
        const rowsPerPage = 10;
        let filteredData = [...allData];
        
        // Elementos DOM
        const tableBody = document.getElementById('table-body');
        const searchInput = document.getElementById('search-input');
        const searchBtn = document.getElementById('search-btn');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const pageNumbers = document.getElementById('page-numbers');
        const currentCount = document.getElementById('current-count');
        const totalCount = document.getElementById('total-count');
        const noResults = document.getElementById('no-results');
        
        // Función para formatear fechas
        function formatDate(dateString) {
            if (!dateString || dateString === '0000-00-00') return 'N/A';
            
            const date = new Date(dateString);
            if (isNaN(date.getTime())) return 'N/A';
            
            return date.toLocaleDateString('es-ES', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        }
        
        // Función para renderizar la tabla
        function renderTable() {
            tableBody.innerHTML = '';
            
            if (filteredData.length === 0) {
                noResults.style.display = 'block';
                document.getElementById('data-table').style.display = 'none';
                currentCount.textContent = '0';
                return;
            }
            
            noResults.style.display = 'none';
            document.getElementById('data-table').style.display = 'table';
            
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            const paginatedData = filteredData.slice(start, end);
            
            currentCount.textContent = filteredData.length;
            
            paginatedData.forEach(row => {
                const tr = document.createElement('tr');
                
                // Fecha Recepción
                const fechaRecepcion = document.createElement('td');
                fechaRecepcion.textContent = formatDate(row.fecha_recepcion);
                tr.appendChild(fechaRecepcion);
                
                // Organización
                const organizacion = document.createElement('td');
                organizacion.textContent = row.nombre_organizacion || 'N/A';
                tr.appendChild(organizacion);
                
                // Territorio
                const territorio = document.createElement('td');
                territorio.textContent = row.territorio || 'N/A';
                tr.appendChild(territorio);
                
                // Nombre
                const nombre = document.createElement('td');
                nombre.textContent = row.nombre || 'N/A';
                tr.appendChild(nombre);
                
                // Comuna
                const comuna = document.createElement('td');
                comuna.textContent = row.comuna || 'N/A';
                tr.appendChild(comuna);
                
                // Fecha del Hecho
                const fechaHecho = document.createElement('td');
                fechaHecho.textContent = formatDate(row.fecha_del_hecho);
                tr.appendChild(fechaHecho);
                
                // Hechos
                const hechos = document.createElement('td');
                const hechosText = row.hechos || 'N/A';
                hechos.textContent = hechosText.length > 100 ? hechosText.substring(0, 100) + '...' : hechosText;
                hechos.title = hechosText;
                tr.appendChild(hechos);
                
                // Anexos
                const anexos = document.createElement('td');
                if (row.anexos && row.anexos !== 'sin carpeta' && row.anexos !== 'N/A') {
                    const link = document.createElement('a');
                    link.href = row.anexos;
                    link.target = '_blank';
                    link.className = 'btn-link';
                    link.textContent = 'Ver Anexos';
                    anexos.appendChild(link);
                } else {
                    anexos.textContent = 'N/A';
                }
                tr.appendChild(anexos);
                
                // Usuario Registro - NUEVA COLUMNA AÑADIDA
                const usuarioRegistro = document.createElement('td');
                usuarioRegistro.textContent = row.usuario_registro_nombre || 'N/A';
                tr.appendChild(usuarioRegistro);
                
                tableBody.appendChild(tr);
            });
            
            renderPagination();
        }
        
        // Función para renderizar la paginación
        function renderPagination() {
            pageNumbers.innerHTML = '';
            const totalPages = Math.ceil(filteredData.length / rowsPerPage);
            
            if (totalPages <= 1) {
                prevBtn.style.display = 'none';
                nextBtn.style.display = 'none';
                return;
            }
            
            prevBtn.style.display = 'inline-block';
            nextBtn.style.display = 'inline-block';
            
            // Botón anterior
            prevBtn.disabled = currentPage === 1;
            
            // Números de página
            for (let i = 1; i <= totalPages; i++) {
                const pageBtn = document.createElement('button');
                pageBtn.textContent = i;
                pageBtn.className = i === currentPage ? 'active' : '';
                pageBtn.addEventListener('click', () => {
                    currentPage = i;
                    renderTable();
                });
                pageNumbers.appendChild(pageBtn);
            }
            
            // Botón siguiente
            nextBtn.disabled = currentPage === totalPages;
        }
        
        // Función para buscar en los datos
        function searchData() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            
            if (searchTerm === '') {
                filteredData = [...allData];
            } else {
                filteredData = allData.filter(row => {
                    return (
                        (row.fecha_recepcion && row.fecha_recepcion.toLowerCase().includes(searchTerm)) ||
                        (row.nombre_organizacion && row.nombre_organizacion.toLowerCase().includes(searchTerm)) ||
                        (row.territorio && row.territorio.toLowerCase().includes(searchTerm)) ||
                        (row.nombre && row.nombre.toLowerCase().includes(searchTerm)) ||
                        (row.comuna && row.comuna.toLowerCase().includes(searchTerm)) ||
                        (row.fecha_del_hecho && row.fecha_del_hecho.toLowerCase().includes(searchTerm)) ||
                        (row.hechos && row.hechos.toLowerCase().includes(searchTerm)) ||
                        (row.anexos && row.anexos.toLowerCase().includes(searchTerm)) ||
                        (row.usuario_registro_nombre && row.usuario_registro_nombre.toLowerCase().includes(searchTerm)) // BÚSQUEDA EN NUEVA COLUMNA
                    );
                });
            }
            
            currentPage = 1;
            renderTable();
        }
        
        // Event listeners
        searchInput.addEventListener('keyup', (e) => {
            if (e.key === 'Enter') {
                searchData();
            }
        });
        
        searchBtn.addEventListener('click', searchData);
        
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderTable();
            }
        });
        
        nextBtn.addEventListener('click', () => {
            const totalPages = Math.ceil(filteredData.length / rowsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderTable();
            }
        });
        
        // Inicializar la tabla
        document.addEventListener('DOMContentLoaded', function() {
            totalCount.textContent = allData.length;
            renderTable();
            
            // Añadir funcionalidad para ordenar por columnas
            const headers = document.querySelectorAll('th');
            headers.forEach((header, index) => {
                header.style.cursor = 'pointer';
                header.addEventListener('click', () => {
                    // Alternar entre orden ascendente y descendente
                    const isAscending = header.getAttribute('data-order') === 'asc';
                    header.setAttribute('data-order', isAscending ? 'desc' : 'asc');
                    
                    // Ordenar los datos
                    filteredData.sort((a, b) => {
                        let valueA = Object.values(a)[index];
                        let valueB = Object.values(b)[index];
                        
                        if (valueA === null || valueA === 'N/A') valueA = '';
                        if (valueB === null || valueB === 'N/A') valueB = '';
                        
                        if (isAscending) {
                            return valueA < valueB ? 1 : -1;
                        } else {
                            return valueA > valueB ? 1 : -1;
                        }
                    });
                    
                    // Restablecer a la primera página y renderizar
                    currentPage = 1;
                    renderTable();
                });
            });
        });
    </script>
</body>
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
</html>