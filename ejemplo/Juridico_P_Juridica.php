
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
        <a href="../../index3.html" class="nav-link">Inicio</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contacto</a>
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
    <a href="../../index3.html" class="brand-link">
      <img src="../../dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Ruta de Atención</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Francisco Javier Sinisterra</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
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



  
<?php

    $servidor = "localhost";
    $usuario = "root";
    $clave = "";
    $bd = "juridico";

    $conexion = mysqli_connect ($servidor, $usuario, $clave, $bd )

?>


<form method="post">




</div>
        <div class="row">
        <div class="col-md-6">
          <div class="card card-secondary">
            <div class="card-header">
              <h3 class="card-title">Formularío Juridico - Persona Jurídica</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="inputNorganizacion">¿Nombre de la Organización a la que pertenece?</label>
                <input type="text" name="inputNorganizacion" class="form-control"required>
              </div>
              <div class="form-group">
                <label for="inputRSocial">Razón Social de la Organización (Objeto) </label>
                <input type="text" name="inputRSocial" class="form-control">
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
                <label for="inputDireccionO">Dirección </label>
                <input type="text" name="inputDireccionO" class="form-control">
              </div>
              <div class="form-group">
                <label for="inputComunaO">Comuna o Territorio</label>
                <select name="inputComunaO" class="form-control custom-select"required>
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
                <label for="inputMunicipioO">Municipio </label>
                <input type="text" name="inputMunicipioO" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputDepartamentoO">Seleccione el Departamento</label>
                <select name="inputDepartamentoO" class="form-control custom-select"required>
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
                <label for="inputContactoO">Número de Contacto de la Organización (Telefono / Celular) </label>
                <input type="text" name="inputContactoO" class="form-control">
              </div>
              <div class="form-group">
                <label for="inputCorreoO">Correo Electrónico </label>
                <input type="text" name="inputCorreoO" class="form-control"required>
              </div>
              <div class="form-group">
                <label for="inputNit">Numero de NIT de la Organización </label>
                <input type="text" name="inputNit" class="form-control">
              </div>
              <div class="form-group">
                    <label for="inputAmenaza">¿Cúal es la Amenaza? </label>
                    <input type="text" name="inputAmenaza" class="form-control"required>
                  </div>
                  <div class="form-group">
                    <label for="inputFAmenazaO">¿Fecha de la Amenaza? </label>
                    <input type="text" name="inputFAmenazaO" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="inputMRiesgoO">Materialización del Riesgo</label>
                    <select name="inputMRiesgoO" class="form-control custom-select"required>
                      <option selected disabled>Seleccione  opción</option>  
                      <option>Verbal</option>
                      <option>Escrita</option>
                      <option>Otra</option>
                      </select>
                  </div>
                  <div class="form-group">
                    <label for="inputDMRiesgoO">Describa la materializacion del riesgo </label>
                    <input type="text" name="inputDMRiesgoO" class="form-control">
                  </div>
              <div class="form-group">
                <label for="inputRHechosO">Relato de los Hechos</label>
                <textarea name="inputRHechosO" class="form-control" rows="4"required></textarea>
              </div>
              <div class="form-group">
                <label for="inputRemisionO">¿Se remitió el caso?</label>
                <select name="inputRemisionO" class="form-control custom-select"required>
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
                  <option>Otras</option>
                  </select>
              </div>
              <div class="form-group">
                <label for="inputSeguimientoO">Describa el seguimiento al caso</label>
                <textarea name="inputSeguimientoO" class="form-control" rows="4"></textarea>
              </div>
              <div class="form-group">
                <label for="inputFRespuestaO">Fecha Respuesta </label>
                <input type="text" name="inputFRespuestaO" class="form-control">
              </div>
                               
              <div class="form-group">
                <label for="inputAnexosO">Relacione los documentos anexos</label>
                <textarea name="inputAnexosO" class="form-control" rows="4"></textarea>
              </div>

              <div class="mb-3">
              <label for="formFile" class="form-label">Anexos</label>
              <input class="form-control" type="file" name="AnexosO">
              </div>
              
              <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" name="PdatosO"required>
              <label class="form-check-label" for="PdatosO">
              Se garantiza que  los datos consignados en este formato son veraces y serán 
              tratados de acuerdo a la Ley 1581 del 2012 de Protección de Datos Personales 
                </label>
                </div>
            </div>
           
          </div>
          
          <div class="col-12">
          <a href="#" class="btn btn-secondary">Cancelar</a>
          <a href="indext.php" class="btn btn-primary">Persona Natural</a>
          
          
        </div>

        

        </div>
        </form>
        </div>
  
<input type= "submit" name="enviar"class="btn btn-success float-right>

<?php

  if(isset($_POST['enviar'])){
      
   

      ////Variables Formulario Persona Juridica

      $inputNorganizacion = $_POST['inputNorganizacion'];
      $inputRSocial = $_POST['inputRSocial'];
      $inputPersoneria = $_POST['inputPersoneria'];
      $inputDireccionO = $_POST['inputDireccionO'];
      $inputComunaO = $_POST['inputComunaO'];
      $inputMunicipioO = $_POST['inputMunicipioO'];
      $inputDepartamentoO = $_POST['inputDepartamentoO'];
      $inputContactoO = $_POST['inputContactoO'];
      $inputCorreoO = $_POST['inputCorreoO'];
      $inputNit = $_POST['inputNit'];
      $inputAmenaza = $_POST['inputAmenaza'];
      $inputFAmenazaO = $_POST['inputFAmenazaO'];
      $inputMRiesgoO = $_POST['inputMRiesgoO'];
      $inputDMRiesgoO = $_POST['inputDMRiesgoO'];
      $inputRHechosO = $_POST['inputRHechosO'];
      $inputRemisionO = $_POST['inputRemisionO'];
      $inputREntidad = $_POST['inputREntidad'];
      $inputSeguimientoO = $_POST['inputSeguimientoO'];
      $inputFRespuestaO = $_POST['inputFRespuestaO'];
      $inputAnexosO = $_POST['inputAnexosO'];
      $AnexosO = $_POST['AnexosO'];
      $PdatosO = $_POST['PdatosO'];




      $insertar = "INSERT INTO TBL_P_Juridica Values ('$inputNorganizacion','$inputRSocial','$inputPersoneria','$inputDireccionO','$inputComunaO','$inputMunicipioO','$inputDepartamentoO','$inputContactoO',
        '$inputCorreoO','$inputNit','$inputAmenaza','$inputFAmenazaO', '$inputMRiesgoO','$inputDMRiesgoO','$inputRHechosO','$inputRemisionO','$inputREntidad','$inputSeguimientoO',
        '$inputFRespuestaO','$inputAnexosO','$AnexosO','$PdatosO','')";




      $conexion = mysqli_query($conexion,$insertar);

       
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