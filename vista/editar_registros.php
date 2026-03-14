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
        $nombre = $_POST['Nombre'];
        $correo = $_POST['Correo Elect´ronico'];
        $rol = $_POST['Rol'];
        $contraseña = $_POST['Contraseña'];
        $ccontraseña = $_POST['Confirmar Contraseña'];
        $terminos = $_POST['Aceptar Términos'];
       

        $sql = "UPDATE tbl_usuario SET 
                    Nombre=?, Correo Electrónico=?, Rol=?, Contraseña=?, Confirmar Contraseña=?, Aceptar Términos=?,
                WHERE id_formulario=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $nombre, $corre, $rol, $contraseña, $ccontraseña, $terminos, $id);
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
    <label>Nombre: <input type="text" name="Nombre" value="<?= htmlspecialchars($datos['Nombre']) ?>"></label><br>
    <label>Correo Electrónico: <input type="text" name="Correo Electrónico" value="<?= htmlspecialchars($datos['Correo Electrónico']) ?>"></label><br>   
    <label>Rol: <input type="text" name="Rol" value="<?= htmlspecialchars($datos['Rol']) ?>"></label><br>
    <label>Contraseña: <input type="text" name="Contraseña" value="<?= htmlspecialchars($datos['Contraseña']) ?>"></label><br>
    <label>Confirmar Contraseña: <input type="text" name="Confirmar Contraseña" value="<?= htmlspecialchars($datos['Confirmar Contraseña']) ?>"></label><br>
    <label>Aceptar Términos: <input type="radio" name="Aceptar Términos" value="<?= htmlspecialchars($datos['Aceptar Términos']) ?>"></label><br>
    <input type="submit" value="Guardar Cambios">
</form>

