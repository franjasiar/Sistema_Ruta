<?php
include("conexion.php");

// Función para limpiar datos
function limpiarDato($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enviar'])) {
    // Limpiar y obtener los datos del formulario
    $fechaAtencion         = $_POST['inputFatencion'];
    $profesional           = $_POST['inputProfesional'];
    $medioAtencion         = $_POST['inputMatencion'];
    $nombre                = $_POST['inputNombreI'];
    $nombreIdentitario     = $_POST['NombreId'];
    $edad                  = $_POST['inputEdad'];
    $direccion             = $_POST['inputDireccion'];
    $barrio                = $_POST['inputBarrio'];
    $comuna                = $_POST['inputComuna'];
    $municipio             = $_POST['inputMunicipio'];
    $departamento          = $_POST['inputDepartamento'];
    $contacto              = $_POST['inputContacto'];
    $correo                = $_POST['inputCorreo'];
    $grupoEtnico           = $_POST['inputEtnico'];
    $otroGrupoEtnico       = $_POST['inputGEtnico'];
    $sexo                  = $_POST['inputSexo'];
    $otroSexo              = $_POST['inputOsexo'];
    $genero                = $_POST['inputGenero']; 
    $otroGenero            = $_POST['inputOgenero'];
    $ambito                = $_POST['inputAmbito'];
    $composicionFamiliar   = $_POST['inputCfamiliar'];
    $redApoyo              = $_POST['inputRapoyo'];
    $contactoEmergencia    = $_POST['inputContactoE'];
    $detalleAtencion       = $_POST['inputAtencion'];
    $gestiones             = $_POST['inputGestiones'];
    $recomendaciones       = $_POST['inputRecomendaciones'];
    $observaciones         = $_POST['inputObservaciones'];
    $horaInicio            = $_POST['inputinicio'];
    $horaCierre            = $_POST['inputcierre'];

    // Validación básica
    if (empty($nombre) || empty($fechaAtencion) || empty($profesional)) {
        echo "Error: Los campos obligatorios no pueden estar vacíos.";
        exit;
    }

    // Preparar y ejecutar consulta SQL segura
    $sql = "INSERT INTO tbl_psicosocial (
  `Fecha Atención`, `Profesional que Atiende`, `Medio de Atención`, `Nombre`, `Nombre Identitario`,
  `Edad`, `Dirección`, `Barrio`, `Comuna`, `Municipio`, `Departamento`, `Número de Contacto`,
  `Correo Electrónico`, `Grupo Étnico`, `Otro Grupo Étnico`, `Sexo`, `Otro Sexo`, `Género`,
  `Otro Género`, `Ámbito Liderazgo`, `Composición Familiar`, `Red de Apoyo`, `Contactos de Emergencia`,
  `Detalle Atención`, `Gestiones`, `Recomendaciones`, `Observaciones`, `Hora de Inicio`, `Hora de Cierre`
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param(
                       
            "sssssssssssssssssssssssssssss", // ← 29 's'
 
            $fechaAtencion, $profesional, $medioAtencion, $nombre, $nombreIdentitario,
            $edad, $direccion, $barrio, $comuna, $municipio, $departamento, $contacto, $correo,
            $grupoEtnico, $otroGrupoEtnico, $sexo, $otroSexo, $genero, $otroGenero,
            $ambito, $composicionFamiliar, $redApoyo,$contactoEmergencia, $detalleAtencion, $gestiones,             
            $recomendaciones, $observaciones, $horaInicio, $horaCierre); 



          error_reporting(E_ALL);
          mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
  

       
try {
    $stmt->execute();
    echo '<center><div class="alert alert-success" role="alert">
    <h4 class="alert-heading">¡BIEN HECHO!</h4>
    <p>Los datos del formato fueron insertados correctamente.</p>
    <hr>
    </div></center>';
} catch (mysqli_sql_exception $e) {
    echo "❌ Error al ejecutar la consulta: " . $e->getMessage();
}



        $stmt->close();
    } else {
        echo "❌ Error en la preparación de la consulta: " . $conn->error;
    }

    $conn->close();
} else {
    echo "Acceso no autorizado.";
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
        <a href="index.php" class="nav-link">Inicio</a>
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
            <h1>Complementar Caso - Atención Psicosocial</h1>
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
              <h3 class="card-title">Formulario Psicosocial</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            

<div class="card-body">



              ------------------------------------------ INTERVENCION PSICOSOCIAL INDIVIDUAL-------------------------------------
              <br>
              <br>
              <br>

            <div class="form-group">
                <label for="inputFatencion">Fecha de la atención</label>
                <input type="date" name="inputFatencion" class="form-control"placeholder="Dia/mes/año en que se realiza la atención"required>
              </div>

              <div class="form-group">
                <label for="inputProfesional">Nombre del profesional que atiende el caso</label>
                <input type="text" name="inputProfesional" class="form-control"placeholder="Nombre completo y profesión."required>
              </div>
                  
              <div class="form-group">
                <label for="inputMatencion">Medio de atención</label>
                <select name="inputMatencion" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>Presencial</option>
                  <option>Virtual</option>
                  <option>Otro</option>
                  </select>
              </div>     


            ------------------------------------------------ DATOS SOCIODEMOGRÁFICOS----------------------------------------------
            <br>
            <br>
            <br>


            <div class="form-group">
                <label for="inputNombreI">Nombre con que  se registra en el documento de identidad</label>
                <input type="text" name="inputNombreI" class="form-control"placeholder="Nombre completo del lider o lideresa atendido."required>
              </div>            
             
           <div class="form-group">
                <label for="NombreId">Nombre Identitario</label>
                <input type="text" name="NombreId" class="form-control"placeholder="Nombre con el que la persona se identifica">
              </div>          
              
                          
              <div class="form-group">
                <label for="inputEdad">Edad </label>
                <input type="number" name="inputEdad" class="form-control"required>
              </div>


              <div class="form-group">
                <label for="inputDireccion">Dirección de Residencia </label>
                <input type="text" name="inputDireccion" class="form-control"required>
              </div>

            
              <div class="form-group">
                <label for="inputBarrio">Barrio </label>
                <input type="text" name="inputBarrio" class="form-control"required>
              </div>
              
              <div class="form-group">
                <label for="inputComuna">Comuna o Territorio</label>
                <select name="inputComuna" class="form-control custom-select"required>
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
                <label for="inputMunicipio">Municipio </label>
                <input type="text" name="inputMunicipio" class="form-control"required>
              </div>
 
              <div class="form-group">
                <label for="inputDepartamento">Seleccione el Departamento</label>
                <select name="inputDepartamento" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>Amazonas</option> 
                  <option>Antioquía</option>
                  <option>Arauca</option> 
                  <option>Atlántico</option>
                  <option>Bolívar</option>
                  <option>Boyacá</option>
                  <option>Caldas</option>
                  <option>Caquetá</option>
                  <option>Casanare</option>
                  <option>Cauca</option>
                  <option>Cesar</option>
                  <option>Chocó</option>
                  <option>Córdoba</option>
                  <option>Cundinamarca</option>
                  <option>Guainía</option>
                  <option>Guaviare</option>
                  <option>Huila</option>
                  <option>La Guajira</option>
                  <option>Magdalena</option>
                  <option>Meta</option>
                  <option>Nariño</option>
                  <option>Norte de Santander</option>
                  <option>Putumayo</option>
                  <option>Quindío</option>
                  <option>Risaralda</option>
                  <option>San Andrés y Providencia</option>
                  <option>Santander</option>
                  <option>Sucre</option>
                  <option>Tolima</option>
                  <option>Valle del Cauca</option>
                  <option>Vaupés</option>
                  <option>Vichada</option>                
                  </select>
              </div>


              <div class="form-group">
                <label for="inputContacto">Numero de Contacto (Telefono / Celular) </label>
                <input type="number" name="inputContacto" class="form-control"required>
              </div>
              
                                
              <div class="form-group">
                <label for="inputCorreo">Correo Electronico </label>
                <input type="text" name="inputCorreo" class="form-control"required>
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

              
                  <div class="mb-3">
                  <label for="inputAmbito" class="form-label">Ambito en el que desarrolla su liderazgo</label>
                  <textarea class="form-control" name="inputAmbito" rows="4"required></textarea>
                  </div>
              
              


                  --------------------------------------------INFORMACIÓN VINCULAR-------------------------------------------------

                  <br>
                  <br>
                  <br>


                  Identificación de las personas con las que vive, parentezco, relación con ellas y ellos, edades de las personas con las que vive, condición de 
                  cuidadora cuidador de (niños, niñas, adolescentes, adultos mayores, persona en condición de discapacidad)."

                  <br>
                  <br>

                  <div class="mb-3">
                  <label for="inputCfamiliar" class="form-label">Composicion familiar </label>
                  <textarea class="form-control" name="inputCfamiliar" rows="4"required>  </textarea>
                 
                  </div>  
              
                  Especificar las personas que conforman su red de 
                  apoyo (nombres y números de contacto)
                  <div class="mb-3">
                  <label for="inputRapoyo" class="form-label">Red de apoyo </label>
                  <textarea class="form-control" name="inputRapoyo" rows="4"required>  </textarea>
                  
                  </div>  

                  Es importante especificar por lo menos dos contactos en casos de emergencia 
                  (nombre, parentezco, número de contacto)
                  <div class="mb-3">
                  <label for="inputContactoE" class="form-label">Contactos de emergencia </label>
                  <textarea class="form-control" name="inputContactoE" rows="4"required>  </textarea>
                  
                  </div>  

 

                  ---------------------------------------------- DATOS DE LA ATENCIÓN------------------------------------------------
                  <br>
                  <br>
                  
           
                  
                  Describir de manera detallada lo sucedido durante la atención.  
                  
                  <br>
                  <br>

                  <div class="mb-3">
                  <label for="inputAtencion" class="form-label">Desarrollo de la Atención </label>
                  <textarea class="form-control" name="inputAtencion" rows="4"required>  </textarea>
                  
                  </div>  

                  

          

                  <div class="mb-3">
                  <label for="inputGestiones" class="form-label">Gestiones adelantadas</label>
                  <textarea class="form-control" name="inputGestiones" rows="4"placeholder="Indicar si se remite a otras entidades (activación de rutas integrales de salud y salud mental, remisión a)"required></textarea>
                  </div>
              
              
                  Se deja fijo esta nota: Se orienta a la persona sobre la importancia de hacer efectivas las remisiones del profesional que atiende la situación. 
                  Adicionalmente, se hizo claridad del seguimiento que se realizará. 
                  <div class="mb-3">
                  <label for="inputRecomendaciones" class="form-label">Recomendaciones </label>
                  <textarea class="form-control" name="inputRecomendaciones" rows="4"required>  </textarea>
                  </div> 
              


                  Indicarlas aquellas particularidades o detalles que son importantes para brindar una atención psicosocial humanizada, por ejemplo, indicar si tiene 
                  algún tipo de discapacidad, si hay personas a su cargo, etc. En caso de que no hayan observaciones adicionales se debe poner "N/A" o No aplica. 

                  <div class="mb-3">
                  <label for="inputObservaciones" class="form-label">Observaciones </label>
                  <textarea class="form-control" name="inputObservaciones" rows="4"required>  </textarea>
                  </div> 

                

                 <div class="form-group">
                <label for="inputinicio">Hora de Inicio </label>
                <input type="time" name="inputinicio" class="form-control"required>
                </div>

                
                  
                <div class="form-group">
                <label for="inputcierre">Hora de Cierre </label>
                <input type="time" name="inputcierre" class="form-control"required>
                </div>
             

  

              
                  <div class="row">
            <div class="col-12">
          <a href="#" class="btn btn-secondary">Cancelar</a>
          

          <a href="compromiso.php" class="btn btn-primary"Primary>Compromiso</a>
          <a href="remision.php" class="btn btn-warning"Primary>Remisión </a>
          
          
          
        </div>
        </div>   
            </div>
           
          </div>
         
           <input type= "submit" name="enviar"class="btn btn-success float-right> 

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