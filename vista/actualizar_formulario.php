<?php
$conexion = new mysqli("localhost", "root", "", "juridico");

$id = $_POST['id_formulario'];
$nombre = $_POST['nombre'];
$nombre_organizacion = $_POST['nombre_organizacion'];
$territorio = $_POST['territorio'];
$numero_identificacion = $_POST['numero_identificacion'];

$sql = "UPDATE formulario SET 
    nombre = '$nombre',
    nombre_organizacion = '$nombre_organizacion',
    territorio = '$territorio',
    numero_identificacion = $numero_identificacion
    WHERE id_formulario = $id";

$conexion->query($sql);

// Mostrar el registro actualizado
$resultado = $conexion->query("SELECT * FROM formulario WHERE id_formulario = $id");
$dato = $resultado->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Actualizado</title>
    <style>
        body { font-family: Arial; background-color: #e6f0ff; padding: 20px; }
        table { width: 80%; margin: auto; border-collapse: collapse; }
        th, td { border: 1px solid #3399ff; padding: 10px; text-align: left; }
        th { background-color: #0073e6; color: white; }
        td { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <h2 align="center">Registro Actualizado</h2>
    <table>
        <tr><th>ID</th><th>Nombre</th><th>Organización</th><th>Territorio</th><th>Identificación</th></tr>
        <tr>
            <td><?= $dato['id_formulario'] ?></td>
            <td><?= $dato['nombre'] ?></td>
            <td><?= $dato['nombre_organizacion'] ?></td>
            <td><?= $dato['territorio'] ?></td>
            <td><?= $dato['numero_identificacion'] ?></td>
        </tr>
    </table>
</body>
</html>