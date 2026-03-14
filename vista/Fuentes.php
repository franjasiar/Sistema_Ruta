<?php
include("conexion.php");

function limpiarDato($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Captura y limpieza de variables
    $fuenteInfo = limpiarDato($_POST['inputFuente'] ?? '');
    $otraFuente = limpiarDato($_POST['inputFuenteO'] ?? '');
    $nombre = limpiarDato($_POST['inputNombre'] ?? '');
    $nombreIdentitario = limpiarDato($_POST['inputNombreI'] ?? '');
    $inputIdentificacion = isset($_POST['inputIdentificacion']) && is_numeric($_POST['inputIdentificacion']) && $_POST['inputIdentificacion'] !== ''
    ? (int) $_POST['inputIdentificacion']
    : null;

    //$identificacion = limpiarDato($_POST['numero_identificacion'] ?? '');
    $genero = limpiarDato($_POST['inputGenero'] ?? '');
    $otroGenero = limpiarDato($_POST['inputOgenero'] ?? '');
    $sexo = limpiarDato($_POST['inputSexo'] ?? '');
    $otroSexo = limpiarDato($_POST['inputOsexo'] ?? '');
    $direccion = limpiarDato($_POST['inputDireccion'] ?? '');
    $comuna = limpiarDato($_POST['inputComunaF'] ?? '');
    $contacto = limpiarDato($_POST['inputContacto'] ?? '');
    $correo = limpiarDato($_POST['inputCorreo'] ?? '');
    $grupoEtnico = limpiarDato($_POST['inputEtnico'] ?? '');
    $descGrupoEtnico = limpiarDato($_POST['inputGEtnico'] ?? '');
    $discapacidad = limpiarDato($_POST['inputDiscapacidad'] ?? '');
    $descDiscapacidad = limpiarDato($_POST['inputCDiscapacidad'] ?? '');
    $victima = limpiarDato($_POST['inputVictima'] ?? '');
    $ruv = limpiarDato($_POST['inputNregistroV'] ?? '');
    $situacionRiesgo = limpiarDato($_POST['inputAmenaza'] ?? '');
    $descSituacion = limpiarDato($_POST['inputAmenazaC'] ?? '');
    $fechaHecho = limpiarDato($_POST['inputFHecho'] ?? '');
    $materializacion = limpiarDato($_POST['inputMriesgo'] ?? '');
    $descMaterializacion = limpiarDato($_POST['inputDMriesgo'] ?? '');
    $autores = limpiarDato($_POST['inputAutores'] ?? '');
    $otrosAutores = limpiarDato($_POST['inputAutoresC'] ?? '');
    $presencia = limpiarDato($_POST['inputPterritorio'] ?? '');
    $hechos = limpiarDato($_POST['inputPterritorio'] ?? '');
    $remision = limpiarDato($_POST['inputREntidad'] ?? '');
    $entidadRemision = limpiarDato($_POST['entidad_remision'] ?? '');
    $otraEntidad = limpiarDato($_POST['inputOEntidad'] ?? '');
    $descAnexos = limpiarDato($_POST['inputAnexos'] ?? '');
    $anexos = limpiarDato($_POST['formFile'] ?? '');
    $reporta = limpiarDato($_POST['inputNombreR'] ?? '');
    $nombreOrg = limpiarDato($_POST['inputNorganizacion'] ?? '');
    $razonSocial = limpiarDato($_POST['inputRsocial'] ?? '');
    $personeria = limpiarDato($_POST['inputPersoneria'] ?? '');
    $nit = limpiarDato($_POST['inputNit'] ?? '');
    $dirOrg = limpiarDato($_POST['inputDireccionOr'] ?? '');
    $comunaOrg = limpiarDato($_POST['inputComunaO'] ?? '');
    $contactoOrg = limpiarDato($_POST['inputContactoO'] ?? '');
    $correoOrg = limpiarDato($_POST['inputCorreoO'] ?? '');
    //$idFuente = limpiarDato($_POST['id_fuente'] ?? '');

    // Lista de columnas (sin coma al final)
$sql = "INSERT INTO tbl_fuentes (
    `Fuente de Información`, `Otra Fuente`, `Nombre`, `Nombre Identitario`, `Número de Identificación`,
    `Género`, `Otro Género`, `Sexo`, `Otro sexo`, `Dirección`, `Comuna`, `Número de Contacto`, `Correo`,
    `Grupo Étnico`, `Descripción Grupo Étnico`, `Discapacidad`, `Descripción Discapacidad`,
    `Victima del Conflicto`, `RUV`, `Situación de Riesgo`, `Descripción Situación`, `Fecha del Hecho`,
    `Materialización Riesgo`, `Descripción Materialización Riesgo`, `Autores`, `Otros Autores`,
    `Presencia en Territorio`, `Hechos`, `Remisión Caso`, `Entidad - Remisión`, `Otra Entidad`,
    `Descripción Anexos`, `Anexos`, `Nombre de Quien Reporta`, `Nombre Organización`, `Razón Social`,
    `Personería Juridica`, `NIT`, `Dirección Organización`, `Comuna Organización`, `Contacto Organización`,
    `Correo Organización`
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
          ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


// Preparar la consulta
$stmt = $conn->prepare($sql);

if ($stmt) {
    
        $stmt->bind_param(
         "ssssisssssssssssssssssssssssssssbsssssssss",
  $fuenteInfo, $otraFuente, $nombre, $nombreIdentitario, $inputIdentificacion,
        $genero, $otroGenero, $sexo, $otroSexo, $direccion, $comuna, $contacto, $correo,
        $grupoEtnico, $descGrupoEtnico, $discapacidad, $descDiscapacidad,
        $victima, $ruv, $situacionRiesgo, $descSituacion, $fechaHecho,
        $materializacion, $descMaterializacion, $autores, $otrosAutores,
        $presencia, $hechos, $remision, $entidadRemision, $otraEntidad,
        $descAnexos, $anexos, $reporta, $nombreOrg, $razonSocial,
        $personeria, $nit, $dirOrg, $comunaOrg, $contactoOrg,
        $correoOrg 
      
      );
        

    try {
        $stmt->execute();
        echo '<center><div class="alert alert-success" role="alert">
        <h4 class="alert-heading">¡BIEN HECHO!</h4>
        <p>Los datos del formato fueron insertados correctamente.</p>
        <hr>
        </div></center>';
    } catch (mysqli_sql_exception $e) {
        echo "❌ Error al ejecutar: " . $e->getMessage();
    }

    $stmt->close();
} else {
    echo "❌ Error en la preparación: " . $conn->error;
}
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema de Información | Juridico</title>

 <!-- Google Font: Source Sans Pro -->
 <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="../plantilla/plugins/fontawesome-free/css/all.min.css">
  <!-- IonIcons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../plantilla/dist/css/adminlte.min.css">

</head>
<body class="hold-transition sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="../indexPrincipal.php" class="nav-link">Inicio</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="contacto.php" class="nav-link">Contacto</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>

      <!-- Messages Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-comments"></i>
          <span class="badge badge-danger navbar-badge">3</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="../../dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  Brad Diesel
                  <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                </h3>
                <p class="text-sm">Call me whenever you can...</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="../../dist/img/user8-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  John Pierce
                  <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
                </h3>
                <p class="text-sm">I got your message bro</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="../../dist/img/user3-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  Nora Silvester
                  <span class="float-right text-sm text-warning"><i class="fas fa-star"></i></span>
                </h3>
                <p class="text-sm">The subject goes here</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
        </div>
      </li>
      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">15</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">15 Notifications</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i> 4 new messages
            <span class="float-right text-muted text-sm">3 mins</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-users mr-2"></i> 8 friend requests
            <span class="float-right text-muted text-sm">12 hours</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-file mr-2"></i> 3 new reports
            <span class="float-right text-muted text-sm">2 days</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        
        
      </div>

      <!-- SidebarSearch Form -->
     

        
          
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Crear Caso</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
              <li class="breadcrumb-item active">Crear Caso</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>







<form method="post">


<section class="content">
      <div class="row">
        <div class="col-md-6">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Formulario Otras Fuentes - Persona Natural</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            

<div class="card-body">



            
<div class="form-group">
                <label for="inputFuente">Seleccione medio o fuente de la informacion</label>
                <select name="inputFuente" class="form-control custom-select">
                  <option selected disabled>Seleccione  opción</option>  
                  <option>Llamada</option>
                  <option>Oficio</option>
                  <option>Correo Electrónico</option>
                  <option>Mesa Interinstitucional</option>
                  <option>Orfeo</option>
                  <option>Medio de Comunicación</option>
                  <option>Otra</option>
                  </select>
              </div>

              <div class="form-group">
                <label for="inputFuenteO">Otra Fuente</label>
                <input type="text" name="inputFuenteO" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputNombre">Nombre Completo</label>
                <input type="text" name="inputNombre" class="form-control"required>
              </div>

              <div class="form-group">
                <label for="inputNombreI">Nombre Identitario</label>
                <input type="text" name="inputNombreI" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputIdentificacion">Numero de Identificación </label>
                <input type="number" name="inputIdentificacion" class="form-control"required>
              </div>
              
              <div class="form-group">
                <label for="inputGenero">Género</label>
                <select name="inputGenero" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>Masculino</option>
                  <option>Femenino</option>
                  <option>Otro</option>
                  </select>
              </div>

              <div class="form-group">
                <label for="inputOgenero">Cual otro género </label>
                <input type="text" name="inputOgenero" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputSexo">Sexo</label>
                <select name="inputSexo" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>Masculino</option>
                  <option>Femenino</option>
                  <option>Intersexual</option>
                  </select>
                </div>

                <div class="form-group">
                <label for="inputOsexo">Cual otro Sexo </label>
                <input type="text" name="inputOsexo" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputDireccion">Direccion de Residencia </label>
                <input type="text" name="inputDireccion" class="form-control">
              </div>

              
              <div class="form-group">
                <label for="inputComunaF">Comuna o Territorio</label>
                <select name="inputComunaF" class="form-control custom-select">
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

              
              <div class="form-group">
                <label for="inputContacto">Numero de Contacto (Telefono / Celular) </label>
                <input type="text" name="inputContacto" class="form-control"required>
              </div>
              
              
                  
              <div class="form-group">
                <label for="inputCorreo">Correo Electronico </label>
                <input type="email" name="inputCorreo" class="form-control"required>
              </div>


              <div class="form-group">
                <label for="inputEtnico">¿Se reconoce dentro de un grupo etnico?</label>
                <select name="inputEtnico" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>SI</option>
                  <option>NO</option>
                  </select>
              </div>
              <div class="form-group">
                <label for="inputGEtnico">Describa cual Grupo Etnico </label>
                <input type="text" name="inputGEtnico" class="form-control">
              </div>
              <div class="form-group">
                <label for="inputDiscapacidad">¿Tiene alguna discapacidad?</label>
                <select name="inputDiscapacidad" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>SI</option>
                  <option>NO</option>
                  </select>
              </div>
              
              <div class="form-group">
                <label for="inputCDiscapacidad">Seleccione la discapacidad</label>
                <select name="inputCDiscapacidad" class="form-control custom-select">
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

              <div class="form-group">
                <label for="inputVictima">¿Es victima reconocidad por la UARIV?</label>
                <select name="inputVictima" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>SI</option>
                  <option>NO</option>
                  </select>
              </div>
              <div class="form-group">
                <label for="inputNregistroV">Ingrese Número Registro Unico de Victimas (RUV) </label>
                <input type="number" name="inputNregistroV" class="form-control">
              </div>
                   
                                
                 
                  <div class="form-group">
                    <label for="inputAmenaza">¿Cual es la situacion de riesgo?</label>
                    <select name="inputAmenaza" class="form-control custom-select"required>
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
                  </div>

                  <div class="form-group">
                    <label for="inputAmenazaC">¿Cual? </label>
                    <input type="text" name="inputAmenazaC" class="form-control">
                  </div>

                  <div class="form-group">
                    <label for="inputFHecho">¿Fecha del hecho? </label>
                    <input type="text" name="inputFHecho" class="form-control"required>
                  </div>

                  <div class="form-group">
                    <label for="inputMriesgo">Medio utilizado</label>
                    <select name="inputMriesgo" class="form-control custom-select"required>
                      <option selected disabled>Seleccione  opción</option>  
                      <option>Verbal</option>
                      <option>Escrita</option>
                      <option>Otra</option>
                      </select>
                  </div>
                  
                  <div class="form-group">
                    <label for="inputDMriesgo">Describa la materializacion del riesgo </label>
                    <input type="text" name="inputDMriesgo" class="form-control">
                  </div>


                  <div class="form-group">
                    <label for="inputAutores">Cuales son los presuntos autores?</label>
                    <select name="inputAutores" class="form-control custom-select"required>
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

                 
                  <div class="form-group">
                    <label for="inputAutoresC">Cual? </label>
                    <input type="text" name="inputAutoresC" class="form-control">
                  </div>

 

                  <div class="form-group">
                    <label for="inputPterritorio">¿Tienen presencia en su territorio?</label>
                    <select name="inputPterritorio" class="form-control custom-select">
                      <option selected disabled>Seleccione  opción</option>  
                      <option>SI</option>
                      <option>NO</option>
                      </select>
                  </div>


                  <div class="mb-3">
                  <label for="inputRHechos" class="form-label">Relato de los Hechos</label>
                  <textarea class="form-control" name="inputRHechos" rows="4"required></textarea>
                  </div>

              
              <div class="form-group">
                <label for="inputRemisionC">¿Se remitió el caso?</label>
                <select name="inputRemisionC" class="form-control custom-select"required>
                  <option selected disabled>Seleccione  opción</option>  
                  <option>SI</option>
                  <option>NO</option>
                  </select>
              </div>
              <div class="form-group">
                <label for="inputREntidad">Si el caso fue remitido, seleccione la entidad</label>
                <select name="inputREntidad" class="form-control custom-select">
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


              
              <div class="form-group">
                    <label for="inputOEntidad">Otra entidad</label>
                    <input type="text" name="inputOEntidad" class="form-control">
                  </div>

             

              <div class="form-group">
                <label for="inputAnexos">Relacione los documentos anexos</label>
                <textarea name="inputAnexos" class="form-control" rows="4"required></textarea>
              </div>

              <div class="mb-3">
              <label for="formFile" class="form-label">Anexos</label>
              <input class="form-control" type="file" name="formFile">
              </div>
              
              

              <div class="form-group">
                    <label for="inputNombreR">Nombre de quien reporta la Información </label>
                    <input type="text" name="inputNombreR" class="form-control">
                  </div>



              <div class="row">
            <div class="col-12">
          <a href="#" class="btn btn-secondary">Cancelar</a>
          
          <input type= "submit" name="enviar"class="btn btn-success float-right">
        </div>
        </div>   
            </div>
           
          </div>
         




        </div>
        <div class="col-md-6">
          <div class="card card-secondary">
            <div class="card-header">
              <h3 class="card-title">Formularío Otras Fuentes - Persona Jurídica</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="inputNorganizacion">¿Nombre de la Organización a la que pertenece?</label>
                <input type="text" name="inputNorganizacion" class="form-control">
              </div>
              <div class="form-group">
                <label for="inputRsocial">Razón Social de la Organización (Objeto) </label>
                <input type="text" name="inputRsocial" class="form-control">
              </div>
              <div class="form-group">
                <label for="inputPersoneria">Personaría Jurídica</label>
                <select name="inputPersoneria" class="form-control custom-select">
                  <option selected disabled>Seleccione opción </option>
                  <option>SI</option>
                  <option>NO</option>
                  </select>
              </div>

              <div class="form-group">
                <label for="inputNit">Número de NIT de la Organización </label>
                <input type="text" name="inputNit" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputDireccionOr">Dirección </label>
                <input type="text" name="inputDireccionOr" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputComunaO">Comuna o Territorio</label>
                <select name="inputComunaO" class="form-control custom-select">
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

              
              <div class="form-group">
                <label for="inputContacto">Número de Contacto de la Organización (Telefono / Celular) </label>
                <input type="text" name="inputContactoO" class="form-control">
              </div>
              <div class="form-group">
                <label for="inputCorreoO">Correo Electrónico </label>
                <input type="text" name="inputCorreoO" class="form-control">
              </div>

              
                </div>
            </div>
           
          </div>
          
           



        </div>
        </form>
      </div>
      <div class="row">
        <div class="col-6">
  
   
</form>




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