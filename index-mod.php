<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login S.I.</title>
  <link rel="icon" type href="favicon.ico">


  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../Sistema_Ruta/plantilla/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="../Sistema_Ruta/plantilla/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../Sistema_Ruta/plantilla/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="index.php" class="h1"><b>Iniciar</b>  S.I.</a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Iniciar sesión en el Sistema de Información</p>


<?php

include("conexion.php");    
include("controlador.php");
    

?>


      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="email" class="form-control" name="usuario" placeholder="Correo Electrónico">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>

        <div class="form-group">
                  <label for="rol">Rol <code></code></label>
                  <select name="rol" class="form-control custom-select"> 
                    <option selected disabled>Seleccione  opción</option>  
                    <option>Administrador</option>
                    <option>Jurídico</option>
                    <option>Psicosocial</option>
                  </select>
                </div>




        <div class="input-group mb-3">
          <input type="password" class="form-control" name="contraseña" placeholder="Contraseña">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember">
              <label for="remember">
                Recordar
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <input name="bntingresar"class="btn btn-primary btn-block" type="submit" value="Iniciar"></button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      <p class="mb-1">
        <a href="olvide_contraseña.php">Olvidé mi contraseña</a>
      </p>
      <p class="mb-0">
        <a href="registrar_usuario.php" class="text-center">Registrar nuevo usuario</a>
      </p>
    </div>
    <center> 
     
    <p class="text-white bg-dark">© Secretaría de Paz y Cultura Ciudadana</p>
    
    <p class="text-primary"><em> by Mg. Francisco Javier Sinisterra A.</em></p>
        
    </center>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="../plantilla/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../plantilla/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../plantilla/dist/js/adminlte.min.js"></script>
</body>
</html>
