<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require('../fpdf/fpdf.php');

    // CONEXIÓN A BASE DE DATOS
    $conexion = new mysqli("localhost", "root", "", "juridico");
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // CAPTURAR DATOS DEL FORMULARIO
    $campos = [
        'Fecha', 'Nombre_Completo', 'Edad', 'Fecha_de_Nacimiento', 'Ocupacion',
        'Documento', 'Sexo', 'Direccion', 'Barrio', 'Comuna', 'Telefono',
        'Afiliacion', 'EPS', 'IPS', 'Compromiso', 'Lider', 'Psicosocial', 'TP'
    ];
    foreach ($campos as $campo) {
        $valores[$campo] = $_POST[$campo] ?? '';
    }

    // INSERTAR EN LA BASE DE DATOS
    $stmt = $conexion->prepare("INSERT INTO tbl_compromiso 
    (Fecha, `Nombre Completo`, Edad, `Fecha de Nacimiento`, Ocupación, `Número Documento Identidad`, Sexo, Dirección, Barrio, Comuna, `Teléfono Contacto`, `Afiliación Salud`, EPS, IPS, Compromiso, Líder, Psicosocial, `T.P.`) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssisssssssisisssss", 
        $valores['Fecha'], $valores['Nombre_Completo'], $valores['Edad'], $valores['Fecha_de_Nacimiento'],
        $valores['Ocupacion'], $valores['Documento'], $valores['Sexo'], $valores['Direccion'], 
        $valores['Barrio'], $valores['Comuna'], $valores['Telefono'], $valores['Afiliacion'], 
        $valores['EPS'], $valores['IPS'], $valores['Compromiso'], $valores['Lider'], 
        $valores['Psicosocial'], $valores['TP']
    );
    $stmt->execute();

  // GENERAR PDF
class PDF extends FPDF {
    function Header() {
        // Dibuja doble marco azul
        $this->SetDrawColor(0, 123, 255);
        $this->Rect(8, 8, 190, 277, 'D');  // primer marco
        $this->Rect(10, 10, 186, 273, 'D');  // segundo marco interno

        // Logo centrado
        $logoWidth = 30;
        $pageWidth = $this->GetPageWidth();
        $x = ($pageWidth - $logoWidth) / 2;
        $this->Image('LOGO_SPCC.png', $x, 15, $logoWidth);

        // Espacio debajo del logo
        $this->Ln(35);

        // Título
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(0, 123, 255);
        $this->Cell(0, 10, utf8_decode('Formato de Compromiso'), 0, 1, 'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-30);
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0, 123, 255);
        $this->Cell(0, 10, utf8_decode('Secretaría de Paz y Cultura Ciudadana - Alcaldía de Santiago de Cali'), 0, 1, 'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 123, 255); // azul

// CONTENIDO
foreach ($valores as $campo => $valor) {
    $label = str_replace("_", " ", $campo);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(60, 8, utf8_decode("$label:"), 0, 0);
    $pdf->SetFont('Arial', '', 11);
    $pdf->MultiCell(0, 8, utf8_decode($valor), 0);
    $pdf->Ln(1);
}

$pdf->Output('I', 'formato_compromiso.pdf');


    exit;
}
?>

<!-- FORMULARIO HTML -->
<!DOCTYPE html>
<html>
<head>
    <title>Formulario Compromiso</title>
    <style>
        body { font-family: Arial; background: #f0f8ff; }
        form { background: white; padding: 20px; max-width: 800px; margin: auto; border-radius: 10px; box-shadow: 0px 0px 10px #ccc; }
        input, textarea { width: 100%; margin-bottom: 10px; padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
        input[type="submit"] { background-color: #007BFF; color: white; cursor: pointer; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Formulario de Compromiso</h2>
        <label>Fecha:</label><input type="date" name="Fecha" required>
        <label>Nombre Completo:</label><input type="text" name="Nombre_Completo" required>
        <label>Edad:</label><input type="number" name="Edad" required>
        <label>Fecha de Nacimiento:</label><input type="date" name="Fecha_de_Nacimiento" required>
        <label>Ocupación:</label><input type="text" name="Ocupacion" required>
        <label>Número Documento Identidad:</label><input type="number" name="Documento" required>
        <label>Sexo:</label><input type="text" name="Sexo" required>
        <label>Dirección:</label><input type="text" name="Direccion" required>
        <label>Barrio:</label><input type="text" name="Barrio" required>
        <label>Comuna:</label><input type="text" name="Comuna" required>
        <label>Teléfono Contacto:</label><input type="number" name="Telefono" required>
        <label>Afiliación Salud:</label><input type="text" name="Afiliacion" required>
        <label>EPS:</label><input type="text" name="EPS" required>
        <label>IPS:</label><input type="text" name="IPS" required>
        <label>Compromiso:</label><textarea name="Compromiso" required></textarea>
        <label>Líder:</label><input type="text" name="Lider" required>
        <label>Psicosocial:</label><input type="text" name="Psicosocial" required>
        <label>T.P.:</label><input type="text" name="TP" required>
        <input type="submit" value="Guardar y Generar PDF">
    </form>
</body>
</html>
