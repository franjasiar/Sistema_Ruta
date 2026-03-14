
<?php
require 'vendor/autoload.php';
require 'vendor/setasign/fpdf/fpdf.php'; // incluir FPDF

require 'fpdf/fpdf.php';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Hola mundo PDF', 0, 1);
$pdf->Output();





use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ...

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Nombre: ' . $nombre, 0, 1);
// ...

$conexion = new mysqli("localhost", "root", "", "chatbot");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$nombre = $_POST['nombre'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$situacion = $_POST['situacion'] ?? '';

// Guardar en base de datos
$stmt = $conexion->prepare("INSERT INTO atenciones (nombre, telefono, situacion) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $telefono, $situacion);
$stmt->execute();

// Crear PDF
class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'Informe - Ruta de Atencion',0,1,'C');
    }
}
$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Nombre: ' . $nombre, 0, 1);
$pdf->Cell(0,10,'Telefono: ' . $telefono, 0, 1);
$pdf->MultiCell(0,10,'Situacion: ' . $situacion);
$pdf_file = 'informe_' . time() . '.pdf';
$pdf->Output('F', $pdf_file);

// Enviar correo con PHPMailer
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'franjasiar@gmail.com';  // Reemplazar con tu correo
    $mail->Password   = 'Franjasi1982*14590668';        // Reemplazar con contraseña o app password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom('franjasiar@gmail.com', 'Chatbot Ruta de Atención');
    $mail->addAddress('franjasiar@gmail.com');
    $mail->addAttachment($pdf_file);

    $mail->isHTML(true);
    $mail->Subject = 'Nuevo caso desde el chatbot Ruta de Atención';
    $mail->Body    = "<b>Nombre:</b> $nombre<br><b>Teléfono:</b> $telefono<br><b>Situación:</b> $situacion";

    $mail->send();
    unlink($pdf_file); // Eliminar el PDF después del envío
    echo 'ok';
} catch (Exception $e) {
    echo 'error';
}
?>
