<?php
// Configuración de la conexión a la base de datos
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

// Inicializar variables
$resultados = array();
$busqueda = "";

// Procesar búsqueda si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['buscar'])) {
    $busqueda = trim($_POST['busqueda']);
    
    if (!empty($busqueda)) {
        // Preparar la consulta SQL con protección contra inyecciones
        $sql = "SELECT fecha_recepcion, nombre_organizacion, territorio, nombre, comuna, fecha_del_hecho, hechos, anexos 
                FROM formulario 
                WHERE numero_identificacion LIKE ? OR nombre LIKE ? OR nombre_organizacion LIKE ? 
                ORDER BY fecha_recepcion DESC";
        
        $stmt = $conn->prepare($sql);
        $param = "%" . $busqueda . "%";
        $stmt->bind_param("sss", $param, $param, $param);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $resultados[] = $row;
            }
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Registros Ruta de Atencion Vulneraciones de DDHH  </title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 20px;
            padding-bottom: 50px;
        }
        .search-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 25px;
            margin-bottom: 30px;
        }
        .results-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 25px;
        }
        .table th {
            background-color: #2c3e50;
            color: white;
        }
        .btn-anexo {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .btn-anexo:hover {
            background-color: #2980b9;
        }
        .no-results {
            text-align: center;
            padding: 30px;
            color: #7f8c8d;
        }
        .search-icon {
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">Buscador de Registros Ruta de Atencion Vulneraciones de DDHH </h1>
        
        <!-- Formulario de búsqueda -->
        <div class="search-container">
            <form method="post" action="">
                <div class="input-group mb-3">
                    <span class="input-group-text search-icon"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" name="busqueda" placeholder="Buscar por número de identificación, nombre o nombre de organización" value="<?php echo htmlspecialchars($busqueda); ?>">
                    <button class="btn btn-primary" type="submit" name="buscar">Buscar</button>
                </div>
            </form>
        </div>
        
        <!-- Resultados de la búsqueda -->
        <div class="results-container">
            <?php if (!empty($resultados)): ?>
                <h3 class="mb-4">Resultados de la búsqueda: <span class="text-primary">"<?php echo htmlspecialchars($busqueda); ?>"</span></h3>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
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
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultados as $fila): ?>
                            <tr>
                                <td><?php echo !empty($fila['fecha_recepcion']) ? $fila['fecha_recepcion'] : 'N/A'; ?></td>
                                <td><?php echo !empty($fila['nombre_organizacion']) ? $fila['nombre_organizacion'] : 'N/A'; ?></td>
                                <td><?php echo !empty($fila['territorio']) ? $fila['territorio'] : 'N/A'; ?></td>
                                <td><?php echo !empty($fila['nombre']) ? $fila['nombre'] : 'N/A'; ?></td>
                                <td><?php echo !empty($fila['comuna']) ? $fila['comuna'] : 'N/A'; ?></td>
                                <td><?php echo !empty($fila['fecha_del_hecho']) ? $fila['fecha_del_hecho'] : 'N/A'; ?></td>
                                <td>
                                    <?php 
                                    if (!empty($fila['hechos'])) {
                                        $hechos = $fila['hechos'];
                                        if (strlen($hechos) > 100) {
                                            echo '<span class="short-text">' . substr($hechos, 0, 100) . '...</span>';
                                            echo '<span class="full-text" style="display:none;">' . $hechos . '</span>';
                                            echo ' <a href="#" class="see-more-link">Ver más</a>';
                                        } else {
                                            echo $hechos;
                                        }
                                    } else {
                                        echo 'N/A';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if (!empty($fila['anexos']) && $fila['anexos'] != 'sin carpeta'): ?>
                                        <button class="btn-anexo" onclick="window.open('<?php echo $fila['anexos']; ?>', '_blank')">
                                            <i class="fas fa-external-link-alt"></i> Ver Anexo
                                        </button>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                <div class="no-results">
                    <i class="fas fa-search fa-3x mb-3"></i>
                    <h4>No se encontraron resultados para: "<?php echo htmlspecialchars($busqueda); ?>"</h4>
                    <p>Intente con otros términos de búsqueda.</p>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-info-circle fa-3x mb-3"></i>
                    <h4>Realice una búsqueda para ver los resultados</h4>
                    <p>Puede buscar por número de identificación, nombre o nombre de organización.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para mostrar/ocultar texto completo de los hechos
        document.addEventListener('DOMContentLoaded', function() {
            const seeMoreLinks = document.querySelectorAll('.see-more-link');
            
            seeMoreLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const shortText = this.previousElementSibling.previousElementSibling;
                    const fullText = this.previousElementSibling;
                    
                    if (shortText.style.display === 'none') {
                        shortText.style.display = 'inline';
                        fullText.style.display = 'none';
                        this.textContent = 'Ver más';
                    } else {
                        shortText.style.display = 'none';
                        fullText.style.display = 'inline';
                        this.textContent = 'Ver menos';
                    }
                });
            });
        });
    </script>
</body>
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
</html>