<?php
// Configuración de la base de datos
$servername = "localhost";
$username = "root"; // Cambiar según configuración
$password = ""; // Cambiar según configuración
$dbname = "juridico";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Configuración de paginación
$limit = 10; // Número de registros por página
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Configuración de búsqueda
$search = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
}

// Configuración de ordenamiento
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id_remision';
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';

// Consulta base
$sql = "SELECT * FROM tbl_remision";

// Añadir búsqueda si existe
if (!empty($search)) {
    $sql .= " WHERE 
        `Nombre Completo` LIKE '%$search%' OR
        Ocupación LIKE '%$search%' OR
        Dirección LIKE '%$search%' OR
        Barrio LIKE '%$search%' OR
        Comuna LIKE '%$search%' OR
        EPS LIKE '%$search%' OR
        IPS LIKE '%$search%' OR
        Entidad LIKE '%$search%' OR
        Descripción LIKE '%$search%' OR
        `T.P.` LIKE '%$search%' OR
        `Nombre Psicosocial` LIKE '%$search%'";
}

// Añadir ordenamiento
$sql .= " ORDER BY $sort $order";

// Consulta para obtener el total de registros (para paginación)
$result_total = $conn->query($sql);
$total_records = $result_total->num_rows;
$total_pages = ceil($total_records / $limit);

// Añadir límite para paginación
$sql .= " LIMIT $start, $limit";

// Ejecutar consulta
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registros de Remisión - Secretaría de Paz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-bottom: 2px solid #e9ecef;
            margin-bottom: 20px;
        }
        .logo {
            max-height: 80px;
        }
        .table-container {
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        .search-box {
            margin-bottom: 20px;
        }
        .pagination {
            margin-bottom: 0;
        }
        .table th {
            cursor: pointer;
            position: relative;
        }
        .table th:hover {
            background-color: #f1f1f1;
        }
        .sort-icon {
            margin-left: 5px;
            font-size: 12px;
        }
        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .stats-box {
            background-color: #e9ecef;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid mt-4">
        <div class="header text-center">
            <img src="LOGO_SPCC.jpg" alt="Logo Secretaría de Paz y Cultura Ciudadana" class="logo mb-3">
            <h1>Secretaría de Paz y Cultura Ciudadana</h1>
            <h2>Registros de Remisión</h2>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="stats-box">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card text-white bg-primary mb-3">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Total Registros</h5>
                                    <p class="card-text display-6"><?php echo $total_records; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-white bg-success mb-3">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Página Actual</h5>
                                    <p class="card-text display-6"><?php echo $page; ?> de <?php echo $total_pages; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-white bg-info mb-3">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Registros por Página</h5>
                                    <p class="card-text display-6"><?php echo $limit; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-container">
                    <!-- Barra de búsqueda -->
                    <div class="row search-box">
                        <div class="col-md-6">
                            <form method="GET" action="">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Buscar registros..." name="search" value="<?php echo htmlspecialchars($search); ?>">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search"></i> Buscar
                                    </button>
                                    <?php if (!empty($search)): ?>
                                    <a href="?" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Limpiar
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="formulario_remision.php" class="btn btn-success">
                                <i class="fas fa-plus"></i> Nueva Remisión
                            </a>
                        </div>
                    </div>

                    <!-- Tabla de registros -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th onclick="sortTable('id_remision')">
                                        ID 
                                        <?php if ($sort == 'id_remision'): ?>
                                        <i class="fas fa-sort-<?php echo ($order == 'ASC') ? 'up' : 'down'; ?> sort-icon"></i>
                                        <?php endif; ?>
                                    </th>
                                    <th onclick="sortTable('Fecha')">
                                        Fecha 
                                        <?php if ($sort == 'Fecha'): ?>
                                        <i class="fas fa-sort-<?php echo ($order == 'ASC') ? 'up' : 'down'; ?> sort-icon"></i>
                                        <?php endif; ?>
                                    </th>
                                    <th onclick="sortTable('Nombre Completo')">
                                        Nombre Completo 
                                        <?php if ($sort == 'Nombre Completo'): ?>
                                        <i class="fas fa-sort-<?php echo ($order == 'ASC') ? 'up' : 'down'; ?> sort-icon"></i>
                                        <?php endif; ?>
                                    </th>
                                    <th>Edad</th>
                                    <th>Identificación</th>
                                    <th>Entidad</th>
                                    <th>EPS</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['id_remision']; ?></td>
                                        <td><?php echo $row['Fecha']; ?></td>
                                        <td><?php echo $row['Nombre Completo']; ?></td>
                                        <td><?php echo $row['Edad']; ?></td>
                                        <td><?php echo $row['Número Identificación']; ?></td>
                                        <td><?php echo $row['Entidad']; ?></td>
                                        <td><?php echo $row['EPS']; ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#viewModal" onclick="viewRecord(<?php echo $row['id_remision']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a href="editar_remision.php?id=<?php echo $row['id_remision']; ?>" class="btn btn-warning btn-action">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger btn-action" data-bs-toggle="modal" data-bs-target="#deleteModal" onclick="setDeleteId(<?php echo $row['id_remision']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No se encontraron registros</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <?php if ($total_pages > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>">Anterior</a>
                            </li>
                            
                            <?php 
                            // Mostrar números de página
                            $start_page = max(1, $page - 2);
                            $end_page = min($total_pages, $start_page + 4);
                            
                            if ($end_page - $start_page < 4) {
                                $start_page = max(1, $end_page - 4);
                            }
                            
                            for ($i = $start_page; $i <= $end_page; $i++): 
                            ?>
                                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>">Siguiente</a>
                            </li>
                        </ul>
                    </nav>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para ver detalles -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">Detalles del Registro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="viewModalBody">
                    <!-- Los detalles se cargarán aquí mediante JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para eliminar -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ¿Está seguro de que desea eliminar este registro? Esta acción no se puede deshacer.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form id="deleteForm" method="POST" action="eliminar_remision.php">
                        <input type="hidden" name="id" id="deleteId">
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para ordenar la tabla
        function sortTable(column) {
            let currentOrder = '<?php echo $order; ?>';
            let newOrder = currentOrder === 'ASC' ? 'DESC' : 'ASC';
            window.location.href = `?sort=${column}&order=${newOrder}&search=<?php echo $search; ?>`;
        }

        // Función para ver detalles del registro
        function viewRecord(id) {
            fetch(`obtener_remision.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('viewModalBody').innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>ID:</strong> ${data.id_remision}</p>
                                <p><strong>Fecha:</strong> ${data.Fecha}</p>
                                <p><strong>Nombre Completo:</strong> ${data['Nombre Completo']}</p>
                                <p><strong>Edad:</strong> ${data.Edad}</p>
                                <p><strong>Fecha de Nacimiento:</strong> ${data['Fecha Nacimiento']}</p>
                                <p><strong>Ocupación:</strong> ${data.Ocupación}</p>
                                <p><strong>Identificación:</strong> ${data['Número Identificación']}</p>
                                <p><strong>Sexo:</strong> ${data.Sexo}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Dirección:</strong> ${data.Dirección}</p>
                                <p><strong>Barrio:</strong> ${data.Barrio}</p>
                                <p><strong>Comuna:</strong> ${data.Comuna}</p>
                                <p><strong>Teléfono:</strong> ${data['Teléfono Contacto']}</p>
                                <p><strong>Afiliación Salud:</strong> ${data['Afiliación Salud']}</p>
                                <p><strong>EPS:</strong> ${data.EPS}</p>
                                <p><strong>IPS:</strong> ${data.IPS}</p>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p><strong>Entidad:</strong> ${data.Entidad}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Orientación Psicosocial:</strong> ${data['Orientación Psicosocial']}</p>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <p><strong>Descripción:</strong></p>
                                <div class="border p-2">${data.Descripción}</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <p><strong>Compromiso:</strong></p>
                                <div class="border p-2">${data.Compromiso}</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p><strong>T.P.:</strong> ${data['T.P.']}</p>
                                <p><strong>Nombre Psicosocial:</strong> ${data['Nombre Psicosocial']}</p>
                            </div>
                            <div class="col-md-6">
                                ${data['Firma Psicosocial'] ? `<p><strong>Firma Psicosocial:</strong></p><img src="${data['Firma Psicosocial']}" style="max-width: 200px; max-height: 100px; border: 1px solid #ddd;">` : ''}
                            </div>
                        </div>
                    `;
                })
                .catch(error => {
                    document.getElementById('viewModalBody').innerHTML = '<p>Error al cargar los detalles del registro.</p>';
                });
        }

        // Función para establecer el ID a eliminar
        function setDeleteId(id) {
            document.getElementById('deleteId').value = id;
        }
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

<?php
// Cerrar conexión
$conn->close();
?>