<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registro</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../Sistema_Ruta/plantilla/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="../Sistema_Ruta/plantilla/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../Sistema_Ruta/plantilla/dist/css/adminlte.min.css">
</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="index.php" class="h1"><b>Registro</b></a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Registro nuevo usuario</p>

     
     
    



<form method="post"> 
    

        <div class="input-group mb-3">
          <input type="text" name="nombre" class="form-control" placeholder="Nombre completo"required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="email" name="correo" class="form-control" placeholder="Correo electrónico"required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>


                <div class="form-group">
                <label for="rol">Rol</label>
                <select name="rol" class="form-control custom-select"required>
                  <option selected disabled>Seleccione el Rol </option>
                  <option>Administrador</option>
                  <option>Jurídico</option>
                  <option>Psicosocial</option>
                  </select>
              </div>     




        <div class="input-group mb-3">
          <input type="password" name="contraseña" class="form-control" placeholder="Contrasñea"required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="rcontraseña" class="form-control" placeholder="Repita contraseña"required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="agreeTerms" name="terminos" value="Acepto los Términos"required>
              <label for="agreeTerms">
               Acepto los términos <a href=""required></a>
              </label>
            </div>
          </div>
          <!-- /.col -->
         
          <div class="col-4">
            
          <button type="submit" name="registrar" class="btn btn-primary btn-block">Registrar </button>
          
          </div>
          <!-- /.col -->
        </div>
      </form>

      <a href="index.php" class="text-center">Login</a>
      
    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->

<?php
if (isset($_POST['registrar'])) {
    $nombre      = $_POST['nombre'];
    $correo      = $_POST['correo'];
    $rol         = $_POST['rol'];
    $contraseña  = $_POST['contraseña'];
    $rcontraseña = $_POST['rcontraseña'];
    $terminos    = $_POST['terminos'];

    if ($contraseña !== $rcontraseña) {
        echo "⚠️ Las contraseñas no coinciden.";
        exit;
    }

    $conexion = new mysqli("localhost", "root", "", "juridico");
    if ($conexion->connect_error) {
        die("❌ Conexión fallida: " . $conexion->connect_error);
    }

    // Usar nombres de columnas exactos (con acentos y espacios entre backticks)
    $sql = "INSERT INTO tbl_usuario (`Nombre`, `Correo Electrónico`, `Rol`, `Contraseña`, `Aceptar Términos`) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);

    if ($stmt === false) {
        die("❌ Error al preparar la consulta: " . $conexion->error);
    }

    $stmt->bind_param("sssss", $nombre, $correo, $rol, $contraseña, $terminos);

    if ($stmt->execute()) {
        echo "✅ Usuario registrado correctamente.";
    } else {
        echo "❌ Error al registrar: " . $stmt->error;
    }

    $stmt->close();
    $conexion->close();
}


?>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- jQuery -->
<script src="../plantilla/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../plantilla/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../plantilla/dist/js/adminlte.min.js"></script>
</body>
</html>
