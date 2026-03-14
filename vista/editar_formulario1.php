<?php
// Configuración de la conexión a la base de datos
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

// Variables para mensajes
$mensaje = "";
$tipo_mensaje = "";

// Procesar búsqueda
if (isset($_POST['buscar'])) {
    $campo_busqueda = $_POST['campo_busqueda'];
    $valor_busqueda = $_POST['valor_busqueda'];
    
    // Construir consulta según el campo seleccionado
    switch($campo_busqueda) {
        case 'nombre_organizacion':
            $sql = "SELECT * FROM formulario WHERE nombre_organizacion LIKE ?";
            break;
        case 'nit':
            $sql = "SELECT * FROM formulario WHERE nit LIKE ?";
            break;
        case 'nombre':
            $sql = "SELECT * FROM formulario WHERE nombre LIKE ?";
            break;
        case 'numero_identificacion':
            $sql = "SELECT * FROM formulario WHERE numero_identificacion LIKE ?";
            break;
        default:
            $sql = "SELECT * FROM formulario WHERE nombre LIKE ?";
    }
    
    $stmt = $conn->prepare($sql);
    $valor_like = "%" . $valor_busqueda . "%";
    $stmt->bind_param("s", $valor_like);
    $stmt->execute();
    $resultados = $stmt->get_result();
}

// Procesar actualización
if (isset($_POST['actualizar'])) {
    $id_formulario = $_POST['id_formulario'];
    
    // Recoger todos los campos del formulario
    $campos = array();
    foreach ($_POST as $key => $value) {
        if ($key != 'actualizar' && $key != 'id_formulario') {
            $campos[$key] = $value;
        }
    }
    
    // Construir consulta de actualización dinámica
    $sql = "UPDATE formulario SET ";
    $tipos = "";
    $valores = array();
    
    foreach ($campos as $campo => $valor) {
        $sql .= "$campo = ?, ";
        $tipos .= "s"; // Todos los campos son strings
        $valores[] = $valor;
    }
    
    $sql = rtrim($sql, ", ") . " WHERE id_formulario = ?";
    $tipos .= "i"; // id_formulario es integer
    $valores[] = $id_formulario;
    
    // Preparar y ejecutar la consulta
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($tipos, ...$valores);
    
    if ($stmt->execute()) {
        $mensaje = "Registro actualizado correctamente.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "Error al actualizar el registro: " . $conn->error;
        $tipo_mensaje = "danger";
    }
}

// Obtener estructura de la tabla para mostrar campos editables
$sql_campos = "DESCRIBE formulario";
$result_campos = $conn->query($sql_campos);
$campos_tabla = array();
while ($row = $result_campos->fetch_assoc()) {
    $campos_tabla[] = $row['Field'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Actualización - Base de Datos Jurídica</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .card {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            border-radius: 0.75rem;
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.075);
        }
        .search-section {
            background-color: #f8f9fa;
            border-radius: 0.75rem;
            padding: 1.5rem;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h2 class="h4 mb-0"><i class="fas fa-database me-2"></i>Sistema de Actualización de Registros</h2>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($mensaje)): ?>
                            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
                                <?php echo $mensaje; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Formulario de búsqueda -->
                        <div class="search-section mb-4">
                            <h4 class="mb-3"><i class="fas fa-search me-2"></i>Buscar Registros</h4>
                            <form method="POST" class="row g-3">
                                <div class="col-md-4">
                                    <label for="campo_busqueda" class="form-label">Campo de búsqueda</label>
                                    <select class="form-select" id="campo_busqueda" name="campo_busqueda" required>
                                        <option value="nombre_organizacion">Nombre Organización</option>
                                        <option value="nit">NIT</option>
                                        <option value="nombre">Nombre</option>
                                        <option value="numero_identificacion">Número Identificación</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="valor_busqueda" class="form-label">Valor a buscar</label>
                                    <input type="text" class="form-control" id="valor_busqueda" name="valor_busqueda" required>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" name="buscar" class="btn btn-primary w-100">
                                        <i class="fas fa-search me-1"></i> Buscar
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Resultados de búsqueda -->
                        <?php if (isset($resultados) && $resultados->num_rows > 0): ?>
                            <div class="table-responsive">
                                <h4 class="mb-3"><i class="fas fa-list me-2"></i>Resultados de la Búsqueda</h4>
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Organización</th>
                                            <th>NIT</th>
                                            <th>Identificación</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($fila = $resultados->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $fila['id_formulario']; ?></td>
                                                <td><?php echo $fila['nombre']; ?></td>
                                                <td><?php echo $fila['nombre_organizacion']; ?></td>
                                                <td><?php echo $fila['nit']; ?></td>
                                                <td><?php echo $fila['numero_identificacion']; ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo $fila['id_formulario']; ?>">
                                                        <i class="fas fa-edit me-1"></i> Editar
                                                    </button>
                                                </td>
                                            </tr>
                                            
                                            <!-- Modal de edición -->
                                            <div class="modal fade" id="modalEditar<?php echo $fila['id_formulario']; ?>" tabindex="-1" aria-labelledby="modalEditarLabel<?php echo $fila['id_formulario']; ?>" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title" id="modalEditarLabel<?php echo $fila['id_formulario']; ?>">
                                                                <i class="fas fa-edit me-2"></i>Editar Registro #<?php echo $fila['id_formulario']; ?>
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form method="POST">
                                                            <div class="modal-body">
                                                                <input type="hidden" name="id_formulario" value="<?php echo $fila['id_formulario']; ?>">
                                                                
                                                                <div class="row">
                                                                    <?php 
                                                                    // Mostrar campos editables (excluyendo id_formulario)
                                                                    foreach ($campos_tabla as $campo): 
                                                                        if ($campo != 'id_formulario'):
                                                                    ?>
                                                                        <div class="col-md-6 mb-3">
                                                                            <label for="<?php echo $campo . '_' . $fila['id_formulario']; ?>" class="form-label"><?php echo ucfirst(str_replace('_', ' ', $campo)); ?></label>
                                                                            <input type="text" class="form-control" 
                                                                                   id="<?php echo $campo . '_' . $fila['id_formulario']; ?>" 
                                                                                   name="<?php echo $campo; ?>" 
                                                                                   value="<?php echo htmlspecialchars($fila[$campo] ?? ''); ?>">
                                                                        </div>
                                                                    <?php 
                                                                        endif;
                                                                    endforeach; 
                                                                    ?>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                                <button type="submit" name="actualizar" class="btn btn-primary">
                                                                    <i class="fas fa-save me-1"></i> Guardar Cambios
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php elseif (isset($resultados) && $resultados->num_rows == 0): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>No se encontraron registros que coincidan con la búsqueda.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<center>
                <li 
                class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>
               
              </center>





<?php
// Cerrar conexión
$conn->close();
?>