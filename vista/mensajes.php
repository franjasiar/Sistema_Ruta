<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Formulario</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }
        th {
            background-color: #ccc;
            padding: 8px;
            border: 1px solid #888;
            text-align: left;
        }
        td {
            padding: 8px;
            border: 1px solid #ccc;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .btn {
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .editar {
            background-color: #4CAF50;
            color: white;
        }
        .eliminar {
            background-color: #f44336;
            color: white;
        }
    </style>
</head>
<body>

<h3>Mensajes</h3>


            <li class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>

<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "juridico";

$conn = new mysqli($host, $usuario, $contrasena, $base_datos);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$sql = "SELECT `Nombre de Contacto`, `Correo Electrónico`, `Asunto`, `Mensaje`, `id_contacto` FROM tbl_contacto";
$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>Nombre de Contacto</th>
            <th>Correo Electrónico</th>
            <th>Asunto</th>
            <th>Mensaje</th>
            <th>id_contacto</th>
            <th>Acciones</th>
          </tr>";

    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($fila["Nombre de Contacto"]) . "</td>";
        echo "<td>" . htmlspecialchars($fila["Correo Electrónico"]) . "</td>";
        echo "<td>" . htmlspecialchars($fila["Asunto"]) . "</td>";
        echo "<td>" . htmlspecialchars($fila["Mensaje"]) . "</td>";
        echo "<td>" . htmlspecialchars($fila["id_contacto"]) . "</td>";
         echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No se encontraron registros.";
}

$conn->close();
?>

</body>
</html>
