<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Recuperar Contraseña</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plantilla/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="../plantilla/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../plantilla/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="index.php" class="h1"><b>Recuperar Contraseña</b></a>
    </div>


<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'path/to/PHPMailer/src/Exception.php';
require 'path/to/PHPMailer/src/PHPMailer.php';
require 'path/to/PHPMailer/src/SMTP.php';

include("conexion.php");   


$correo = $_POST['correo'];

$query = "SELECT * FROM tbl_usuario where `Correo Electrónico` = '$correo'";
$result = mysqli_query($conexion,$query);

if($result->num_rows > 0) {
  $usuario = $row['correo'];
  $usuario = $row['contraseña'];
  

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP(); 
    $mail->CharSet    = 'utf8';                                             //Send using SMTP
    $mail->Host       = 'smtp.example.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'user@example.com';                     //SMTP username
    $mail->Password   = 'secret';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('francisco.sinisterra@cali.gov.com', name: 'Sistema de Información Ruta de Atención SPCC');
    $mail->addAddress('joe@example.net', 'Joe User');     //Add a recipient
   


    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Recuperación de Contraseña';
    $mail->Body    = "Cordial saludo $usuario, se ha enviado una solicitud de restablecimiento de contraseña, sigue las instrucciones del siguiente enlace:</b>:
                      <a href=http://localhost/Sistema_Ruta/index.php $contraseña> Recuperar Contraseña</a>";
    $mail->send();
    header("location:..//olvide_contraseña.php$alert=1");
    echo 'Message has been sent';
} catch (Exception $e) {
    header("location:..//olvide_contraseña.php$alert=2");
}



} else {

header("location:..//olvide_contraseña.php$alert=3");

  }



?>
















    <div class="card-body">
      <p class="login-box-msg">¿Olvidaste tu contraseña? Aquí puedes recuperar tu contraseña..</p>
      <form action="recuperar_contraseña.php" method="post">
        <div class="input-group mb-3">
          <input type="email" name="correo"class="form-control" placeholder="Correo Electrónico">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Solicitar nueva contraseña</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
      <p class="mt-3 mb-1">
        <a href="index.php">Login</a>
      </p>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="../plantilla/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../plantilla/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../plantilla//dist/js/adminlte.min.js"></script>
</body>
</html>
