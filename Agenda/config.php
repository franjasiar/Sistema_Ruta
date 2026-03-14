<?php
// config.php
session_start();

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'calendario_citas');

// Configuración de correo con PHPMailer
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'francisco.sinisterra@cali.gov.co');
define('SMTP_PASS', 'octd gujv fvjr skrj'); // Reemplaza con tu App Password
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('EMAIL_FROM', 'francisco.sinisterra@cali.gov.co');
define('EMAIL_FROM_NAME', 'Sistema de Citas Sistema de Información Ruta de Atencion de DDHH');

// Configuración de la aplicación
define('APP_NAME', 'Calendario de Citas');
define('APP_URL', 'http://localhost/calendario'); // Cambia por tu URL

// Configuración de tiempo
date_default_timezone_set('America/Bogota');
?>