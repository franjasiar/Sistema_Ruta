<?php
$host = "localhost";
$user = "root";
$password = ""; // o tu contraseña si aplica
$database = "juridico";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>