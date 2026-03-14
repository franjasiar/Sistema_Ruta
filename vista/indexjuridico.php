<?php
include("conexion.php");

function limpiarDato($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha_recepcion = limpiarDato($_POST['fecha_recepcion'] ?? ''); 
    $realizo_proceso = limpiarDato($_POST['realizo_proceso'] ?? ''); 
    $entidad = limpiarDato($_POST['entidad'] ?? ''); 
    $nombre_organizacion = limpiarDato($_POST['nombre_organizacion'] ?? ''); 
    $razon_social = limpiarDato($_POST['razon_social'] ?? '');
    $personeria_juridica = limpiarDato($_POST['personeria_juridica'] ?? ''); 
    $nit = limpiarDato($_POST['nit'] ?? '');
    $correo_organizacion = limpiarDato($_POST['correo_organizacion'] ?? '');
    $direccion_organizacion = limpiarDato($_POST['direccion_organizacion'] ?? '');
    $territorio = limpiarDato($_POST['territorio'] ?? ''); 
    $municipio_organizacion = limpiarDato($_POST['municipio_organizacion'] ?? '');
    $departamento_organizacion = limpiarDato($_POST['departamento_organizacion'] ?? '');
    $telefono_organizacion = limpiarDato($_POST['telefono_organizacion'] ?? '');
    $nombre = limpiarDato($_POST['nombre'] ?? ''); 
    $nombre_identitario = limpiarDato($_POST['nombre_identitario'] ?? '');
    $numero_identificacion = limpiarDato($_POST['numero_identificacion'] ?? ''); 
    $genero = limpiarDato($_POST['genero'] ?? ''); 
    $otro_genero = limpiarDato($_POST['otro_genero'] ?? '');
    $sexo = limpiarDato($_POST['sexo'] ?? ''); 
    $otro_sexo = limpiarDato($_POST['otro_sexo'] ?? '');
    $direccion = limpiarDato($_POST['direccion'] ?? ''); 
    $comuna = limpiarDato($_POST['comuna'] ?? ''); 
    $municipio = limpiarDato($_POST['municipio'] ?? ''); 
    $departamento = limpiarDato($_POST['departamento'] ?? ''); 
    $contacto = limpiarDato($_POST['contacto'] ?? ''); 
    $email = limpiarDato($_POST['email'] ?? ''); 
    $fecha = limpiarDato($_POST['fecha'] ?? ''); 
    $estado_civil = limpiarDato($_POST['estado_civil'] ?? ''); 
    $otro_estado_civil = limpiarDato($_POST['otro_estado_civil'] ?? ''); 
    $grupo_etnico = limpiarDato($_POST['grupo_etnico'] ?? '');
    $otro_grupo_etnico = limpiarDato($_POST['otro_grupo_etnico'] ?? ''); 
    $discapacidad = limpiarDato($_POST['discapacidad'] ?? ''); 
    $descripcion_discapacidad = limpiarDato($_POST['descripcion_discapacidad'] ?? ''); 
    $victima = limpiarDato($_POST['victima'] ?? ''); 
    $numero_registro_victima = limpiarDato($_POST['numero_registro_victima'] ?? ''); 
    $residente = limpiarDato($_POST['residente'] ?? '');
    $parentesco = limpiarDato($_POST['parentesco'] ?? ''); 
    $edad = limpiarDato($_POST['edad'] ?? ''); 
    $situacion_riesgo = limpiarDato($_POST['situacion_riesgo'] ?? ''); 
    $fecha_del_hecho = limpiarDato($_POST['fecha_del_hecho'] ?? ''); 
    $medio_usado = limpiarDato($_POST['medio_usado'] ?? ''); 
    $materializacion = limpiarDato($_POST['materializacion'] ?? ''); 
    $presuntos_autores = limpiarDato($_POST['presuntos_autores'] ?? '');
    $presencia_en_territorio = limpiarDato($_POST['presencia_en_territorio'] ?? ''); 
    $hechos = limpiarDato($_POST['hechos'] ?? ''); 
    $remision_caso = limpiarDato($_POST['remision_caso'] ?? ''); 
    $entidad_remision = limpiarDato($_POST['entidad_remision'] ?? ''); 
    $seguimiento = limpiarDato($_POST['seguimiento'] ?? ''); 
    $fecha_respuesta = limpiarDato($_POST['fecha_respuesta'] ?? '');
    $orientacion_psicosocial = limpiarDato($_POST['orientacion_psicosocial'] ?? ''); 
    $relacion_anexos = limpiarDato($_POST['relacion_anexos'] ?? ''); 
    //$proteccion_datos =limpiarDato($_POST['proteccion_datos'] ?? '');
    $proteccion_datos = isset($_POST['proteccion_datos']) ? '1' : '0';



    // Forzar conversiones seguras de valores numéricos
$numero_registro_victima = is_numeric($numero_registro_victima) ? (int)$numero_registro_victima : null;
$proteccion_datos = is_numeric($proteccion_datos) ? (int)$proteccion_datos : null;
$edad = is_numeric($edad) ? (int)$edad : null;

    
    // Lista de columnas (sin coma al final)
$sql = "INSERT INTO formulario (
    fecha_recepcion, realizo_proceso, entidad, nombre_organizacion, razon_social, personeria_juridica, nit,
    correo_organizacion, direccion_organizacion, territorio, municipio_organizacion, departamento_organizacion,
    telefono_organizacion, nombre, nombre_identitario, numero_identificacion, genero, otro_genero, sexo, otro_sexo,
    direccion, comuna, municipio, departamento, contacto, email, fecha, estado_civil, otro_estado_civil, grupo_etnico,
    otro_grupo_etnico, discapacidad, descripcion_discapacidad, victima, numero_registro_victima, residente,
    parentesco, edad, situacion_riesgo, fecha_del_hecho, medio_usado, materializacion, presuntos_autores,
    presencia_en_territorio, hechos, remision_caso, entidad_remision, seguimiento, fecha_respuesta,
    orientacion_psicosocial, relacion_anexos, anexos, proteccion_datos
) VALUES (
    ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,
    ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,
    ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,
    ?,?,?,?,?,?,?,?
)";


var_dump($_POST['fecha_recepcion']);

// Preparar la consulta
$stmt = $conn->prepare($sql);

if ($stmt) {
    
    $stmt->bind_param(
    'sssssssssssssssissssssssssssssssssississsssssssssssbs' , // 53 campos: s=string, i=int, b=blob
    $fecha_recepcion, $realizo_proceso, $entidad, $nombre_organizacion, $razon_social, $personeria_juridica,
    $nit, $correo_organizacion, $direccion_organizacion, $territorio, $municipio_organizacion, $departamento_organizacion, 
    $telefono_organizacion, $nombre, $nombre_identitario, $numero_identificacion, $genero, $otro_genero, $sexo,
    $otro_sexo, $direccion, $comuna, $municipio, $departamento, $contacto, $email, $fecha, $estado_civil, $otro_estado_civil,
    $grupo_etnico, $otro_grupo_etnico, $discapacidad, $descripcion_discapacidad, $victima, $numero_registro_victima, $residente, 
    $parentesco, $edad, $situacion_riesgo, $fecha_del_hecho, $medio_usado, $materializacion, $presuntos_autores, $presencia_en_territorio,
    $hechos, $remision_caso, $entidad_remision, $seguimiento, $fecha_respuesta, $orientacion_psicosocial, $relacion_anexos,
    $anexos,
    $proteccion_datos
);



       $anexos = null;
if (isset($_FILES['anexos']) && $_FILES['anexos']['error'] === UPLOAD_ERR_OK) {
    $anexos = file_get_contents($_FILES['anexos']['tmp_name']);
}
 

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






        <form form method="POST" enctype="multipart/form-data">


                    <section class="content">
                          <div class="row">
                            <div class="col-md-6">
                              <div class="card card-primary">
                                <div class="card-header">
                                  <h3 class="card-title">Formulario Jurídico </h3>

                                  <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                      <i class="fas fa-minus"></i>
                                    </button>
                                  </div>
                                  
                                </div>
                                

                    <div class="card-body">





  
              <div class="form-group">
                <div class="form-group">
                <label for="fecha_recepcion">Fecha de Recepción</label>
                <input type="date" name="fecha_recepcion" class="form-control"required>
              </div>

              <br>
              <br>
            

     ----------------------------------------------------DATOS ORGANIZACIÓN----------------------------------------------------
              <br>
              <br>
              <br>

              


              <div class="form-group">
                              <label for="realizo_proceso">Realizó algún proceso frente alguna entidad del Estado?  </label>
                              <select name="realizo_proceso" class="form-control custom-select">
                                <option selected disabled>Seleccione la opcion </option>
                                <option>SI</option>
                                <option>NO</option>
                                </select>
                            </div>


                <div class="form-group">
                <label for="entidad">Cual?</label>
                <input type="text" name="entidad" class="form-control">
                </div>

                <div class="form-group">
                <label for="nnombre_organizacion">Nombre de la Organizacion a la que Pertenece</label>
                <input type="text" name="nombre_organizacion" class="form-control">
                </div>


                  
                <div class="form-group">
                <label for="razon_social">Razón Social de la Organización</label>
                <input type="text" name="rsocrazon_social" class="form-control">
                </div>
                 

                 
                 <div class="form-group">
                <label for="personeria_juridica">Personería Juridica</label>
                <select name="personeria_juridica" class="form-control custom-select">
                  <option selected disabled>Seleccione la opcion </option>
                  <option>SI</option>
                  <option>NO</option>
                  </select>
                </div>


                
                  <div class="form-group">
                <label for="nit">Número NIT de la Organización</label>
                <input type="text" name="nit" class="form-control">
                </div>
                    
                    
                    <div class="form-group">
                <label for="correo_organizacion">Correo Electrónico Organización</label>
                <input type="email" name="correo_organizacion" class="form-control">
                </div>
                     
                  
                  <div class="form-group">
                              <label for="direccion_organizacion">Dirección</label>
                              <input type="text" name="direccion_organizacion" class="form-control">
                            </div>

                            
                            <div class="form-group">
                              <label for="territorio">Comuna o Territorio</label>
                              <select name="territorio" class="form-control custom-select">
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
                              <label for="municipio_organizacion">Municipio </label>
                              <input type="text" name="municipio_organizacion" class="form-control">
                            </div>

                            <div class="form-group">
                              <label for="departamento_organizacion">Seleccione el Departamento</label>
                              <select name="departamento_organizacion" class="form-control custom-select">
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
                              <label for="telefono_organizacion">Numero de Contacto (Telefono / Celular) </label>
                              <input type="text" name="telefono_organizacion" class="form-control">
                            </div>
                            

             <br>
              <br>


        -------------------------------------------------------PERSONA NATURAL------------------------------------------------------
              <br>
              <br>
              <br>




              
              
              <div class="form-group">
                <label for="nombre">Nombre Completo</label>
                <input type="text" name="nombre" class="form-control"required>
              </div>

              <div class="form-group">
                <label for="nombre_identitario">Nombre Identitario</label>
                <input type="text" name="nombre_identitario" class="form-control">
              </div>

              <div class="form-group">
                <label for="numero_identificacion">Numero de Identificación </label>
                <input type="number" name="numero_identificacion" class="form-control"required>
              </div>
              
              <div class="form-group">
                <label for="genero">Género</label>
                <select name="genero" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>Masculino</option>
                  <option>Femenino</option>
                  <option>Otro</option>
                  </select>
              </div>

              <div class="form-group">
                <label for="otro_genero">Cual otro género </label>
                <input type="text" name="otro_genero" class="form-control">
              </div>

              <div class="form-group">
                <label for="sexo">Sexo</label>
                <select name="sexo" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>Masculino</option>
                  <option>Femenino</option>
                  <option>Intersexual</option>
                  </select>
                </div>

                <div class="form-group">
                <label for="otro_sexo">Cual otro Sexo </label>
                <input type="text" name="otro_sexo" class="form-control">
              </div>

              <div class="form-group">
                <label for="direccion">Dirección de Residencia </label>
                <input type="text" name="direccion" class="form-control"required>
              </div>

              
              <div class="form-group">
                <label for="comuna">Comuna o Territorio</label>
                <select name="comuna" class="form-control custom-select"required>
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
                <label for="municipio">Municipio </label>
                <input type="text" name="municipio" class="form-control"required>
              </div>

              <div class="form-group">
                <label for="departamento">Seleccione el Departamento</label>
                <select name="departamento" class="form-control custom-select"required>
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
                <label for="contacto">Numero de Contacto (Telefono / Celular) </label>
                <input type="number" name="contacto" class="form-control"required>
              </div>
              
                                
              <div class="form-group">
                <label for="email">Correo Electronico </label>
                <input type="email" name="email" class="form-control"required>
              </div>

              
              <div class="form-group">
                <label for="fecha">Fecha de Nacimiento </label>
                <input type="date" name="fecha" class="form-control"required>
              </div>
              
              <div class="form-group">
                <label for="estado_civil">Estado Civil</label>
                <select name="estado_civil" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>Soltero (a)</option>
                  <option>Casado (a)</option>
                  <option>Union Libre</option>
                  <option>Otro</option>        
                </select>
              </div>
              <div class="form-group">
                <label for="otro_estado_civil">Cual </label>
                <input type="text" name="otro_estado_civil" class="form-control">
              </div>

              <div class="form-group">
                <label for="grupo_etnico">¿Se reconoce dentro de un grupo etnico?</label>
                <select name="grupo_etnico" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>  
                  <option>SI</option>
                  <option>NO</option>   
                </select>
              </div>




              <div class="form-group">
                <label for="otro_grupo_etnico">Describa cual Grupo Etnico </label>
                <input type="text" name="otro_grupo_etnico" class="form-control">
              </div>
              <div class="form-group">
                <label for="discapacidad">¿Tiene alguna discapacidad?</label>
                <select name="discapacidad" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>SI</option>
                  <option>NO</option>
                  </select>
              </div>
              
             

              <div class="form-group">
                <label for="descripcion_discapacidad">Seleccione la discapacidad</label>
                <select name="descripcion_discapacidad" class="form-control custom-select">
                      <option selected disabled>Seleccione  opción</option>  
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
                <label for="victima">¿Es victima reconocida?</label>
                <select name="victima" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>SI</option>
                  <option>NO</option>
                  </select>
              </div>

              <div class="form-group">
                <label for="numero_registro_victima">Ingrese Número Registro Unico de Victimas (RUV) </label>
                <input type="text" name="numero_registro_victima" class="form-control">
              </div>
                   
              

              ------Información del nucleo familiar  (Personas con las que vive en el momento de los hechos)------
                   <br>
                   <br>

                    <div class="form-group">
                    <label for="residente">Nombre</label>
                    <input type="text" name="residente" class="form-control">
                  </div>


                <div class="form-group">
                <label for="parentesco">Parentesco</label>
                <select name="parentesco" class="form-control custom-select">
                   <option selected disabled>Seleccione  opción</option>  
                      <option>Padre</option>
                      <option>Madre</option>
                      <option>Hijo (a)</option>
                      <option>Hermano (a)</option>
                      <option>Abuelo(a)</option>
                      <option>Nieto(a)</option>
                      <option>Primo (a)</option>
                      <option>Tío (a)</option>
                      <option>Sobrino(a)</option>
                      <option>Hermano (a)</option>
                      </select>
              </div>

                    <div class="form-group">
                    <label for="edad">Edad </label>
                    <input type="number" name="edad" class="form-control">
                  </div>


                 

                 --------------------------------------------------------------------------------------------------------------------------------------
                 --------------------------------------------------------------------------------------------------------------------------------------
                 <br>
                <br>








                  <div class="form-group">
                    <label for="situacion_riesgo">¿Cúal es la situación de riesgo? </label>
                    <input type="text" name="situacion_riesgo" class="form-control"required>
                  </div>
                  <div class="form-group">
                    <label for="fecha_del_hecho">¿Fecha del hecho? </label>
                    <input type="date" name="fecha_del_hecho" class="form-control"required>
                  </div>
                  <div class="form-group">
                    <label for="medio_usado">Medio utilizado</label>
                    <select name="medio_usado" class="form-control custom-select"required>
                      <option selected disabled>Seleccione  opción</option>  
                      <option>Verbal</option>
                      <option>Escrita</option>
                      <option>Otra</option>
                      </select>
                  </div>
                  
                  <div class="form-group">
                    <label for="materializacion">Describa la materializacion del riesgo </label>
                    <input type="text" name="materializacion" class="form-control"required>
                  </div>

                  <div class="form-group">
                    <label for="presuntos_autores">Presuntos autores </label>
                    <input type="text" name="presuntos_autores" class="form-control">
                  </div>

                  <div class="form-group">
                    <label for="presencia_en_territorio">¿Tienen presencia en su territorio?</label>
                    <select name="presencia_en_territorio" class="form-control custom-select"required>
                      <option selected disabled>Seleccione  opción</option>  
                      <option>SI</option>
                      <option>NO</option>
                      <option>No tiene conocimiento</option>
                      </select>
                  </div>


                  <div class="mb-3">
                  <label for="hechos" class="form-label">Relato de los Hechos</label>
                  <textarea class="form-control" name="hechos" rows="4"required></textarea>
                  </div>

              
              <div class="form-group">
                <label for="remision_caso">¿Se remitió el caso?</label>
                <select name="remision_caso" class="form-control custom-select"required>
                  <option selected disabled>Seleccione  opción</option>  
                  <option>SI</option>
                  <option>NO</option>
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
                  <option>Gobernación</option>
                  <option>Otras</option>
                  </select>
              </div>


              
              <div class="mb-3">
                  <label for="seguimiento" class="form-label">Describa el seguimiento al caso</label>
                  <textarea class="form-control" name="seguimiento" rows="4"></textarea>
                  </div>

                

              <div class="form-group">
                <label for="fecha_respuesta">Fecha Respuesta </label>
                <input type="date" name="fecha_respuesta" class="form-control">
              </div>

              <div class="form-group">
                <label for="orientacion_psicosocial">¿Requiere Orientación Psicosocial?</label>
                <select name="orientacion_psicosocial" class="form-control custom-select"required>
                  <option selected disabled>Seleccione Opción</option>
                  <option>SI</option>
                  <option>NO</option>
                  </select>
              </div>

              
              <div class="mb-3">
                  <label for="relacion_anexos" class="form-label">Relacione los documentos anexos</label>
                  <textarea class="form-control" name="relacion_anexos" rows="4"></textarea>
                  </div>


              
              <div class="mb-3">
              <label for="anexos" class="form-label">Anexos</label>
              <input class="form-control" type="file" name="anexos">
              </div>



                <div class="col-md-4">
                <label for="validationCustomUsername" class="form-label">Anexos</label>
                <div class="input-group has-validation">
                  <span class="input-group-text" id="inputGroupPrepend">URL</span>
                  <input type="text" class="form-control" id="validationCustomUsername" aria-describedby="inputGroupPrepend" required>
                  <div class="invalid-feedback">
                    Please choose a username.
                  </div>
                </div>
              </div>


              
              <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" name="proteccion_datos"required>
              <label class="form-check-label" for="proteccion_datos">
              Se garantiza que  los datos consignados en este formato son veraces y serán 
              tratados de acuerdo a la Ley 1581 del 2012 de Protección de Datos Personales 
                </label>
                </div>
              <div class="row">
            <div class="col-12">
          <a href="#" class="btn btn-secondary">Cancelar</a>
          
          <a href="formulario_psicosocial.php" class="btn btn-warning"Primary>Orientación Psicosocial </a>                  
        </div>
        </div>   
            </div>
           
          </div>
         
        </div>
        
</form>
            
 <input type= "submit" name="enviar"class="btn btn-success float-right">

 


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
