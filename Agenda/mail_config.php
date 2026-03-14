<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Si usas Composer

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com'; // O tu servidor SMTP
$mail->SMTPAuth = true;
$mail->Username = 'tucorreo@gmail.com'; // TU EMAIL
$mail->Password = 'octd gujv fvjr skrj'; // CONTRASEÑA DE APLICACIÓN
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;
?>