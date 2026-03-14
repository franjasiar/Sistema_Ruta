<?php
require('../fpdf/fpdf.php');
require('conexion.php');

// Obtener datos del formulario
$fecha = $_POST['fecha'];
$nombre_completo = $_POST['nombre_completo'];
$edad = $_POST['edad'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$ocupacion = $_POST['ocupacion'];
$numero_identificacion = $_POST['numero_identificacion'];
$sexo = $_POST['sexo'];
$direccion = $_POST['direccion'];
$barrio = $_POST['barrio'];
$comuna = $_POST['comuna'];
$telefono_contacto = $_POST['telefono_contacto'];
$afiliacion_salud = $_POST['afiliacion_salud'];
$eps = $_POST['eps'];
$ips = $_POST['ips'];
$entidad = $_POST['entidad'];
$descripcion = $_POST['descripcion'];
$orientacion_psicosocial = $_POST['orientacion_psicosocial'];
$compromiso = $_POST['compromiso'];
$tp = $_POST['tp'];
$nombre_psicosocial = $_POST['nombre_psicosocial'];

// Procesar la firma
$firma = null;
if (isset($_FILES['firma']) && $_FILES['firma']['error'] === UPLOAD_ERR_OK) {
    $firma_temp = $_FILES['firma']['tmp_name'];
    $firma = file_get_contents($firma_temp);
} else {
    die('❌ Error: No se cargó la firma.');
}

// Insertar en la base de datos
$stmt = $conn->prepare("INSERT INTO tbl_remision (`Fecha`, `Nombre Completo`, `Edad`, `Fecha Nacimiento`, `Ocupación`, 
`Número Identificación`, `Sexo`, `Dirección`, `Barrio`, `Comuna`, `Teléfono Contacto`, `Afiliación Salud`, `EPS`, `IPS`, 
`Entidad`, `Descripción`, `Orientación Psicosocial`, `Compromiso`, `Firma Psicosocial`, `T.P.`, `Nombre Psicosocial`)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->send_long_data(21, $firma);
$stmt->bind_param("sssssssssssssssssssss", $fecha, $nombre_completo, $edad, $fecha_nacimiento, $ocupacion, $numero_identificacion,
    $sexo, $direccion, $barrio, $comuna, $telefono_contacto, $afiliacion_salud, $eps, $ips, $entidad,
    $descripcion, $orientacion_psicosocial, $compromiso, $firma, $tp, $nombre_psicosocial);


    if (!$stmt->execute()) {
    die("❌ Error al ejecutar la consulta: " . $stmt->error);
}

$stmt->execute();
$stmt->close();

// Generar PDF
$pdf = new FPDF();
$pdf->AddPage();


$ancho_logo = 50;
$x_logo = (216 - $ancho_logo) / 1.1;
$y_logo = 2;

$pdf->Image('LOGO_SPCC.png', $x_logo, $y_logo, $ancho_logo);

// Mover cursor justo debajo del logo
$pdf->SetY($y_logo + 20); // Puedes ajustar 30 según el alto real del logo



// Recuadro azul
$pdf->SetDrawColor(0,123,255); 
$pdf->SetLineWidth(0.5);
$pdf->Rect(8, 8, 190, 277, 'D'); 
$pdf->Rect(10, 10, 186, 273, 'D');
        



$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(60, 111, 152);
$pdf->Cell(0, 15, mb_convert_encoding('FORMATO DE REMISIÓN - PSICOSOCIAL', 'ISO-8859-1', from_encoding: 'UTF-8'), 0,  1 );

$pdf->SetTextColor(67,139,199);
$pdf->SetFont('Arial', '', 11);

$pdf->SetY(55);
$pdf->Cell(0, 10, mb_convert_encoding("Fecha: $fecha", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Nombre Completo: $nombre_completo", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Fecha Nacimiento: $fecha_nacimiento", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Ocupación: $ocupacion", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Número Identificación: $numero_identificacion", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Sexo: $sexo", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Dirección: $direccion", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Barrio: $barrio", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Comuna: $comuna", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Teléfono Contacto: $telefono_contacto", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Afiliación Salud: $afiliacion_salud", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("EPS: $eps", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("IPS: $ips", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Entidad: $entidad", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Descripción:$descripcion", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Orientación Psicosocial: $orientacion_psicosocial", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );
$pdf->Cell(0, 10, mb_convert_encoding("Compromiso:$compromiso", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );



// Firma al final de la página
if ($firma) {
    $firma_path = tempnam(sys_get_temp_dir(), 'firma');
rename($firma_path, $firma_path . '.jpg'); // Agregar extensión .jpg
$firma_path .= '.jpg';
file_put_contents($firma_path, $firma);

// Centrar horizontalmente la imagen en formato carta (216mm de ancho)
$ancho_firma = 40;
$alto_firma = 15;
$x_centrado = (216 - $ancho_firma) / 2;

// Ajustar la posición vertical si quieres bajarla un poco (por ejemplo +5 mm)
$y_firma = $pdf->GetY() + 18;

$pdf->Image($firma_path, $x_centrado, $y_firma, $ancho_firma, $alto_firma);

// Opcional: mover la posición del cursor para escribir debajo de la firma
$pdf->SetY($y_firma + $alto_firma + 3);

unlink($firma_path);

}







// Nombre y T.P.
$pdf->SetY(279 - 25); // Un poco antes del final de la hoja A4
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 10, "{$nombre_psicosocial} - T.P. {$tp}", 0, 0, 'C');

// Salida del PDF
$pdf->Output();
?>
