<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contacto</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plantilla/plugins/fontawesome-free/css/all.min.css">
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
        
<?php

    $servidor = "localhost";
    $usuario = "root";
    $clave = "";
    $bd = "juridico";

    $conexion = mysqli_connect ($servidor, $usuario, $clave, $bd )

?>

      <div class="col-7">

            <div class="form-group">
              <label for="inputName">Nombre completo</label>
              <input type="text" id="nombre"name="nombre" class="form-control" />
            </div>

              <div class="form-group">
              <label for="inputEmail">Razon social</label>
              <input type="email" id="rsocial"name="rsocial" class="form-control" />
            </div>
            <div class="form-group">
              <label for="inputSubject">Personeria</label>
              <input type="text" id="personeria"name="personeria" class="form-control" />
            </div>
            <div class="form-group">
              <label for="inputMessage">nit</label>
              <textarea id="nit"name="nit" class="form-control" rows="4"></textarea>
            </div>

            <div class="form-group">
              <label for="inputMessage1">correo</label>
              <textarea id="correo"name="correo" class="form-control" rows="4"></textarea>
            </div>

            <div class="form-group">
              <label for="inputMessage1">direccion</label>
              <textarea id="direccion"name="direccion" class="form-control" rows="4"></textarea>
            </div>

            <div class="form-group">
              <label for="inputMessage1">comuna</label>
              <textarea id="comuna"name="comuna" class="form-control" rows="4"></textarea>
            </div>

            <div class="form-group">
              <label for="inputMessage1">municipio</label>
              <textarea id="municipio"name="municipio" class="form-control" rows="4"></textarea>
            </div>

            <div class="form-group">
              <label for="inputMessage1">departamento</label>
              <textarea id="departamento"name="departamento" class="form-control" rows="4"></textarea>
            </div>

            <div class="form-group">
              <label for="inputMessage1">telefono</label>
              <textarea id="telefono"name="telefono" class="form-control" rows="4"></textarea>
            </div>

            <div class="form-group">
              <label for="inputMessage1">ID</label>
              <textarea id="id"name="id" class="form-control" rows="4"></textarea>
            </div>

            <div class="form-group">
              <input type="submit" class="btn btn-primary" name=enviar value="Enviar mensaje">
              
<?php

    if(isset($_POST['enviar'])){


      $nombre = $_POST['nombre'];
      $rsocial = $_POST['rsocial'];
      $personeria = $_POST['personeria'];
      $nit = $_POST['nit'];
      $correo = $_POST['correo'];
      $direccion = $_POST['direccion'];
      $comuna = $_POST['comuna'];
      $municipio = $_POST['municipio'];
      $departamento = $_POST['departamento'];
      $telefono = $_POST['telefono'];
      $id = $_POST['id'];
      
        $insertar = "INSERT INTO prueba2 Values ('$nombre','$rsocial','$personeria','$nit','$correo','$direccion','$comuna','$municipio','$departamento',
        '$telefono','$id' )";

      
      $ejecutar = mysqli_query($conexion,$insertar);

if ($ejecutar) {
    echo '<div class="alert alert-success" role="alert">
  <h5 class="alert-heading">¡BIEN HECHO!</h5>
  <p>Su mensaje se ha enviado con éxito</p>
  <hr>
  </div>';
} else {
    echo "Error: ";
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
<script src="../plantilla/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../plantilla/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../plantilla/dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../plantilla/dist/js/demo.js"></script>
</body>
</html>
