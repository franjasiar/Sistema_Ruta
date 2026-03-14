<?php
// Configuración de la base de datos
$servername = "localhost";
$username = "root"; // Cambiar según configuración
$password = ""; // Cambiar según configuración
$dbname = "juridico";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Inicializar variables
$mensaje = "";
$error = "";



// Declaración de variables desde formulario ($_POST)
$fuente_informacion              = isset($_POST['fuente_informacion']) ? $_POST['fuente_informacion'] : '';
$otra_fuente                     = isset($_POST['otra_fuente']) ? $_POST['otra_fuente'] : '';
$nombre                          = isset($_POST['nombre']) ? $_POST['nombre'] : '';
$nombre_identitario              = isset($_POST['nombre_identitario']) ? $_POST['nombre_identitario'] : '';
$numero_identificacion           = isset($_POST['numero_identificacion']) ? $_POST['numero_identificacion'] : '';
$genero                          = isset($_POST['genero']) ? $_POST['genero'] : '';
$otro_genero                     = isset($_POST['otro_genero']) ? $_POST['otro_genero'] : '';
$sexo                            = isset($_POST['sexo']) ? $_POST['sexo'] : '';
$otro_sexo                       = isset($_POST['otro_sexo']) ? $_POST['otro_sexo'] : '';
$direccion                       = isset($_POST['direccion']) ? $_POST['direccion'] : '';
$comuna                          = isset($_POST['comuna']) ? $_POST['comuna'] : '';
$numero_contacto                 = isset($_POST['numero_contacto']) ? $_POST['numero_contacto'] : '';
$correo                          = isset($_POST['correo']) ? $_POST['correo'] : '';
$grupo_etnico                    = isset($_POST['grupo_etnico']) ? $_POST['grupo_etnico'] : '';
$descripcion_grupo_etnico        = isset($_POST['descripcion_grupo_etnico']) ? $_POST['descripcion_grupo_etnico'] : '';
$discapacidad                    = isset($_POST['discapacidad']) ? $_POST['discapacidad'] : '';
$descripcion_discapacidad        = isset($_POST['descripcion_discapacidad']) ? $_POST['descripcion_discapacidad'] : '';
$victima_conflicto               = isset($_POST['victima_conflicto']) ? $_POST['victima_conflicto'] : '';
$ruv                             = isset($_POST['ruv']) ? $_POST['ruv'] : '';
$situacion_riesgo                = isset($_POST['situacion_riesgo']) ? $_POST['situacion_riesgo'] : '';
$descripcion_situacion           = isset($_POST['descripcion_situacion']) ? $_POST['descripcion_situacion'] : '';
$fecha_hecho                     = isset($_POST['fecha_hecho']) ? $_POST['fecha_hecho'] : '';
$materializacion_riesgo          = isset($_POST['materializacion_riesgo']) ? $_POST['materializacion_riesgo'] : '';
$descripcion_materializacion_riesgo = isset($_POST['descripcion_materializacion_riesgo']) ? $_POST['descripcion_materializacion_riesgo'] : '';
$autores                         = isset($_POST['autores']) ? $_POST['autores'] : '';
$otros_autores                   = isset($_POST['otros_autores']) ? $_POST['otros_autores'] : '';
$presencia_territorio            = isset($_POST['presencia_territorio']) ? $_POST['presencia_territorio'] : '';
$hechos                          = isset($_POST['hechos']) ? $_POST['hechos'] : '';
$remision_caso                   = isset($_POST['remision_caso']) ? $_POST['remision_caso'] : '';
$entidad_remision                = isset($_POST['entidad_remision']) ? $_POST['entidad_remision'] : '';
$otra_entidad                    = isset($_POST['otra_entidad']) ? $_POST['otra_entidad'] : '';
$descripcion_anexos              = isset($_POST['descripcion_anexos']) ? $_POST['descripcion_anexos'] : '';
$anexos                          = isset($_POST['anexos']) ? $_POST['anexos'] : '';
$nombre_reporta                  = isset($_POST['nombre_reporta']) ? $_POST['nombre_reporta'] : '';
$nombre_organizacion             = isset($_POST['nombre_organizacion']) ? $_POST['nombre_organizacion'] : '';
$razon_social                    = isset($_POST['razon_social']) ? $_POST['razon_social'] : '';
$personeria_juridica             = isset($_POST['personeria_juridica']) ? $_POST['personeria_juridica'] : '';
$nit                             = isset($_POST['nit']) ? $_POST['nit'] : '';
$direccion_organizacion          = isset($_POST['direccion_organizacion']) ? $_POST['direccion_organizacion'] : '';
$comuna_organizacion             = isset($_POST['comuna_organizacion']) ? $_POST['comuna_organizacion'] : '';
$contacto_organizacion           = isset($_POST['contacto_organizacion']) ? $_POST['contacto_organizacion'] : '';
$correo_organizacion             = isset($_POST['correo_organizacion']) ? $_POST['correo_organizacion'] : '';






// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger y sanitizar los datos del formulario
    

    // Validar URL de anexos
    if (!empty($anexos) && !filter_var($anexos, FILTER_VALIDATE_URL)) {
        $error = "La URL de anexos no es válida.";
    } else {
        // Preparar la consulta SQL
        $sql = "INSERT INTO tbl_fuentes (
            `Fuente de Información`, `Otra Fuente`, `Nombre`, `Nombre Identitario`, 
            `Número de Identificación`, `Género`, `Otro Género`, `Sexo`, `Otro sexo`, 
            `Dirección`, `Comuna`, `Número de Contacto`, `Correo`, `Grupo Étnico`, 
            `Descripción Grupo Étnico`, `Discapacidad`, `Descripción Discapacidad`, 
            `Victima del Conflicto`, `RUV`, `Situación de Riesgo`, `Descripción Situación`, 
            `Fecha del Hecho`, `Materialización Riesgo`, `Descripción Materialización Riesgo`, 
            `Autores`, `Otros Autores`, `Presencia en Territorio`, `Hechos`, `Remisión Caso`, 
            `Entidad - Remisión`, `Otra Entidad`, `Descripción Anexos`, `Anexos`, 
            `Nombre de Quien Reporta`, `Nombre Organización`, `Razón Social`, 
            `Personeria_Juridica`, `NIT`, `Dirección Organización`, `Comuna Organización`, 
            `Contacto Organización`, `Correo Organización`
        ) VALUES (
            '$fuente_informacion', '$otra_fuente', '$nombre', '$nombre_identitario', 
            '$numero_identificacion', '$genero', '$otro_genero', '$sexo', '$otro_sexo', 
            '$direccion', '$comuna', '$numero_contacto', '$correo', '$grupo_etnico', 
            '$descripcion_grupo_etnico', '$discapacidad', '$descripcion_discapacidad', 
            '$victima_conflicto', '$ruv', '$situacion_riesgo', '$descripcion_situacion', 
            '$fecha_hecho', '$materializacion_riesgo', '$descripcion_materializacion_riesgo', 
            '$autores', '$otros_autores', '$presencia_territorio', '$hechos', '$remision_caso', 
            '$entidad_remision', '$otra_entidad', '$descripcion_anexos', '$anexos', 
            '$nombre_reporta', '$nombre_organizacion', '$razon_social', 
            '$personeria_juridica', '$nit', '$direccion_organizacion', '$comuna_organizacion', 
            '$contacto_organizacion', '$correo_organizacion'
        )";

        // Ejecutar la consulta
        if ($conn->query($sql) === TRUE) {
            $mensaje = "Registro insertado correctamente.";
        } else {
            $error = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

// Cerrar conexión
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Fuentes - Sistema Jurídico</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .form-section {
            background-color: #f8f9fa;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #0d6efd;
        }
        .form-section h5 {
            color: #0d6efd;
            margin-bottom: 20px;
        }
        .required-field::after {
            content: " *";
            color: red;
        }
    </style>
</head>
<body>
    <div class="container mt-4 mb-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="text-center"><i class="fas fa-source me-2"></i>Formulario de Registro de Fuentes</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($mensaje)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $mensaje; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                            <!-- Sección 1: Información de la Fuente -->
                            <div class="form-section">
                                <h5><i class="fas fa-info-circle me-2"></i>Información de la Fuente</h5>
                                <div class="row">
                                    
                              


                                <div class="form-group">
                                <label for="fuente_informacion">Seleccione medio o fuente de la informacion</label>
                                <select name="fuente_informacion" class="form-control custom-select"required>
                                <option selected disabled>Seleccione  opción</option>  
                                <option>Llamada</option>
                                <option>Oficio</option>
                                <option>Correo Electrónico</option>
                                <option>Mesa de trabajo</option>
                                <option>Orfeo</option>
                                <option>Medio de Comunicación</option>
                                <option>Otra</option>
                                </select>
                            </div>








                                    <div class="col-md-6 mb-3">
                                        <label for="otra_fuente" class="form-label">Otra Fuente</label>
                                        <input type="text" class="form-control" id="otra_fuente" name="otra_fuente">
                                    </div>
                                </div>
                            </div>

                            <!-- Sección 2: Información Personal -->
                            <div class="form-section">
                                <h5><i class="fas fa-user me-2"></i>Información Personal</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nombre" class="form-label required-field">Nombre</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nombre_identitario" class="form-label">Nombre Identitario</label>
                                        <input type="text" class="form-control" id="nombre_identitario" name="nombre_identitario">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="numero_identificacion" class="form-label required-field">Número de Identificación</label>
                                        <input type="text" class="form-control" id="numero_identificacion" name="numero_identificacion" >
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="genero" class="form-label">Género</label>
                                        <select class="form-select" id="genero" name="genero"required>
                                            <option value="">Seleccione...</option>
                                            <option value="Masculino">Masculino</option>
                                            <option value="Femenino">Femenino</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="otro_genero" class="form-label">Otro Género</label>
                                        <input type="text" class="form-control" id="otro_genero" name="otro_genero">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="sexo" class="form-label">Sexo</label>
                                        <select class="form-select" id="sexo" name="sexo"required>
                                            <option value="">Seleccione...</option>
                                            <option value="Masculino">Masculino</option>
                                            <option value="Femenino">Femenino</option>
                                            <option value="Intersexual">Intersexual</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="otro_sexo" class="form-label">Otro Sexo</label>
                                        <input type="text" class="form-control" id="otro_sexo" name="otro_sexo">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="direccion" class="form-label">Dirección</label>
                                        <input type="text" class="form-control" id="direccion" name="direccion">
                                    </div>
                                   
                                   
                                   
                                   
                                    


                                    <div class="form-group">
                                    <label for="comuna">Comuna o Territorio</label>
                                    <select name="comuna" class="form-control custom-select">
                                    <option selected disabled>Seleccione la opción </option>
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option>4</option>
                                    <option>5</option>
                                    <option>6</option>
                                    <option>7</option>
                                    <option>8</option>
                                    <option>9</option>
                                    <option>10</option>
                                    <option>11</option>
                                    <option>12</option>
                                    <option>13</option>
                                    <option>14</option>
                                    <option>15</option>
                                    <option>16</option>
                                    <option>17</option>
                                    <option>18</option>
                                    <option>19</option>
                                    <option>20</option>
                                    <option>21</option>
                                    <option>22</option>
                                    <option>AEU (Área de Expanción Urbana)</option>
                                    <option>Navarro</option>
                                    <option>El hormiguero</option>
                                    <option>Pance</option>
                                    <option>La Buitrera</option>
                                    <option>Villacarmelo</option>
                                    <option>Los Ándes</option>
                                    <option>Pichindé</option>
                                    <option>La Leonera</option>
                                    <option>Felidia</option>
                                    <option>El Saladito</option>
                                    <option>La Elvira</option>
                                    <option>La Castilla</option>
                                    <option>La Paz</option>
                                    <option>Montebello</option>
                                    <option>Golondrinas</option>
                                    <option>Área de Protección</option>
                                    </select>
                                    </div>










                                    <div class="col-md-6 mb-3">
                                        <label for="numero_contacto" class="form-label">Número de Contacto</label>
                                        <input type="text" class="form-control" id="numero_contacto" name="numero_contacto">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="correo" class="form-label">Correo Electrónico</label>
                                        <input type="email" class="form-control" id="correo" name="correo">
                                    </div>
                                </div>
                            </div>

                            <!-- Sección 3: Información Adicional -->
                            <div class="form-section">
                                <h5><i class="fas fa-info me-2"></i>Información Adicional</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="grupo_etnico" class="form-label">¿Se reconoce dentro de un grupo etnico?</label>
                                        <select class="form-select" id="grupo_etnico" name="grupo_etnico">
                                            <option value="">Seleccione...</option>
                                            <option value="SI">Sí</option>
                                            <option value="NO">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="descripcion_grupo_etnico" class="form-label">Descripción Grupo Étnico</label>
                                        <input type="text" class="form-control" id="descripcion_grupo_etnico" name="descripcion_grupo_etnico">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="discapacidad" class="form-label">¿Tiene alguna discapacidad?</label>
                                        <select class="form-select" id="discapacidad" name="discapacidad">
                                            <option value="">Seleccione...</option>
                                            <option value="SI">Sí</option>
                                            <option value="NO">No</option>
                                        </select>
                                    </div>
                                    
                                    
                                    

                                    <div class="form-group">
                                    <label for="descripcion_discapacidad">Seleccione la discapacidad</label>
                                    <select name="descripcion_discapacidad" class="form-control custom-select">
                                    <option selected disabled>Seleccione la opcion </option>
                                    <option>Auditiva</option>
                                    <option>Fisica</option>
                                    <option>Visual</option>
                                    <option>Intelectual</option>
                                    <option>Sordoceguera</option>
                                    <option>Psicosocial</option>
                                    <option>Multiple</option>
                                    <option>Otra</option>
                                    </select>
                                </div>











                                    <div class="col-md-6 mb-3">
                                        <label for="victima_conflicto" class="form-label">¿Es victima reconocidad por la UARIV?</label>
                                        <select class="form-select" id="victima_conflicto" name="victima_conflicto">
                                            <option value="">Seleccione...</option>
                                            <option value="SI">Sí</option>
                                            <option value="NO">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="ruv" class="form-label">Ingrese Número Registro Unico de Victimas (RUV)</label>
                                        <input type="text" class="form-control" id="ruv" name="ruv">
                                    </div>
                                </div>
                            </div>

                            <!-- Sección 4: Situación de Riesgo -->
                            <div class="form-section">
                                <h5><i class="fas fa-exclamation-triangle me-2"></i>Situación de Riesgo</h5>
                                <div class="row">
                                    
                                    <div class="form-group">
                                        <label for="situacion_riesgo">¿Cual es la situacion de riesgo?</label>
                                        <select name="situacion_riesgo" class="form-control custom-select"required>
                                        <option selected disabled>Seleccione  opción</option>  
                                        <option>Amenaza</option>
                                        <option>Asesinato</option>
                                        <option>Desplazamiento forzado</option>
                                        <option>Torturas</option>
                                        <option>Masacre</option>
                                        <option>Allanamiento ilegal</option>
                                        <option>Atentado</option>
                                        <option>Hostigamiento</option>
                                        <option>Señalamientos</option>
                                        <option>Agresiones</option>
                                        <option>Detenciones</option>
                                        <option>hurto</option>
                                        <option>Otra</option>
                                        </select>




                                    <div class="col-md-6 mb-3">
                                        <label for="descripcion_situacion" class="form-label">Descripción Situación</label>
                                        <input type="text" class="form-control" id="descripcion_situacion" name="descripcion_situacion">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="fecha_hecho" class="form-label">Fecha del Hecho</label>
                                        <input type="date" class="form-control" id="fecha_hecho" name="fecha_hecho">
                                    </div>
                                    

                                    <div class="form-group">
                                        <label for="materializacion_riesgo">Medio utilizado</label>
                                        <select name="materializacion_riesgo" class="form-control custom-select">
                                        <option selected disabled>Seleccione  opción</option>  
                                        <option>Verbal</option>
                                        <option>Escrita</option>
                                        <option>Otra</option>
                                        </select>
                                    </div>



                                    <div class="col-md-6 mb-3">
                                        <label for="descripcion_materializacion_riesgo" class="form-label">Descripción Materialización Riesgo</label>
                                        <input type="text" class="form-control" id="descripcion_materializacion_riesgo" name="descripcion_materializacion_riesgo">
                                    </div>
                                    


                                    <div class="form-group">
                                    <label for="autores">Cuales son los presuntos autores?</label>
                                    <select name="autores" class="form-control custom-select">
                                    <option selected disabled>Seleccione  opción</option>  
                                    <option>Discidencias</option>
                                    <option>GAO</option>
                                    <option>Paramilitares</option>
                                    <option>ELN</option>
                                    <option>FFMM</option>
                                    <option>Fuerzas de Policía</option>
                                    <option>Otra</option>
                                    </select>
                                </div>


                                    <div class="col-md-6 mb-3">
                                        <label for="otros_autores" class="form-label">Otros Autores</label>
                                        <input type="text" class="form-control" id="otros_autores" name="otros_autores">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="presencia_territorio" class="form-label">Presencia en Territorio</label>
                                        <select class="form-select" id="presencia_territorio" name="presencia_territorio">
                                            <option value="">Seleccione...</option>
                                            <option value="SI">Sí</option>
                                            <option value="NO">No</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label for="hechos" class="form-label">Hechos</label>
                                        <textarea class="form-control" id="hechos" name="hechos" rows="3"required></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Sección 5: Remisión del Caso -->
                            <div class="form-section">
                                <h5><i class="fas fa-exchange-alt me-2"></i>Remisión del Caso</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="remision_caso" class="form-label">Remisión Caso</label>
                                        <select class="form-select" id="remision_caso" name="remision_caso"required>
                                            <option value="">Seleccione...</option>
                                            <option value="SI">Sí</option>
                                            <option value="NO">No</option>
                                        </select>
                                    </div>
                                    

                                        <div class="form-group">
                                        <label for="entidad_remision">Si el caso fue remitido, seleccione la entidad</label>
                                        <select name="entidad_remision" class="form-control custom-select">
                                        <option selected disabled>Seleccione  opción</option>  
                                        <option>Secretaría de Seguridad y Justicia</option>
                                        <option>Policia Nacional</option>
                                        <option>Fiscalía General de la Nación</option>
                                        <option>Defensoría del Pueblo</option>
                                        <option>Personería</option>
                                        <option>Unidad Nacional de Protección</option>
                                        <option>Gobernaciónl</option>
                                        <option>Otra</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="otra_entidad" class="form-label">Otra Entidad</label>
                                        <input type="text" class="form-control" id="otra_entidad" name="otra_entidad">
                                    </div>
                                </div>
                            </div>

                            <!-- Sección 6: Anexos -->
                            <div class="form-section">
                                <h5><i class="fas fa-paperclip me-2"></i>Anexos</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="descripcion_anexos" class="form-label">Descripción Anexos</label>
                                        <input type="text" class="form-control" id="descripcion_anexos" name="descripcion_anexos">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="anexos" class="form-label">Anexos (URL)</label>
                                        <input type="url" class="form-control" id="anexos" name="anexos" placeholder="https://ejemplo.com">
                                    </div>
                                </div>
                            </div>

                            <!-- Sección 7: Información de la Organización -->
                            <div class="form-section">
                                <h5><i class="fas fa-building me-2"></i>Información de la Organización</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nombre_reporta" class="form-label">Nombre de Quien Reporta la información</label>
                                        <input type="text" class="form-control" id="nombre_reporta" name="nombre_reporta"required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nombre_organizacion" class="form-label">Nombre Organización</label>
                                        <input type="text" class="form-control" id="nombre_organizacion" name="nombre_organizacion">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="razon_social" class="form-label">Razón Social</label>
                                        <input type="text" class="form-control" id="razon_social" name="razon_social">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="personeria_juridica" class="form-label">Personería Jurídica</label>
                                        <input type="text" class="form-control" id="personeria_juridica" name="personeria_juridica">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nit" class="form-label">NIT</label>
                                        <input type="text" class="form-control" id="nit" name="nit">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="direccion_organizacion" class="form-label">Dirección Organización</label>
                                        <input type="text" class="form-control" id="direccion_organizacion" name="direccion_organizacion">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="comuna_organizacion" class="form-label">Comuna Organización</label>
                                        <input type="text" class="form-control" id="comuna_organizacion" name="comuna_organizacion">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="contacto_organizacion" class="form-label">Contacto Organización</label>
                                        <input type="text" class="form-control" id="contacto_organizacion" name="contacto_organizacion">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="correo_organizacion" class="form-label">Correo Organización</label>
                                        <input type="email" class="form-control" id="correo_organizacion" name="correo_organizacion">
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i>Guardar Registro</button>
                                <button type="reset" class="btn btn-outline-secondary"><i class="fas fa-eraser me-2"></i>Limpiar Formulario</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-muted text-center">
                        Sistema de Información Ruta de Atención, prevención y Protección © <?php echo date('Y'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script para mostrar/ocultar campos según selecciones
        document.addEventListener('DOMContentLoaded', function() {
            // Mostrar campo "Otro Género" solo cuando se selecciona "Otro"
            const generoSelect = document.getElementById('genero');
            const otroGeneroDiv = document.getElementById('otro_genero').parentElement;
            
            generoSelect.addEventListener('change', function() {
                otroGeneroDiv.style.display = this.value === 'Otro' ? 'block' : 'none';
            });
            
            // Mostrar campo "Otro Sexo" solo cuando se selecciona "Otro"
            const sexoSelect = document.getElementById('sexo');
            const otroSexoDiv = document.getElementById('otro_sexo').parentElement;
            
            sexoSelect.addEventListener('change', function() {
                otroSexoDiv.style.display = this.value === 'Otro' ? 'block' : 'none';
            });
            
            // Inicializar visibilidad de campos
            otroGeneroDiv.style.display = generoSelect.value === 'Otro' ? 'block' : 'none';
            otroSexoDiv.style.display = sexoSelect.value === 'Otro' ? 'block' : 'none';
        });
    </script>
</body>
            <center>
                <li 
                class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>
              </center>
</html>