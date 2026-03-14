<?php
session_start();

// Redirigir a login si no hay sesión activa
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../index.php");
    exit();
}

// Verificar si el usuario tiene rol de administrador
$es_administrador = ($_SESSION['rol'] === 'Administrador');

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "juridico";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$limit = 10; 
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$search = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
}

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'Id_Registro';
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';

$sql = "SELECT * FROM tbl_registro";

// Añadir búsqueda si existe
if (!empty($search)) {
    $sql .= " WHERE 
        `Nombre Usuario` LIKE '%$search%' OR
        `Correo Electrónico` LIKE '%$search%' OR
        Rol LIKE '%$search%'";
}

// Añadir ordenamiento
$sql .= " ORDER BY $sort $order";

$result_total = $conn->query($sql);
$total_records = $result_total->num_rows;
$total_pages = ceil($total_records / $limit);

$sql .= " LIMIT $start, $limit";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Sistema de Información Ruta de Atencion, Prevencion y Proteccion de DDHH</title>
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
        .role-admin {
            background-color: #dc3545;
            color: white;
        }
        .role-user {
            background-color: #28a745;
            color: white;
        }
        .role-juridico {
            background-color: #007bff;
            color: white;
        }
        .role-psicosocial {
            background-color: #6f42c1;
            color: white;
        }
        .role-administrador {
            background-color: #fd7e14;
            color: white;
        }
        .user-info {
            background-color: #e7f3ff;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 4px solid #007bff;
        }
        .disabled-action {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .logout-btn {
            margin-left: 10px;
        }
        .btn-monitoreo {
            background: linear-gradient(45deg, #17a2b8, #138496);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-monitoreo:hover {
            background: linear-gradient(45deg, #138496, #117a8b);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            color: white;
        }
        .admin-buttons {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container-fluid mt-4">
        <div class="header text-center">
            <img src="LOGO_SPCC.jpg" alt="Logo Secretaría de Paz y Cultura Ciudadana" class="logo mb-3">
            <h1>Secretaría de Paz y Cultura Ciudadana - Sistema de Información Ruta de Atencion, Prevencion y Proteccion de DDHH</h1>
            <h2>Gestión de Usuarios</h2>
        </div>

        <!-- Información del usuario logueado -->
        <div class="user-info">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <strong>Usuario:</strong> <?php echo $_SESSION['nombre_usuario']; ?>
                    <span class="badge bg-primary ms-2">Conectado</span>
                </div>
                <div class="col-md-6 text-end">
                    <strong>Rol:</strong> 
                    <span class="badge rounded-pill <?php echo ($_SESSION['rol'] === 'Administrador') ? 'role-administrador' : 'role-user'; ?>">
                        <?php echo $_SESSION['rol']; ?>
                    </span>
                    <?php if ($es_administrador): ?>
                        <span class="badge bg-success ms-2">Permisos de Administrador</span>
                    <?php else: ?>
                        <span class="badge bg-secondary ms-2">Solo Lectura</span>
                    <?php endif; ?>
                    <a href="../index.php" class="btn btn-sm btn-outline-danger logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>

        <!-- Botones especiales para administradores -->
        <?php if ($es_administrador): ?>
        <div class="admin-buttons">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex gap-2">
                        <a href="logs.php" class="btn btn-monitoreo">
                            <i class="fas fa-chart-line me-2"></i> Monitoreo de Sesiones
                        </a>
                        <a href="../registrar_usuario.php" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i> Nuevo Usuario
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-12">
                <div class="stats-box">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card text-white bg-primary mb-3">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Total Usuarios</h5>
                                    <p class="card-text display-6"><?php echo $total_records; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-success mb-3">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Página Actual</h5>
                                    <p class="card-text display-6"><?php echo $page; ?> de <?php echo $total_pages; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-info mb-3">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Usuarios por Página</h5>
                                    <p class="card-text display-6"><?php echo $limit; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white <?php echo $es_administrador ? 'bg-warning' : 'bg-secondary'; ?> mb-3">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Permisos</h5>
                                    <p class="card-text">
                                        <?php echo $es_administrador ? 'Administrador' : 'Solo Lectura'; ?>
                                    </p>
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
                                    <input type="text" class="form-control" placeholder="Buscar usuarios..." name="search" value="<?php echo htmlspecialchars($search); ?>">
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
                            <?php if ($es_administrador): ?>
                            <!-- El botón de nuevo usuario ahora está en la sección de admin-buttons -->
                            <?php else: ?>
                            <button class="btn btn-success disabled" title="Solo los administradores pueden crear usuarios">
                                <i class="fas fa-plus"></i> Nuevo Usuario
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Tabla de usuarios -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th onclick="sortTable('Id_Registro')">
                                        ID 
                                        <?php if ($sort == 'Id_Registro'): ?>
                                        <i class="fas fa-sort-<?php echo ($order == 'ASC') ? 'up' : 'down'; ?> sort-icon"></i>
                                        <?php endif; ?>
                                    </th>
                                    <th onclick="sortTable('Nombre Usuario')">
                                        Nombre Usuario 
                                        <?php if ($sort == 'Nombre Usuario'): ?>
                                        <i class="fas fa-sort-<?php echo ($order == 'ASC') ? 'up' : 'down'; ?> sort-icon"></i>
                                        <?php endif; ?>
                                    </th>
                                    <th onclick="sortTable('Correo Electrónico')">
                                        Correo Electrónico 
                                        <?php if ($sort == 'Correo Electrónico'): ?>
                                        <i class="fas fa-sort-<?php echo ($order == 'ASC') ? 'up' : 'down'; ?> sort-icon"></i>
                                        <?php endif; ?>
                                    </th>
                                    <th onclick="sortTable('Rol')">
                                        Rol 
                                        <?php if ($sort == 'Rol'): ?>
                                        <i class="fas fa-sort-<?php echo ($order == 'ASC') ? 'up' : 'down'; ?> sort-icon"></i>
                                        <?php endif; ?>
                                    </th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['Id_Registro']; ?></td>
                                        <td><?php echo $row['Nombre Usuario']; ?></td>
                                        <td><?php echo $row['Correo Electrónico']; ?></td>
                                        <td>
                                            <?php 
                                            $role_class = '';
                                            switch(strtoupper($row['Rol'])) {
                                                case 'ADMINISTRADOR':
                                                    $role_class = 'role-administrador';
                                                    break;
                                                case 'JURÍDICO':
                                                case 'JURIDICO':
                                                    $role_class = 'role-juridico';
                                                    break;
                                                case 'PSICOSOCIAL':
                                                    $role_class = 'role-psicosocial';
                                                    break;
                                                default:
                                                    $role_class = 'role-user';
                                            }
                                            ?>
                                            <span class="badge rounded-pill <?php echo $role_class; ?>">
                                                <?php echo $row['Rol']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#viewModal" onclick="viewRecord(<?php echo $row['Id_Registro']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                                <?php if ($es_administrador): ?>
                                                <a href="editar_usuario.php?id=<?php echo $row['Id_Registro']; ?>" class="btn btn-warning btn-action">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <button type="button" class="btn btn-danger btn-action" data-bs-toggle="modal" data-bs-target="#deleteModal" onclick="setDeleteId(<?php echo $row['Id_Registro']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                <?php else: ?>
                                                <button type="button" class="btn btn-warning btn-action disabled-action" title="Solo los administradores pueden editar">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-action disabled-action" title="Solo los administradores pueden eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No se encontraron usuarios</td>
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
                    <h5 class="modal-title" id="viewModalLabel">Detalles del Usuario</h5>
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

    <!-- Modal para eliminar (solo visible para administradores) -->
    <?php if ($es_administrador): ?>
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ¿Está seguro de que desea eliminar este usuario? Esta acción no se puede deshacer.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form id="deleteForm" method="POST" action="eliminar_usuarios.php">
                        <input type="hidden" name="id" id="deleteId">
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para ordenar la tabla
        function sortTable(column) {
            let currentOrder = '<?php echo $order; ?>';
            let newOrder = currentOrder === 'ASC' ? 'DESC' : 'ASC';
            window.location.href = `?sort=${column}&order=${newOrder}&search=<?php echo $search; ?>`;
        }

        // Función para ver detalles del usuario
        function viewRecord(id) {
            fetch(`obtener_usuarios.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('viewModalBody').innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>ID:</strong> ${data.Id_Registro}</p>
                                <p><strong>Nombre:</strong> ${data['Nombre Usuario']}</p>
                                <p><strong>Correo Electrónico:</strong> ${data['Correo Electrónico']}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Rol:</strong> 
                                    <span class="badge rounded-pill ${getRoleClass(data.Rol)}">
                                        ${data.Rol}
                                    </span>
                                </p>
                            </div>
                        </div>
                    `;
                })
                .catch(error => {
                    document.getElementById('viewModalBody').innerHTML = '<p>Error al cargar los detalles del usuario.</p>';
                });
        }

        // Función para obtener clase CSS según el rol
        function getRoleClass(role) {
            switch(role.toUpperCase()) {
                case 'ADMINISTRADOR':
                    return 'role-administrador';
                case 'JURÍDICO':
                case 'JURIDICO':
                    return 'role-juridico';
                case 'PSICOSOCIAL':
                    return 'role-psicosocial';
                default:
                    return 'role-user';
            }
        }

        // Función para establecer el ID a eliminar (solo para administradores)
        function setDeleteId(id) {
            <?php if ($es_administrador): ?>
            document.getElementById('deleteId').value = id;
            <?php else: ?>
            alert('No tienes permisos para eliminar usuarios. Contacta al administrador.');
            <?php endif; ?>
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