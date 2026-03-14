<?php
$host = "localhost";
$usuario = "root";
$clave = "";
$base_datos = "juridico";

$conn = new mysqli($host, $usuario, $clave, $base_datos);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Validar campos requeridos (ejemplo con algunos campos)
$campos_obligatorios = ['fecha_recepcion', 'realizo_proceso', 'entidad', 'nombre_organizacion', 'nombre', 'email', 'edad'];
foreach ($campos_obligatorios as $campo) {
    if (empty($_POST[$campo])) {
        die("Error: El campo '$campo' es obligatorio.");
    }
}

// Recoger variables (solo algunas para la demostración completa)
$fechaRecepcion = $_POST['fecha_recepcion'];
$realizoProceso = $_POST['realizo_proceso'];
$entidad = $_POST['entidad'];
$nombreOrganizacion = $_POST['nombre_organizacion'];
$razonSocial = $_POST['razon_social'];
$personeriaJuridica = $_POST['personeria_juridica'];
$nit = $_POST['nit'];
$correoOrg = $_POST['correo_organizacion'];
$direccionOrg = $_POST['direccion_organizacion'];
$territorio = $_POST['territorio'];
$municipioOrg = $_POST['municipio_organizacion'];
$departamentoOrg = $_POST['departamento_organizacion'];
$telefonoOrg = $_POST['telefono_organizacion'];
$nombre = $_POST['nombre'];
$nombreIdentitario = $_POST['nombre_identitario'];
$numeroIdentificacion = $_POST['numero_identificacion'];
$genero = $_POST['genero'];
$otroGenero = $_POST['otro_genero'];
$sexo = $_POST['sexo'];
$otroSexo = $_POST['otro_sexo'];
$direccion = $_POST['direccion'];
$comuna = $_POST['comuna'];
$municipio = $_POST['municipio'];
$departamento = $_POST['departamento'];
$contacto = $_POST['contacto'];
$email = $_POST['email'];
$fecha = $_POST['fecha'];
$estadoCivil = $_POST['estado_civil'];
$otroEstadoCivil = $_POST['otro_estado_civil'];
$grupoEtnico = $_POST['grupo_etnico'];
$otroGrupoEtnico = $_POST['otro_grupo_etnico'];
$discapacidad = $_POST['discapacidad'];
$descripcionDiscapacidad = $_POST['descripcion_discapacidad'];
$victima = $_POST['victima'];
$numeroRegistroVictima = $_POST['numero_registro_victima'];
$residente = $_POST['residente'];
$parentesco = $_POST['parentesco'];
$edad = $_POST['edad'];
$situacionRiesgo = $_POST['situacion_riesgo'];
$fechaHecho = $_POST['fecha_hecho'];
$medioUsado = $_POST['medio_usado'];
$materializacion = $_POST['materializacion'];
$presuntosAutores = $_POST['presuntos_autores'];
$presenciaTerritorio = $_POST['presencia_territorio'];
$hechos = $_POST['hechos'];
$remisionCaso = $_POST['remision_caso'];
$entidadRemision = $_POST['entidad_remision'];
$seguimiento = $_POST['seguimiento'];
$fechaRespuesta = $_POST['fecha_respuesta'];
$orientacionPsicosocial = $_POST['orientacion_psicosocial'];
$relacionAnexos = $_POST['relacion_anexos'];
$anexos = file_get_contents($_FILES['anexos']['tmp_name']);
$proteccionDatos = isset($_POST['proteccion_datos']) ? 1 : 0;

$sql = "INSERT INTO formulario (
  `Fecha de Recepción`, `Realizó Proceso`, `Entidad`, `Nombre Organización`, `Razón Social`,
  `Personería Jurídica`, `NIT`, `Correo Organización`, `Dirección Organización`, `Territorio`,
  `Municipio Organización`, `Departamento Organización`, `Teléfono organización`, `Nombre`,
  `Nombre Identitario`, `Numero Identificacion`, `Género`, `Otro Género`, `Sexo`, `Otro Sexo`,
  `Dirección`, `Comuna`, `Municipio`, `Departamento`, `Contacto`, `Email`, `Fecha`,
  `Estado Civil`, `Otro Estado Civil`, `Grupo Étnico`, `Otro Grupo Étnico`, `Discapacidad`,
  `Descripción Discapacida`, `Victima`, `Numero Registro Victima`, `Residente`, `Parentesco`,
  `Edad`, `Situación de Riesgo`, `Fecha del Hecho`, `Medio Usado`, `Materialización`,
  `Presuntos Autores`, `Presencia en Territorio`, `Hechos`, `Remisión Caso`,
  `Entidad (Remisión)`, `Seguimiento`, `Fecha Respuesta`, `Orientación Psicosocial`,
  `Relación Anexos`, `Anexos`, `Protección de Datos`
) VALUES (
  ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
  ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
  ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
)
    `Fecha de Recepción`, `Realizó Proceso`, `Entidad`, `Nombre Organización`, `Razón Social`,
    `Personería Jurídica`, `NIT`, `Correo Organización`, `Dirección Organización`, `Territorio`,
    `Municipio Organización`, `Departamento Organización`, `Teléfono organización`, `Nombre`,
    `Nombre Identitario`, `Numero Identificacion`, `Género`, `Otro Género`, `Sexo`, `Otro Sexo`,
    `Dirección`, `Comuna`, `Municipio`, `Departamento`, `Contacto`, `Email`, `Fecha`,
    `Estado Civil`, `Otro Estado Civil`, `Grupo Étnico`, `Otro Grupo Étnico`, `Discapacidad`,
    `Descripción Discapacida`, `Victima`, `Numero Registro Victima`, `Residente`, `Parentesco`,
    `Edad`, `Situación de Riesgo`, `Fecha del Hecho`, `Medio Usado`, `Materialización`,
    `Presuntos Autores`, `Presencia en Territorio`, `Hechos`, `Remisión Caso`,
    `Entidad (Remisión)`, `Seguimiento`, `Fecha Respuesta`, `Orientación Psicosocial`,
    `Relación Anexos`, `Anexos`, `Protección de Datos`
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssssssssssssssssssssssssssssississsssssssssssbs",
    $fechaRecepcion, $realizoProceso, $entidad, $nombreOrganizacion, $razonSocial,
    $personeriaJuridica, $nit, $correoOrg, $direccionOrg, $territorio,
    $municipioOrg, $departamentoOrg, $telefonoOrg, $nombre,
    $nombreIdentitario, $numeroIdentificacion, $genero, $otroGenero, $sexo, $otroSexo,
    $direccion, $comuna, $municipio, $departamento, $contacto, $email, $fecha,
    $estadoCivil, $otroEstadoCivil, $grupoEtnico, $otroGrupoEtnico, $discapacidad,
    $descripcionDiscapacidad, $victima, $numeroRegistroVictima, $residente, $parentesco,
    $edad, $situacionRiesgo, $fechaHecho, $medioUsado, $materializacion,
    $presuntosAutores, $presenciaTerritorio, $hechos, $remisionCaso,
    $entidadRemision, $seguimiento, $fechaRespuesta, $orientacionPsicosocial,
    $relacionAnexos, $anexos, $proteccionDatos
);

if ($stmt->execute()) {
    echo "Formulario enviado correctamente.";
} else {
    echo "Error al insertar datos: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>