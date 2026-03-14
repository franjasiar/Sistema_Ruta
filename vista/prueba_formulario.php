<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Formulario de Registro</title>
  <style>
    body {
      background-color: #f0f8ff;
      font-family: Arial, sans-serif;
    }
    h2 {
      text-align: center;
      color: #003366;
    }
    form {
      width: 90%;
      max-width: 1200px;
      margin: 0 auto;
      background-color: #ffffff;
      padding: 20px;
      border-radius: 8px;
      border: 1px solid #cccccc;
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
      color: #003366;
    }
    input, select, textarea {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 4px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    input[type="submit"] {
      background-color: #0055a5;
      color: white;
      cursor: pointer;
      width: auto;
      padding: 10px 20px;
      border: none;
      margin-top: 20px;
    }
    input[type="submit"]:hover {
      background-color: #003f7f;
    }
  </style>
</head>
<body>
  <h2>Formulario de Registro - Secretaría de Paz y Cultura Ciudadana</h2>
  <form action="prueba_formulario.php" method="POST" enctype="multipart/form-data">

    <!-- DATOS ORGANIZACIONALES -->
    <label>Fecha de Recepción:</label>
    <input type="date" name="fecha_recepcion" required>

    <label>¿Realizó el Proceso?</label>
    <select name="realizo_proceso">
      <option>SI</option>
      <option>NO</option>
    </select>

    <label>Entidad:</label>
    <input type="text" name="entidad">

    <label>Nombre Organización:</label>
    <input type="text" name="nombre_organizacion">

    <label>Razón Social:</label>
    <input type="text" name="razon_social">

    <label>Personería Jurídica:</label>
    <input type="text" name="personeria_juridica">

    <label>NIT:</label>
    <input type="text" name="nit">

    <label>Correo Organización:</label>
    <input type="email" name="correo_organizacion">

    <label>Dirección Organización:</label>
    <input type="text" name="direccion_organizacion">

    <label>Territorio:</label>
    <input type="text" name="territorio">

    <label>Municipio Organización:</label>
    <input type="text" name="municipio_organizacion">

    <label>Departamento Organización:</label>
    <input type="text" name="departamento_organizacion">

    <label>Teléfono Organización:</label>
    <input type="text" name="telefono_organizacion">

    <!-- DATOS PERSONALES -->
    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Nombre Identitario:</label>
    <input type="text" name="nombre_identitario">

    <label>Número de Identificación:</label>
    <input type="number" name="numero_identificacion">

    <label>Género:</label>
    <input type="text" name="genero">

    <label>Otro Género:</label>
    <input type="text" name="otro_genero">

    <label>Sexo:</label>
    <input type="text" name="sexo">

    <label>Otro Sexo:</label>
    <input type="text" name="otro_sexo">

    <label>Dirección:</label>
    <input type="text" name="direccion">

    <label>Comuna:</label>
    <input type="text" name="comuna">

    <label>Municipio:</label>
    <input type="text" name="municipio">

    <label>Departamento:</label>
    <input type="text" name="departamento">

    <label>Contacto:</label>
    <input type="text" name="contacto">

    <label>Email:</label>
    <input type="email" name="email">

    <label>Fecha:</label>
    <input type="date" name="fecha">

    <label>Estado Civil:</label>
    <input type="text" name="estado_civil">

    <label>Otro Estado Civil:</label>
    <input type="text" name="otro_estado_civil">

    <label>Grupo Étnico:</label>
    <input type="text" name="grupo_etnico">

    <label>Otro Grupo Étnico:</label>
    <input type="text" name="otro_grupo_etnico">

    <label>Discapacidad:</label>
    <input type="text" name="discapacidad">

    <label>Descripción Discapacidad:</label>
    <input type="text" name="descripcion_discapacidad">

    <label>¿Es víctima?</label>
    <input type="text" name="victima">

    <label>Número Registro Víctima:</label>
    <input type="number" name="numero_registro_victima">

    <label>¿Con quién reside?</label>
    <input type="text" name="residente">

    <label>Parentesco:</label>
    <input type="text" name="parentesco">

    <label>Edad:</label>
    <input type="number" name="edad">

    <!-- SITUACIÓN -->
    <label>Situación de Riesgo:</label>
    <textarea name="situacion_riesgo"></textarea>

    <label>Fecha del Hecho:</label>
    <input type="date" name="fecha_del_hecho">

    <label>Medio Usado:</label>
    <textarea name="medio_usado"></textarea>

    <label>Materialización:</label>
    <textarea name="materializacion"></textarea>

    <label>Presuntos Autores:</label>
    <input type="text" name="presuntos_autores">

    <label>Presencia en el Territorio:</label>
    <input type="text" name="presencia_en_territorio">

    <label>Hechos:</label>
    <input type="text" name="hechos">

    <label>¿Remisión del Caso?</label>
    <input type="text" name="remision_caso">

    <label>Entidad de Remisión:</label>
    <input type="text" name="entidad_remision">

    <label>Seguimiento:</label>
    <input type="text" name="seguimiento">

    <label>Fecha de Respuesta:</label>
    <input type="date" name="fecha_respuesta">

    <label>¿Orientación Psicosocial?</label>
    <input type="text" name="orientacion_psicosocial">

    <label>Relación de Anexos:</label>
    <input type="text" name="relacion_anexos">

    <label>Subir Anexos:</label>
    <input type="file" name="anexos">

    <label>
      <input type="checkbox" name="proteccion_datos" value="1"> Acepto la protección de datos personales
    </label>

    <input type="hidden" name="id_formulario" value="9999">

    <input type="submit" value="Enviar">
  </form>
</body>
</html>






<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Conexión a la base de datos
    $conn = new mysqli("localhost", "root", "", "juridico");

    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    // Recoger datos del formulario
    $fecha_recepcion = $_POST['fecha_recepcion'];
    $realizo_proceso = $_POST['realizo_proceso'];
    $entidad = $_POST['entidad'];
    $nombre_organizacion = $_POST['nombre_organizacion'];
    $razon_social = $_POST['razon_social'];
    $personeria_juridica = $_POST['personeria_juridica'];
    $nit = $_POST['nit'];
    $correo_organizacion = $_POST['correo_organizacion'];
    $direccion_organizacion = $_POST['direccion_organizacion'];
    $territorio = $_POST['territorio'];
    $municipio_organizacion = $_POST['municipio_organizacion'];
    $departamento_organizacion = $_POST['departamento_organizacion'];
    $telefono_organizacion = $_POST['telefono_organizacion'];
    $nombre = $_POST['nombre'];
    $nombre_identitario = $_POST['nombre_identitario'];
    $numero_identificacion = $_POST['numero_identificacion'];
    $genero = $_POST['genero'];
    $otro_genero = $_POST['otro_genero'];
    $sexo = $_POST['sexo'];
    $otro_sexo = $_POST['otro_sexo'];
    $direccion = $_POST['direccion'];
    $comuna = $_POST['comuna'];
    $municipio = $_POST['municipio'];
    $departamento = $_POST['departamento'];
    $contacto = $_POST['contacto'];
    $email = $_POST['email'];
    $fecha = $_POST['fecha'];
    $estado_civil = $_POST['estado_civil'];
    $otro_estado_civil = $_POST['otro_estado_civil'];
    $grupo_etnico = $_POST['grupo_etnico'];
    $otro_grupo_etnico = $_POST['otro_grupo_etnico'];
    $discapacidad = $_POST['discapacidad'];
    $descripcion_discapacidad = $_POST['descripcion_discapacidad'];
    $victima = $_POST['victima'];
    $numero_registro_victima = $_POST['numero_registro_victima'];
    $residente = $_POST['residente'];
    $parentesco = $_POST['parentesco'];
    $edad = $_POST['edad'];
    $situacion_riesgo = $_POST['situacion_riesgo'];
    $fecha_del_hecho = $_POST['fecha_del_hecho'];
    $medio_usado = $_POST['medio_usado'];
    $materializacion = $_POST['materializacion'];
    $presuntos_autores = $_POST['presuntos_autores'];
    $presencia_en_territorio = $_POST['presencia_en_territorio'];
    $hechos = $_POST['hechos'];
    $remision_caso = $_POST['remision_caso'];
    $entidad_remision = $_POST['entidad_remision'];
    $seguimiento = $_POST['seguimiento'];
    $fecha_respuesta = $_POST['fecha_respuesta'];
    $orientacion_psicosocial = $_POST['orientacion_psicosocial'];
    $relacion_anexos = $_POST['relacion_anexos'];
    $proteccion_datos = isset($_POST['proteccion_datos']) ? 1 : 0;
    $id_formulario = $_POST['id_formulario'];

    // Manejo del archivo BLOB
    $anexos = file_get_contents($_FILES['anexos']['tmp_name']);

    $stmt = $conn->prepare("INSERT INTO formulario (
        fecha_recepcion, realizo_proceso, entidad, nombre_organizacion, razon_social,
        personeria_juridica, nit, correo_organizacion, direccion_organizacion, territorio,
        municipio_organizacion, departamento_organizacion, telefono_organizacion, nombre, nombre_identitario,
        numero_identificacion, genero, otro_genero, sexo, otro_sexo,
        direccion, comuna, municipio, departamento, contacto,
        email, fecha, estado_civil, otro_estado_civil, grupo_etnico,
        otro_grupo_etnico, discapacidad, descripcion_discapacidad, victima, numero_registro_victima,
        residente, parentesco, edad, situacion_riesgo, fecha_del_hecho,
        medio_usado, materializacion, presuntos_autores, presencia_en_territorio, hechos,
        remision_caso, entidad_remision, seguimiento, fecha_respuesta, orientacion_psicosocial,
        relacion_anexos, anexos, proteccion_datos, id_formulario
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )");

    $stmt->bind_param(
        "sssssssssssssssssssssssssssssssssisisiisssssssssssssssbii",
        $fecha_recepcion, $realizo_proceso, $entidad, $nombre_organizacion, $razon_social,
        $personeria_juridica, $nit, $correo_organizacion, $direccion_organizacion, $territorio,
        $municipio_organizacion, $departamento_organizacion, $telefono_organizacion, $nombre, $nombre_identitario,
        $numero_identificacion, $genero, $otro_genero, $sexo, $otro_sexo,
        $direccion, $comuna, $municipio, $departamento, $contacto,
        $email, $fecha, $estado_civil, $otro_estado_civil, $grupo_etnico,
        $otro_grupo_etnico, $discapacidad, $descripcion_discapacidad, $victima, $numero_registro_victima,
        $residente, $parentesco, $edad, $situacion_riesgo, $fecha_del_hecho,
        $medio_usado, $materializacion, $presuntos_autores, $presencia_en_territorio, $hechos,
        $remision_caso, $entidad_remision, $seguimiento, $fecha_respuesta, $orientacion_psicosocial,
        $relacion_anexos, $anexos, $proteccion_datos, $id_formulario
    );

    $stmt->send_long_data(52, $anexos);

    if ($stmt->execute()) {
        echo '<div class="alert alert-success" role="alert">
  <h3 class="alert-heading">¡BIEN HECHO!</h3>
  <p>Los datos del formato fueron insertados correctamente.</p>
  <hr>
  </div>';
} else {
    echo "Error: " . mysqli_error($conexion);
}

    $stmt->close();
    $conn->close();
}
?>








 <!-- Control Sidebar -->
 <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../../dist/js/demo.js"></script>