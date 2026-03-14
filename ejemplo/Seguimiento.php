

<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema de Información | Persona Natural</title>

 <!-- Google Font: Source Sans Pro -->
 <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="../plantilla/plugins/fontawesome-free/css/all.min.css">
  <!-- IonIcons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../plantilla/dist/css/adminlte.min.css">

  
<?php

    $servidor = "localhost";
    $usuario = "root";
    $clave = "";
    $bd = "juridico";

    $conexion = mysqli_connect ($servidor, $usuario, $clave, $bd )

?>


<form method="post">


<section class="content">
      <div class="row">
        <div class="col-md-6">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Formulario de Seguimiento a Caso</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                  <i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            

<div class="card-body">



            
               

              <div class="form-group">
                <label for="inputCcaso">Codigo del Caso</label>
                <input type="number" name="inputCcaso" class="form-control"required>
              </div>

              <div class="form-group">
                <label for="inputFseguimiento">Fecha del Seguimiento al Caso</label>
                <input type="text" name="inputFseguimiento" class="form-control">
              </div>
      
              <div class="form-group">
                <label for="inputGenero">Tipo de Seguimiento</label>
                <select name="inputTseguimiento" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>Juridíco</option>
                  <option>Psicosocial</option>
                  <option>Otro</option>
                  </select>
              </div>

              <div class="mb-3">
                  <label for="inputAccion" class="form-label">Acción Desarrollada</label>
                  <textarea class="form-control" name="inputAccion" rows="4"required></textarea>
                  </div>
              
                  <div class="form-group">
                <label for="inputOseguimiento">Objetivo del Seguimiento</label>
                <input type="text" name="inputOseguimiento" class="form-control">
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
              
              <div class="form-group">
                <label for="inputOMatencion">Describa otro medio de atención </label>
                <input type="text" name="inputOMatencion" class="form-control">
              </div>

              <div class="form-group">
                <label for="inputEntidadS">Seleccione la entidad donde se adelanta el caso</label>
                <select name="inputEntidadS" class="form-control custom-select">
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
                <label for="inputOEntidad">Describa otro entidad </label>
                <input type="text" name="inputOEntidad" class="form-control">
              </div>

                Datos del profesional que adelnata el seguimiento

                <div class="form-group">
                <label for="inputNombreP">Nombre del Profesional </label>
                <input type="text" name="inputNombreP" class="form-control">
                </div>

                <div class="form-group">
                <label for="inputProfesion">Profesión </label>
                <input type="text" name="inputProfesion" class="form-control">
                </div>

                <div class="form-group">
                <label for="inputTarjeta">Número de Tarjeta profesional </label>
                <input type="text" name="inputTarjeta" class="form-control">
                </div>             

              <div class="form-group">
                <label for="inputProyecto">Proyecto al que pertenece</label>
                <select name="inputProyecto" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>BP-26005441</option>
                  <option>BP-26001</option>
                  <option>BP-26002</option>
                  </select>
                </div>

                
              <div class="form-group">
                <label for="inputOrganismo">Organismo al que representa </label>
                <input type="text" name="inputOrganismo" class="form-control"required>
              </div>
              
                <div class="form-group">
                <label for="inputHinicio">Hora de Inicio </label>
                <input type="text" name="inputHinicio" class="form-control"required>
              </div>

              <div class="form-group">
                <label for="inputHcierre">Hora de Cierre </label>
                <input type="text" name="inputHcierre" class="form-control"required>
              </div>


              <div class="mb-3">
                  <label for="inputObservaciones" class="form-label">Observaciones Generales</label>
                  <textarea class="form-control" name="inputObservaciones" rows="4"required></textarea>
                  </div>

                  <div class="mb-3">
                  <label for="inputTareas" class="form-label">Tareas y Compromisos</label>
                  <textarea class="form-control" name="inputTareas" rows="4"></textarea>
                  </div>


                <div class="mb-3">
                <label for="inputevidencias" class="form-label">Evidencias </label>
                <input class="form-control" type="file" name="inputevidencias">
                </div>                             
             
              
              <div class="row">
            <div class="col-12">
          <a href="#" class="btn btn-secondary">Cancelar</a>
          
          
        </div>
        </div>   
            </div>
           
          </div>
         





        </div>
        </form>
      </div>
      <div class="row">
        <div class="col-6">
  
       


    <input type= "submit" name="enviar"class="btn btn-success float-right>

</form>

<?php

  if(isset($_POST['enviar'])){
      
   
      $inputCcaso = $_POST['inputCcaso']; 
      $inputFseguimiento = $_POST['inputFseguimiento'];
     $inputTseguimiento = $_POST['inputTseguimiento'];
      $inputAccion = $_POST['inputAccion'];
     $inputOseguimiento = $_POST['inputOseguimiento'];
     $inputMatencion = $_POST['inputMatencion'];
     $inputEntidadS = $_POST['inputEntidadS'];
      $inputOEntidad = $_POST['inputOEntidad'];
     $inputNombreP = $_POST['inputNombreP'];
     $inputProfesion = $_POST['inputProfesion'];
     $inputTarjeta = $_POST['inputTarjeta'];
     $inputProyecto = $_POST['inputProyecto'];
     $inputOrganismo = $_POST['inputOrganismo'];
     $inputHinicio = $_POST['inputHinicio'];
      $inputHcierre = $_POST['inputHcierre'];
      $inputObservaciones = $_POST['inputObservaciones'];
     $nputTareas = $_POST['inputTareas'];
     $inputevidencias = $_POST['inputevidencias'];


    
        
      $insertar = "INSERT INTO TBL_Seguiumiento Values ('$inputCcaso','$inputFseguimiento','$inputTseguimiento','$inputAccion','$inputOseguimiento',
      '$inputMatencion','$inputEntidadS','$inputOEntidad','$inputNombreP','$inputProfesion','$inputTarjeta','$inputProyecto','$inputOrganismo',
      '$inputHinicio','$inputHcierre', '$inputObservaciones','$nputTareas','$inputevidencias','')";
            

      //$insertarUbicacion = "INSERT INTO TBL_Ubicación Values ('$inputDireccion','$inputComuna','$inputMunicipio','$inputDepartamento','')";



     // $insertar = "INSERT INTO TBL_P_Juridica Values ('$inputNorganizacion','$inputRSocial','$inputPersoneria','$inputDireccionO','$inputComunaO','$inputMunicipioO','$inputDepartamentoO','$inputContactoO',
       // '$inputCorreoO','$inputNit','$inputAmenaza','$inputFAmenazaO', '$inputMRiesgoO','$inputDMRiesgoO','$inputRHechosO','$inputRemisionO','$inputREntidad','$inputSeguimientoO',
       // '$inputFRespuestaO','$inputAnexosO','$AnexosO','$PdatosO','')";




      $conexion = mysqli_query($conexion,$insertar);

        //    If($insertarUbicacion == true){
              
          //    $insertarPersona = "INSERT INTO TBL_Persona Values ('$inputNombre','$inputNombreI','$inputIdentificacion','$inputGenero', '$inputOgenero', '$inputSexo', '$inputOsexo', 
          //    '$inputContacto', '$inputCorreo', '$inputFechaN', '$inputEstado','$inputCual','$inputEtnico','$inputGEtnico','$inputDiscapacidad',
           //   '$inputCDiscapacidad', '$inputVictima','$inputNregistroV','')";
              
           //   $conexion = mysqli_query($conexion,$insertarPersona);
                           
            //}

         //$insertar = "INSERT INTO prueba Values ('$inputNombre','$inputNombreI','$inputIdentificacion')";
     
      //$nombre = $_POST['nombre'];
      //$apellido = $_POST['apellido'];
      //$telefono = $_POST['telefono'];
      
      
      // $insertar = "INSERT INTO prueba Values ($inputNombre','$inputNombreI','$inputIdentificacion')";
      
     // $coneccion = mysqli_query($coneccion,$insertarPersona);
     // $coneccion = mysqli_query($coneccion,$insertarUbicacion);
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