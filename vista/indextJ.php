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


<?php

    $servidor = "localhost";
    $usuario = "root";
    $clave = "";
    $bd = "juridico";

    $conexion = mysqli_connect ($servidor, $usuario, $clave, $bd )

?>




<form>
        <form method="post">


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





  





     ----------------------------------------------------DATOS ORGANIZACIÓN----------------------------------------------------
              <br>
              <br>
              <br>

              <div class="form-group">
                

              <div class="form-group">
                <label for="fecha_recepcion">Fecha de Recepción</label>
                <input type="text" name="fecha_recepcion" class="form-control"placeholder="Dia/mes/año en que se realiza la atención">
              </div>


              <div class="form-group">
                              <label for="rproceso">Realizó algún proceso frente alguna entidad del Estado?  </label>
                              <select name="rproceso" class="form-control custom-select">
                                <option selected disabled>Seleccione la opcion </option>
                                <option>SI</option>
                                <option>NO</option>
                                </select>
                            </div>


                <div class="form-group">
                <label for="oentidad">Cual?</label>
                <input type="text" name="oentidad" class="form-control">
                </div>

                <div class="form-group">
                <label for="norganizacion">Nombre de la Organizacion a la que Pertenece</label>
                <input type="text" name="norganizacion" class="form-control">
                </div>


                  
                <div class="form-group">
                <label for="rsocial">Razón Social de la Organización</label>
                <input type="text" name="rsocial" class="form-control">
                </div>
                 

                 
                 <div class="form-group">
                <label for="pjuridica">Personería Juridica</label>
                <select name="pjuridica" class="form-control custom-select">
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
                <label for="corganizacion">Correo Electrónico Organización</label>
                <input type="email" name="corganizacion" class="form-control">
                </div>
                     
                  
                  <div class="form-group">
                              <label for="dorganizacion">Dirección</label>
                              <input type="text" name="dorganizacion" class="form-control">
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
                              <label for="munorganizacion">Municipio </label>
                              <input type="text" name="munorganizacion" class="form-control">
                            </div>

                            <div class="form-group">
                              <label for="deporganizacion">Seleccione el Departamento</label>
                              <select name="deporganizacion" class="form-control custom-select">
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
                              <label for="torganizacion">Numero de Contacto (Telefono / Celular) </label>
                              <input type="text" name="torganizacion" class="form-control">
                            </div>
                            




        -------------------------------------------------------PERSONA NATURAL------------------------------------------------------
              <br>
              <br>
              <br>




              
              
              <div class="form-group">
                <label for="inputNombre">Nombre Completo</label>
                <input type="text" name="inputNombre" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputNombreI">Nombre Identitario</label>
                <input type="text" name="inputNombreI" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputIdentificacion">Numero de Identificación </label>
                <input type="number" name="inputIdentificacion" class="form-control">
              </div>
              
              <div class="form-group">
                <label for="inputGenero">Género</label>
                <select name="inputGenero" class="form-control custom-select">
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
                <select name="inputSexo" class="form-control custom-select">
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
                <label for="inputDireccion">Dirección de Residencia </label>
                <input type="text" name="inputDireccion" class="form-control">
              </div>

              
              <div class="form-group">
                <label for="inputComuna">Comuna o Territorio</label>
                <select name="inputComuna" class="form-control custom-select">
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
                <input type="text" name="inputMunicipio" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputDepartamento">Seleccione el Departamento</label>
                <select name="inputDepartamento" class="form-control custom-select">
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
                <input type="text" name="inputContacto" class="form-control">
              </div>
              
                                
              <div class="form-group">
                <label for="inputCorreo">Correo Electronico </label>
                <input type="email" name="inputCorreo" class="form-control">
              </div>

              
              <div class="form-group">
                <label for="inputFechaN">Fecha de Nacimiento </label>
                <input type="text" name="inputFechaN" class="form-control">
              </div>
              
              <div class="form-group">
                <label for="inputEstado">Estado Civil</label>
                <select name="inputEstado" class="form-control custom-select">
                  <option selected disabled>Seleccione la opcion </option>
                  <option>Soltero (a)</option>
                  <option>Casado (a)</option>
                  <option>Union Libre</option>
                  <option>Otro</option>        
                </select>
              </div>
              <div class="form-group">
                <label for="inputCual">Cual </label>
                <input type="text" name="inputCual" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputEtnico">¿Se reconoce dentro de un grupo etnico?</label>
                <select name="inputEtnico" class="form-control custom-select">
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
                <select name="inputDiscapacidad" class="form-control custom-select">
                  <option selected disabled>Seleccione la opcion </option>
                  <option>SI</option>
                  <option>NO</option>
                  </select>
              </div>
              
              <div class="form-group">
                <label for="inputCdiscapacidad">Seleccione la discapacidad</label>
                <select name="inputCdiscapacidad" class="form-control custom-select">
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
                <label for="inputVictima">¿Es victima reconocida?</label>
                <select name="inputVictima" class="form-control custom-select">
                  <option selected disabled>Seleccione la opcion </option>
                  <option>SI</option>
                  <option>NO</option>
                  </select>
              </div>
              <div class="form-group">
                <label for="inputNregistroV">Ingrese Número Registro Unico de Victimas (RUV) </label>
                <input type="number" name="inputNregistroV" class="form-control">
              </div>
                   
              

              Informacion del nucleo familiar  (Personas con las que vive en el momento de los hechos)
                   <br>
                   <br>

                    <div class="form-group">
                    <label for="inputNombreR">Nombre</label>
                    <input type="text" name="inputNombreR" class="form-control">
                  </div>


                <div class="form-group">
                <label for="inputParentesco">Parentesco</label>
                <select name="inputParentesco" class="form-control custom-select">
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
                    <label for="inputEdad">Edad </label>
                    <input type="number" name="inputEdad" class="form-control">
                  </div>

                  <div class="form-group">
                    <label for="inputSRiesgo">¿Cúal es la situación de riesgo? </label>
                    <input type="text" name="inputSRiesgo" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="inputFHecho">¿Fecha del hecho? </label>
                    <input type="text" name="inputFHecho" class="form-control">
                  </div>
                  <div class="form-group">
                    <label for="inputMriesgo">Medio utilizado</label>
                    <select name="inputMriesgo" class="form-control custom-select">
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
                    <label for="inputAutores">Presuntos autores </label>
                    <input type="text" name="inputAutores" class="form-control">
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
                  <textarea class="form-control" name="inputRHechos" rows="4"></textarea>
                  </div>

              
              <div class="form-group">
                <label for="inputRemisionC">¿Se remitió el caso?</label>
                <select name="inputRemisionC" class="form-control custom-select">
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


              
              <div class="mb-3">
                  <label for="inputSeguimiento" class="form-label">Describa el seguimiento al caso</label>
                  <textarea class="form-control" name="inputSeguimiento" rows="4"></textarea>
                  </div>

                  <a href="Seguimiento.php" class="btn btn-primary"Primary>Segimiento al Caso</a>

              <div class="form-group">
                <label for="inputFRespuesta">Fecha Respuesta </label>
                <input type="text" name="inputFRespuesta" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputOPsicosocial">¿Requiere Orientación Psicosocial?</label>
                <select name="inputOPsicosocial" class="form-control custom-select">
                  <option selected disabled>Seleccione Opción</option>
                  <option>SI</option>
                  <option>NO</option>
                  </select>
              </div>

              
              <div class="mb-3">
                  <label for="inputAnexos" class="form-label">Relacione los documentos anexos</label>
                  <textarea class="form-control" name="inputAnexos" rows="4"></textarea>
                  </div>


              
              <div class="mb-3">
              <label for="Anexos" class="form-label">Anexos</label>
              <input class="form-control" type="file" name="Anexos">
              </div>
              
              <div class="form-check">
              <input class="form-check-input" type="checkbox" value="" name="Pdatos">
              <label class="form-check-label" for="Pdatos">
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
      
      
 <input type= "submit" name="enviar"class="btn btn-success float-right>
       

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conexion = new mysqli("localhost", "root", "", "juridico");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

if (isset($_POST['enviar'])) {
    $fecha_recepcion = $_POST['fecha_recepcion'];
    $rproceso = $_POST['rproceso'];
    $oentidad = $_POST['oentidad'];
    $norganizacion = $_POST['norganizacion'];
    $rsocial = $_POST['rsocial'];
    $pjuridica = $_POST['pjuridica'];
    $territorio = $_POST['territorio'];
    $nit = $_POST['nit'];
    $corganizacion = $_POST['corganizacion'];
    $dorganizacion = $_POST['dorganizacion'];
    $deporganizacion = $_POST['deporganizacion'];
    $munorganizacion = $_POST['munorganizacion'];
    $torganizacion = $_POST['torganizacion'];

    $inputNombre = $_POST['inputNombre']; 
    $inputNombreI = $_POST['inputNombreI'];
    $inputIdentificacion = $_POST['inputIdentificacion'];
    $inputGenero = $_POST['inputGenero'];
    $inputOgenero = $_POST['inputOgenero'];
    $inputSexo = $_POST['inputSexo'];
    $inputOsexo = $_POST['inputOsexo'];
    $inputDireccion = $_POST['inputDireccion'];
    $inputComuna = $_POST['inputComuna'];
    $inputMunicipio = $_POST['inputMunicipio'];
    $inputDepartamento = $_POST['inputDepartamento'];
    $inputContacto = $_POST['inputContacto'];
    $inputCorreo = $_POST['inputCorreo'];
    $inputFechaN = $_POST['inputFechaN'];
    $inputEstado = $_POST['inputEstado'];
    $inputCual = $_POST['inputCual'];
    $inputEtnico = $_POST['inputEtnico'];
    $inputGEtnico = $_POST['inputGEtnico'];
    $inputDiscapacidad = $_POST['inputDiscapacidad'];
    $inputCDiscapacidad = $_POST['inputCdiscapacidad'];
    $inputVictima = $_POST['inputVictima'];
    $inputNregistroV = $_POST['inputNregistroV'];
    $inputNombreR = $_POST['inputNombreR'];
    $inputParentesco = $_POST['inputParentesco'];
    $inputEdad = $_POST['inputEdad'];
    $inputSRiesgo = $_POST['inputSRiesgo'];
    $inputFHecho = $_POST['inputFHecho'];
    $inputMriesgo = $_POST['inputMriesgo'];
    $inputDMriesgo = $_POST['inputDMriesgo'];
    $inputAutores = $_POST['inputAutores'];
    $inputPterritorio = $_POST['inputPterritorio'];     
    $inputRHechos = $_POST['inputRHechos'];
    $inputRemisionC = $_POST['inputRemisionC'];
    $inputREntidad = $_POST['inputREntidad'];
    $inputSeguimiento = $_POST['inputSeguimiento'];
    $inputFRespuesta = $_POST['inputFRespuesta'];
    $inputOPsicosocial = $_POST['inputOPsicosocial'];
    $inputAnexos = $_POST['inputAnexos'];
    $archivo_binario = addslashes(file_get_contents($_FILES['Anexos']['tmp_name']));
    $inputPdatos = isset($_POST['Pdatos']) ? 1 : 0;

    $sql = "INSERT INTO formulario (
        fecha_recepcion, realizo_proceso, entidad, nombre_organizacion, razon_social, personeria_juridica, territorio,
        nit, correo_organizacion, direccion_organizacion, departamento_organizacion, municipio_organizacion, telefono_organizacion,
        nombre, nombre_identitario, numero_identificacion, genero, otro_genero, sexo, otro_sexo, direccion,
        comuna, municipio, departamento, contacto, email, fecha, estado_civil, otro_estado_civil, grupo_etnico,
        otro_grupo_etnico, discapacidad, descripcion_discapacidad, victima, numero_registro_victima, nombre_residente,
        parentesco, edad, situacion_riesgo, fecha_del_hecho, medio_usado, materializacion, presuntos_autores,
        presencia_en_territorio, hechos, remision_caso, entidad_remision, seguimiento, fecha_respuesta,
        orientacion_psicosocial, relacion_anexos, anexos, proteccion_datos
    ) VALUES (
        '$fecha_recepcion', '$rproceso', '$oentidad', '$norganizacion', '$rsocial', '$pjuridica', '$territorio',
        '$nit', '$corganizacion', '$dorganizacion', '$deporganizacion', '$munorganizacion', '$torganizacion',
        '$inputNombre', '$inputNombreI', '$inputIdentificacion', '$inputGenero', '$inputOgenero', '$inputSexo', '$inputOsexo', '$inputDireccion',
        '$inputComuna', '$inputMunicipio', '$inputDepartamento', '$inputContacto', '$inputCorreo', '$inputFechaN', '$inputEstado',
        '$inputCual', '$inputEtnico', '$inputGEtnico', '$inputDiscapacidad', '$inputCDiscapacidad', '$inputVictima',
        '$inputNregistroV', '$inputNombreR', '$inputParentesco', '$inputEdad', '$inputSRiesgo', '$inputFHecho',
        '$inputMriesgo', '$inputDMriesgo', '$inputAutores', '$inputPterritorio', '$inputRHechos', '$inputRemisionC',
        '$inputREntidad', '$inputSeguimiento', '$inputFRespuesta', '$inputOPsicosocial', '$inputAnexos', '$archivo_binario', '$inputPdatos'
    )";




$sql = "INSERT INTO `formulario`(`fecha_recepcion`, `realizo_proceso`, `entidad`, `nombre_organizacion`, `razon_social`, 
`personeria_juridica`, `nit`, `correo_organizacion`, `direccion_organizacion`, `territorio`, `municipio_organizacion`,
 `departamento_organizacion`, `telefono_organizacion`, `nombre`, `nombre_identitario`, `numero_identificacion`, `genero`,
  `otro_genero`, `sexo`, `otro_sexo`, `direccion`, `comuna`, `municipio`, `departamento`, `contacto`, `email`, `fecha`, 
  `estado_civil`, `otro_estado_civil`, `grupo_etnico`, `otro_grupo_etnico`, `discapacidad`, `descripcion_discapacidad`, 
  `victima`, `numero_registro_victima`, `residente`, `parentesco`, `edad`, `situacion_riesgo`, `fecha_del_hecho`, `medio_usado`,
   `materializacion`, `presuntos_autores`, `presencia_en_territorio`, `hechos`, `remision_caso`, `entidad_remision`, `seguimiento`,
    `fecha_respuesta`, `orientacion_psicosocial`, `relacion_anexos`, `anexos`, `proteccion_datos`, `id_formulario`) 
    
    VALUES (
        '$fecha_recepcion', '$rproceso', '$oentidad', '$norganizacion', '$rsocial', '$pjuridica', '$territorio',
        '$nit', '$corganizacion', '$dorganizacion', '$deporganizacion', '$munorganizacion', '$torganizacion',
        '$inputNombre', '$inputNombreI', '$inputIdentificacion', '$inputGenero', '$inputOgenero', '$inputSexo', '$inputOsexo', '$inputDireccion',
        '$inputComuna', '$inputMunicipio', '$inputDepartamento', '$inputContacto', '$inputCorreo', '$inputFechaN', '$inputEstado',
        '$inputCual', '$inputEtnico', '$inputGEtnico', '$inputDiscapacidad', '$inputCDiscapacidad', '$inputVictima',
        '$inputNregistroV', '$inputNombreR', '$inputParentesco', '$inputEdad', '$inputSRiesgo', '$inputFHecho',
        '$inputMriesgo', '$inputDMriesgo', '$inputAutores', '$inputPterritorio', '$inputRHechos', '$inputRemisionC',
        '$inputREntidad', '$inputSeguimiento', '$inputFRespuesta', '$inputOPsicosocial', '$inputAnexos', '$archivo_binario', '$inputPdatos'
    )";






    if ($conexion->query($sql) === TRUE) {
        echo "Registro insertado correctamente.";
    } else {
        echo "Error: " . $conexion->error;
    }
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