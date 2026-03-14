<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "juridico");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Inicializar variables
$resultado = null;
$busqueda = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $busqueda = $conexion->real_escape_string($_POST["busqueda"]);

    // Consulta SQL
    $sql = "SELECT fecha_recepcion, nombre_organizacion, nombre, genero, territorio, fecha_del_hecho, hechos, medio_usado, materializacion, orientacion_psicosocial, anexos
            FROM formulario
            WHERE numero_identificacion LIKE '%$busqueda%' 
               OR nombre LIKE '%$busqueda%' 
               OR nombre_organizacion LIKE '%$busqueda%'";

    $resultado = $conexion->query($sql);
}





// Eliminar archivos temporales anteriores (más antiguos de 30 minutos)
$directorio = "archivos_temporales";
$tiempo_actual = time();

if (is_dir($directorio)) {
    foreach (glob("$directorio/*") as $archivo) {
        if (is_file($archivo) && ($tiempo_actual - filemtime($archivo)) > 1800) {
            unlink($archivo); // Eliminar archivos viejos (30 minutos = 1800 segundos)
        }
    }
} else {
    mkdir($directorio, 0777, true); // Crear el directorio si no existe
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscador BD Sistema de Información</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .tabla-resultados {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .tabla-resultados th, .tabla-resultados td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }
        .tabla-resultados th {
            background-color:rgb(83, 141, 221);
        }
        .formulario {
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

            <li class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>
              <br>
<h2>Buscador BD Sistema de Información</h2>






<form method="POST" class="formulario">
    <label for="busqueda">Buscar por número de identificación, nombre o nombre de organización:</label>
    <input class="form-control me-5" type="search" name="busqueda" id="busqueda" value="<?= htmlspecialchars($busqueda) ?>" required>
    <input class="btn btn-primary" type="submit" value="Buscar">
</form>

<?php if ($resultado && $resultado->num_rows > 0): ?>
    <table class="tabla-resultados">
        <thead>
            <tr>
                <th>Fecha Recepción</th>
                <th>Organización</th>
                <th>Nombre</th>
                <th>Género</th>
                <th>Territorio</th>
                <th>Fecha del Hecho</th>
                <th>Hechos</th>
                <th>Medio Usado</th>
                <th>Materialización</th>
                <th>Orientación Psicosocial</th>
                <th>Anexos</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $fila["fecha_recepcion"] ?></td>
                    <td><?= htmlspecialchars($fila["nombre_organizacion"]) ?></td>
                    <td><?= htmlspecialchars($fila["nombre"]) ?></td>
                    <td><?= htmlspecialchars($fila["genero"]) ?></td>
                    <td><?= htmlspecialchars($fila["territorio"]) ?></td>
                    <td><?= $fila["fecha_del_hecho"] ?></td>
                    <td><?= htmlspecialchars($fila["hechos"]) ?></td>
                    <td><?= htmlspecialchars($fila["medio_usado"]) ?></td>
                    <td><?= htmlspecialchars($fila["materializacion"]) ?></td>
                    <td><?= htmlspecialchars($fila["orientacion_psicosocial"]) ?></td>
                    <td>
                        <?php
                        // Mostrar enlace de descarga si existen datos en anexos
                        if (!empty($fila["anexos"])) {
                            $nombreArchivo = "anexo_" . uniqid() . ".bin";
                            $ruta = "archivos_temporales/" . $nombreArchivo;
                            file_put_contents($ruta, $fila["anexos"]);
                            echo "<a href='$ruta' download>Descargar</a>";
                        } else {
                            echo "Sin archivo";
                        }
                        ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php elseif ($resultado): ?>
    <p>No se encontraron resultados.</p>
<?php endif; ?>

</body>
</html