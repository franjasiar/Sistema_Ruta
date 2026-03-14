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
        

        

           
              <li class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>






      

      </li>
      
    </ul>

   

<form method="post">
         
  

      <!-- Default box -->
      <div class="card">
        <div class="card-body row">
          <div class="col-5 text-center d-flex align-items-center justify-content-center">
            <div class="">
              <h2>Ruta Distrital de Atención<strong></strong></h2>
              <h2>a Líderes, Lideresas, Defensores, Defensoras de DDHH<strong></strong></h2><br><br>
              <p class="lead mb-5">Calle 14 N # 6N-23 Oficina 902 <br> 
                                  Edificio San Marino <br>
                                  Telefono/WhatsApp: +57-3002426981<br>
                            E-mail: orientacion_lideressociales@cali.gov.co
              </p>
            </div>
          </div>
          <div class="col-7">

            <div class="form-group">
              <label for="nombre">Nombre completo</label>
              <input type="text" id="nombre" name="nombre" class="form-control" />
            </div>

              <div class="form-group">
              <label for="correo">Correo electrónico</label>
              <input type="email" id="correo" name="correo" class="form-control" />
            </div>
            <div class="form-group">
              <label for="asunto">Asunto</label>
              <input type="text" id="asunto" name="asunto" class="form-control" />
            </div>
            <div class="form-group">
              <label for="mensaje">Mensaje</label>
              <textarea id="mensaje" name="mensaje" class="form-control" rows="4"></textarea>
            </div>

           
            <div class="form-group">
              <input type="submit" class="btn btn-primary" name=enviar value="Enviar mensaje">
              
            </div>
          </div>
        </div>
      </div>
</div>
</form>

      
  
<?php
$conexion = new mysqli("localhost", "root", "", "juridico");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$nombre = $_POST['nombre'] ?? '';
$correo = $_POST['correo'] ?? '';
$asunto = $_POST['asunto'] ?? '';
$mensaje = $_POST['mensaje'] ?? '';

if (!empty($nombre) && !empty($correo) && !empty($asunto) && !empty($mensaje)) {
    if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conexion->prepare("INSERT INTO `tbl_contacto` (`Nombre de Contacto`, `Correo Electrónico`, `Asunto`, `Mensaje`) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $correo, $asunto, $mensaje);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>✅ Mensaje enviado correctamente.</div>";
        } else {
            echo "<div class='alert alert-danger'>❌ Error: " . $stmt->error . "</div>";
        }

        $stmt->close();
    } else {
        echo "<div class='alert alert-warning'>⚠️ Correo inválido.</div>";
    }
} else {
    echo "<div class='alert alert-warning'>⚠️ Todos los campos son obligatorios.</div>";
}

$conexion->close();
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
