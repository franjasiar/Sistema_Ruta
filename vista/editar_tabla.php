<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "juridico";
$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Si el formulario fue enviado
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST['nombre'];
        $sexo = $_POST['sexo'];
        $comuna = $_POST['comuna'];
        $genero = $_POST['genero'];
        $grupo_etnico = $_POST['grupo_etnico'];
        $fecha_del_hecho = $_POST['fecha_del_hecho'];
        $hechos = $_POST['hechos'];

        $sql = "UPDATE formulario SET 
                    nombre=?, sexo=?, comuna=?, genero=?, grupo_etnico=?, fecha_del_hecho=?, hechos=?
                WHERE id_formulario=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $nombre, $sexo, $comuna, $genero, $grupo_etnico, $fecha_del_hecho, $hechos, $id);
        $stmt->execute();

        echo "Registro actualizado correctamente. <a href='consulta_formulario.php'>Volver</a>";
        $stmt->close();
        $conn->close();
        exit;
    } else {
        // Mostrar los datos actuales
        $sql = "SELECT * FROM formulario WHERE id_formulario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = $resultado->fetch_assoc();
    }
} else {
    echo "ID no especificado.";
    exit;
}
?>

<form method="post">
    <label>Nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($datos['nombre']) ?>"></label><br>
    <label>Sexo: <input type="text" name="sexo" value="<?= htmlspecialchars($datos['sexo']) ?>"></label><br>
    <label>Comuna: <input type="text" name="comuna" value="<?= htmlspecialchars($datos['comuna']) ?>"></label><br>
    <label>Género: <input type="text" name="genero" value="<?= htmlspecialchars($datos['genero']) ?>"></label><br>
    <label>Grupo Étnico: <input type="text" name="grupo_etnico" value="<?= htmlspecialchars($datos['grupo_etnico']) ?>"></label><br>
    <label>Fecha del Hecho: <input type="date" name="fecha_del_hecho" value="<?= htmlspecialchars($datos['fecha_del_hecho']) ?>"></label><br>
    <label>Hechos:<br><textarea name="hechos" rows="4" cols="50"><?= htmlspecialchars($datos['hechos']) ?></textarea></label><br>
    <input type="submit" value="Guardar Cambios">
</form>
`
