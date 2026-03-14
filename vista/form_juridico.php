<?php
$servidor = "localhost";
    $usuario = "root";
    $clave = "";
    $bd = "juridico";

    $conexion = mysqli_connect ($servidor, $usuario, $clave, $bd );


if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recogida de datos
    $campos = [];
    foreach ($_POST as $clave => $valor) {
        $campos[$clave] = $conexion->real_escape_string($valor);
    }

    // Procesamiento de archivo BLOB
    $anexo = file_get_contents($_FILES['anexos']['tmp_name']);
    $anexo = $conexion->real_escape_string($anexo);

    $sql = "INSERT INTO formulario (
        fecha_recepcion, realizo_proceso, entidad, nombre_organizacion, razon_social,
        personeria_juridica, nit, correo_organizacion, direccion_organizacion, territorio,
        municipio_organizacion, departamento_organizacion, telefono_organizacion, nombre,
        nombre_identitario, numero_identificacion, genero, otro_genero, sexo, otro_sexo,
        direccion, comuna, municipio, departamento, contacto, email, fecha, estado_civil,
        otro_estado_civil, grupo_etnico, otro_grupo_etnico, discapacidad, descripcion_discapacidad,
        victima, numero_registro_victima, residente, parentesco, edad, situacion_riesgo,
        fecha_del_hecho, medio_usado, materializacion, presuntos_autores, presencia_en_territorio,
        hechos, remision_caso, entidad_remision, seguimiento, fecha_respuesta, orientacion_psicosocial,
        relacion_anexos, anexos, proteccion_datos, id_formulario
    ) VALUES (
        '{$campos['fecha_recepcion']}', '{$campos['realizo_proceso']}', '{$campos['entidad']}', '{$campos['nombre_organizacion']}', '{$campos['razon_social']}',
        '{$campos['personeria_juridica']}', '{$campos['nit']}', '{$campos['correo_organizacion']}', '{$campos['direccion_organizacion']}', '{$campos['territorio']}',
        '{$campos['municipio_organizacion']}', '{$campos['departamento_organizacion']}', '{$campos['telefono_organizacion']}', '{$campos['nombre']}',
        '{$campos['nombre_identitario']}', {$campos['numero_identificacion']}, '{$campos['genero']}', '{$campos['otro_genero']}', '{$campos['sexo']}', '{$campos['otro_sexo']}',
        '{$campos['direccion']}', '{$campos['comuna']}', '{$campos['municipio']}', '{$campos['departamento']}', '{$campos['contacto']}', '{$campos['email']}', '{$campos['fecha']}',
        '{$campos['estado_civil']}', '{$campos['otro_estado_civil']}', '{$campos['grupo_etnico']}', '{$campos['otro_grupo_etnico']}', '{$campos['discapacidad']}', '{$campos['descripcion_discapacidad']}',
        '{$campos['victima']}', {$campos['numero_registro_victima']}, '{$campos['residente']}', '{$campos['parentesco']}', {$campos['edad']}, '{$campos['situacion_riesgo']}',
        '{$campos['fecha_del_hecho']}', '{$campos['medio_usado']}', '{$campos['materializacion']}', '{$campos['presuntos_autores']}', '{$campos['presencia_en_territorio']}',
        '{$campos['hechos']}', '{$campos['remision_caso']}', '{$campos['entidad_remision']}', '{$campos['seguimiento']}', '{$campos['fecha_respuesta']}', '{$campos['orientacion_psicosocial']}',
        '{$campos['relacion_anexos']}', '$anexo', {$campos['proteccion_datos']}, {$campos['id_formulario']}
    )";

    if ($conexion->query($sql)) {
        echo "<p class='success'>Datos insertados correctamente.</p>";
    } else {
        echo "<p class='error'>Error: " . $conexion->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Formulario Registro</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f4faff;
            color: #003366;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #00509e;
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            background-color: #ffffff;
            border: 1px solidrgb(255, 255, 255);
            padding: 20px;
            border-radius: 8px;
            max-width: 1000px;
            margin: 0 auto;
        }
        input, select, textarea {
            width: 100%;
            padding: 6px;
            margin-bottom: 12px;
            border: 1px solid #b3d1ff;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #00509e;
            color: white;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #003f7f;
        }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="logo">
        <img src="LOGO_SPCC.png" alt="Logo Secretaría de Paz y Cultura Ciudadana" width="150">
    </div>
    <h1>Formulario de Registro</h1>
    <form method="POST" enctype="multipart/form-data">
        <label>Fecha Recepción:</label>
        <input type="date" name="fecha_recepcion" required>

        <label>Realizó Proceso:</label>
        <input type="text" name="realizo_proceso" required>

        <label>Entidad:</label>
        <input type="text" name="entidad" required>

        <label>Nombre Organización:</label>
        <input type="text" name="nombre_organizacion" required>

        <!-- ...agrega los demás campos como este, siguiendo el mismo patrón... -->

        <label>Anexos (archivo):</label>
        <input type="file" name="anexos" required>

        <label>Protección de Datos:</label>
        <select name="proteccion_datos" required>
            <option value="1">Sí</option>
            <option value="0">No</option>
        </select>

        <label>ID Formulario:</label>
        <input type="number" name="id_formulario" required>

        <input type="submit" value="Guardar Registro">
    </form>
</body>
</html>
