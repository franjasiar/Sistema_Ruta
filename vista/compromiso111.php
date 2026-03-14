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

  require('../fpdf/fpdf.php');

class PDF extends FPDF {
    function Header() {
        // Dibuja doble marco azul
        $this->SetDrawColor(0, 123, 255);
        $this->Rect(8, 8, 190, 277, 'D');
        $this->Rect(10, 10, 186, 273, 'D');

        // Logo centrado
        $logoWidth = 30;
        $pageWidth = $this->GetPageWidth();
        $x = ($pageWidth - $logoWidth) / 2;
        $this->Image(__DIR__ . 'LOGO_SPCC.png', $x, 15, $logoWidth);

        // Espacio debajo del logo
        $this->Ln(35);

        // Título
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(0, 123, 255);
        $this->Cell(0, 10, mb_convert_encoding("Formato de Compromiso:", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-30);
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0, 123, 255);
        $this->Cell(0, 10, mb_convert_encoding("Secretaría de Paz y Cultura Ciudadana - Alcaldía de Santiago de Cali", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );

        //$this->Cell(0, 10, utf8_decode('Secretaría de Paz y Cultura Ciudadana - Alcaldía de Santiago de Cali'), 0, 1, 'C');
    }
}

// Simulación de datos si no existen
$valores = $valores ?? [
    'Nombre Completo' => 'Juan Pérez',
    'Edad' => '28 años',
    'Ocupación' => 'Trabajador Social',
    'Compromiso' => 'Asistir a sesiones de acompañamiento.',
];

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 123, 255);

foreach ($valores as $campo => $valor) {
    $label = str_replace("_", " ", $campo);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 10, mb_convert_encoding("$label", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );

    //$pdf->Cell(60, 8, utf8_decode("$label:"), 0, 0);
    $pdf->SetFont('Arial', '', 11);
    
    $pdf->Cell(0, 10, mb_convert_encoding("$valor", 'ISO-8859-1', from_encoding: 'UTF-8'), 0, 1 );

    //$pdf->MultiCell(0, 8, utf8_decode($valor), 0);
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
    <li class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>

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

       

         <div class="form-group">
                <label for="comuna">Comuna </label>
                <select name="comuna" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opción </option>
                  <option>1</option>
                  <option>2</option>
                  <option>3</option>
                  <option>4</option>
                  <option>5</option>
                  <option>6</option>
                  <option>7</option>
                  <option>8</option>
                  <option>9</option>
                  <option>10</option>
                  <option>11</option>
                  <option>12</option>
                  <option>13</option>
                  <option>14</option>
                  <option>15</option>
                  <option>16</option>
                  <option>17</option>
                  <option>18</option>
                  <option>19</option>
                  <option>20</option>
                  <option>21</option>
                  <option>22</option>
                  <option>AEU (Área de Expanción Urbana)</option>
                  <option>Navarro</option>
                  <option>El hormiguero</option>
                  <option>Pance</option>
                  <option>La Buitrera</option>
                  <option>Villacarmelo</option>
                  <option>Los Ándes</option>
                  <option>Pichindé</option>
                  <option>La Leonera</option>
                  <option>Felidia</option>
                  <option>El Saladito</option>
                  <option>La Elvira</option>
                  <option>La Castilla</option>
                  <option>La Paz</option>
                  <option>Montebello</option>
                  <option>Golondrinas</option>
                  <option>Área de Protección</option>
                  </select>
              </div>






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

<center>
                <li 
                class="nav-item">
                <a href="formulario_psicosocial.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-reply" viewBox="0 0 16 16">
                  <path d="M6.598 5.013a.144.144 0 0 1 .202.134V6.3a.5.5 0 0 0 .5.5c.667 0 2.013.005 3.3.822.984.624 1.99 1.76 2.595 3.876-1.02-.983-2.185-1.516-3.205-1.799a8.7 8.7 0 0 0-1.921-.306 7 7 0 0 0-.798.008h-.013l-.005.001h-.001L7.3 9.9l-.05-.498a.5.5 0 0 0-.45.498v1.153c0 .108-.11.176-.202.134L2.614 8.254l-.042-.028a.147.147 0 0 1 0-.252l.042-.028zM7.8 10.386q.103 0 .223.006c.434.02 1.034.086 1.7.271 1.326.368 2.896 1.202 3.94 3.08a.5.5 0 0 0 .933-.305c-.464-3.71-1.886-5.662-3.46-6.66-1.245-.79-2.527-.942-3.336-.971v-.66a1.144 1.144 0 0 0-1.767-.96l-3.994 2.94a1.147 1.147 0 0 0 0 1.946l3.994 2.94a1.144 1.144 0 0 0 1.767-.96z"/>
                </svg>
                  </svg>
                  <p>Atras</p>
                </a>
              </li>
              </center>
</html>
