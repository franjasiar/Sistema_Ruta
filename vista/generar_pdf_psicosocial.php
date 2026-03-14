<?php
require('../fpdf/fpdf.php');

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "juridico");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Capturar el nombre
$nombre = $conexion->real_escape_string($_POST['nombre']);

// Consulta
$sql = "SELECT `Fecha Atención`, `Profesional que Atiende`, `Nombre`, `Dirección`, `Comuna`, `Número de Contacto`
        FROM tbl_psicosocial
        WHERE `Nombre` LIKE '%$nombre%' LIMIT 1";

$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $row = $resultado->fetch_assoc();

    // Generar PDF
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, 'INFORMACIÓN PSICOSOCIAL', 0, 1, 'C');
    $pdf->Ln(10);

    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(60, 10, 'Fecha de Atención: ');
    $pdf->Cell(100, 10, $row['Fecha Atención'], 0, 1);

    $pdf->Cell(60, 10, 'Profesional que Atiende: ');
    $pdf->Cell(100, 10, $row['Profesional que Atiende'], 0, 1);

    $pdf->Cell(60, 10, 'Nombre: ');
    $pdf->Cell(100, 10, $row['Nombre'], 0, 1);

    $pdf->Cell(60, 10, 'Dirección: ');
    $pdf->Cell(100, 10, $row['Dirección'], 0, 1);

    $pdf->Cell(60, 10, 'Comuna: ');
    $pdf->Cell(100, 10, $row['Comuna'], 0, 1);

    $pdf->Cell(60, 10, 'Número de Contacto: ');
    $pdf->Cell(100, 10, $row['Número de Contacto'], 0, 1);

    $pdf->Output('D', 'psicosocial_' . $row['Nombre'] . '.pdf');
} else {
    echo "No se encontraron resultados para el nombre ingresado.";
}

$conexion->close();
?>
