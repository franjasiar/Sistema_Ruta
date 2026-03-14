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
       
       
                    
        $fuente_informacion = $POST['Fuente de Información'];
        $Nombre = $_POST['Nombre'];
        $Comuna = $_POST['Comuna'];
        $Grupo_etnico = $_POST['Grupo Étnico'];
        $Victima_conflicto = $_POST['Victima del Conflicto'];
        $Fecha_hechos = $_POST['Fecha del Hecho'];
        $Hechos = $_POST['Hechos'];
        
        $sql = "UPDATE tbl_fuentes SET 
                    `Fuente de Información`=?, `Nombre`=?, `Comuna`=?, `Grupo Étnico`=?, `Victima del Conflicto`=?, 
                    `Fecha del Hecho`=?, `Hechos`=?
                WHERE Id_Fuente=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $fuente_informacion, $Nombre, $Comuna, $Grupo_etnico,
                                                     $Victima_conflicto, $Fecha_hechos, $Hechos, $id);
        $stmt->execute();

        echo "Registro actualizado correctamente. <a href='consulta_formulario.php'>Volver</a>";
        $stmt->close();
        $conn->close();
        exit;
    } else {
        // Mostrar los datos actuales
        $sql = "SELECT * FROM tbl_fuentes WHERE Id_Fuente=?";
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
    <label>Fuente de Información: <input type="text" name="Fuente de Información" value="<?= htmlspecialchars($datos['Fuente de Información']) ?>"></label><br>
    <label>Nombre: <input type="text" name="Nombre" value="<?= htmlspecialchars($datos['Nombre']) ?>"></label><br>
    <label>Comuna: <input type="text" name="Comuna" value="<?= htmlspecialchars($datos['Comuna']) ?>"></label><br>
    <label>Grupo Étnico: <input type="text" name="Grupo Étnico" value="<?= htmlspecialchars($datos['Grupo Étnico']) ?>"></label><br>
    <label>Victima del Conflicto: <input type="text" name="Victima del Conflicto" value="<?= htmlspecialchars($datos['Victima del Conflicto']) ?>"></label><br>
    <label>Fecha del Hecho: <input type="date" name="Fecha del Hecho" value="<?= htmlspecialchars($datos['Fecha del Hecho']) ?>"></label><br>
    <label>Hechos:<br><textarea name="Hechos" rows="4" cols="50"><?= htmlspecialchars($datos['Hechos']) ?></textarea></label><br>
    <input type="submit" value="Guardar Cambios">
</form>
`
