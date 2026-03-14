<?php
$conexion = new mysqli("localhost", "root", "", "juridico");
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$consulta = "SELECT * FROM tbl_seguimiento";
$filtro = "";

if (isset($_GET['codigo_caso']) && $_GET['codigo_caso'] !== "") {
    $codigo = $conexion->real_escape_string($_GET['codigo_caso']);
    $consulta .= " WHERE `Código Caso` = '$codigo'";
    $filtro = $codigo;
}

$resultado = $conexion->query($consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta Seguimiento</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h2 {
            color: navy;
        }
        form {
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #f0f8ff;
        }
        th, td {
            border: 1px solid #4682b4;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4682b4;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #e6f0fa;
        }
        .center {
            text-align: center;
        }
        input[type="text"] {
            padding: 6px;
            width: 200px;
        }
        input[type="submit"] {
            padding: 6px 12px;
            background-color: #4682b4;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #315f7d;
        }
    </style>
</head>
<body>

<h2 class="center">Consulta de Seguimientos</h2>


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
              

<form method="get" class="center">
    <label for="codigo_caso">Buscar por Código Caso:</label>
    <input type="text" name="codigo_caso" id="codigo_caso" value="<?= htmlspecialchars($filtro) ?>">
    <input type="submit" value="Buscar">
</form>

<table>
    <tr>
        <th>Código Caso</th>
        <th>Fecha del Seguimiento</th>
        <th>Tipo de Seguimiento</th>
        <th>Acción Desarrollada</th>
        <th>Objetivo del Seguimiento</th>
        <th>Medio de Atención</th>
        <th>Entidad</th>
        <th>Profesional</th>
        <th>Profesión</th>
        <th>Tarjeta Profesional</th>
        <th>Proyecto</th>
        <th>Organismo</th>
        <th>Hora Inicio</th>
        <th>Hora Cierre</th>
        <th>Observaciones</th>
        <th>Tareas y Compromisos</th>
    </tr>

    <?php if ($resultado && $resultado->num_rows > 0): ?>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($fila["Código Caso"]) ?></td>
                <td><?= htmlspecialchars($fila["Fecha del Seguimiento"]) ?></td>
                <td><?= htmlspecialchars($fila["Tipo de Seguimiento"]) ?></td>
                <td><?= htmlspecialchars($fila["Acción Desarrollada"]) ?></td>
                <td><?= htmlspecialchars($fila["Objetivo del Seguimiento"]) ?></td>
                <td><?= htmlspecialchars($fila["Medio de Atención"]) ?></td>
                <td><?= htmlspecialchars($fila["Entidad"]) ?></td>
                <td><?= htmlspecialchars($fila["Profesional que hace seguimiento"]) ?></td>
                <td><?= htmlspecialchars($fila["Profesión"]) ?></td>
                <td><?= htmlspecialchars($fila["Número de Tarjeta Profesional"]) ?></td>
                <td><?= htmlspecialchars($fila["Proyecto"]) ?></td>
                <td><?= htmlspecialchars($fila["Organismo"]) ?></td>
                <td><?= htmlspecialchars($fila["Hora Inicio"]) ?></td>
                <td><?= htmlspecialchars($fila["Hora Cierre"]) ?></td>
                <td><?= htmlspecialchars($fila["Observaciones"]) ?></td>
                <td><?= htmlspecialchars($fila["Tareas y Compromisos"]) ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="16" class="center">No se encontraron resultados.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>

<?php
$conexion->close();
?>
