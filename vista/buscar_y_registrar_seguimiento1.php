<?php
require("../fpdf/fpdf.php");
$conexion = new mysqli("localhost", "root", "", "juridico");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$mensaje = "";
$datos_formulario = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["buscar"])) {
        $identificacion = $_POST["numero_identificacion"];
        $sql = "SELECT * FROM formulario WHERE numero_identificacion = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $identificacion);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos_formulario = $resultado->fetch_assoc();

        if (!$datos_formulario) {
            $mensaje = "No se encontró ninguna persona con esa identificación.";
        }

    } elseif (isset($_POST["guardar"])) {
        // Crear carpeta evidencias
        $directorio = "evidencias";
        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }

        // Guardar archivo
        $evidencia_data = file_get_contents($_FILES['evidencias']['tmp_name']);
        $evidencia_nombre = basename($_FILES['evidencias']['name']);
        $ruta_archivo = $directorio . "/" . $evidencia_nombre;
        move_uploaded_file($_FILES['evidencias']['tmp_name'], $ruta_archivo);

        // Insertar seguimiento
        $stmt = $conexion->prepare("INSERT INTO tbl_seguimiento (
            `Código Caso`, `Fecha del Seguimiento`, `Tipo de Seguimiento`, `Acción Desarrollada`, 
            `Objetivo del Seguimiento`, `Medio de Atención`, `Entidad`, `Profesional que hace seguimiento`,
            `Profesión`, `Número de Tarjeta Profesional`, `Proyecto`, `Organismo`, `Hora Inicio`,
            `Hora Cierre`, `Observaciones`, `Tareas y Compromisos`, `Evidencias`, `Id_Caso`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("issssssssssssssssi",
            $_POST["codigo_caso"], $_POST["fecha_seguimiento"], $_POST["tipo_seguimiento"],
            $_POST["accion_desarrollada"], $_POST["objetivo"], $_POST["medio_atencion"],
            $_POST["entidad"], $_POST["profesional"], $_POST["profesion"],
            $_POST["tarjeta_profesional"], $_POST["proyecto"], $_POST["organismo"],
            $_POST["hora_inicio"], $_POST["hora_cierre"], $_POST["observaciones"],
            $_POST["tareas"], $evidencia_data, $_POST["id_caso"]
        );

        if ($stmt->execute()) {
            // Crear carpeta de PDFs si no existe
            $pdf_dir = 'pdf_guardados';
            if (!is_dir($pdf_dir)) {
                mkdir($pdf_dir, 0777, true);
            }

            // Generar PDF
            $pdf = new FPDF();
            $pdf->AddPage();

            // Logo
            $logo_path = 'img/LOGO_SPCC.jpeg';
            if (file_exists($logo_path)) {
                $pdf->Image($logo_path, 90, 10, 30);
            }
            $pdf->Ln(40);

            // Título
            $pdf->SetFont('Arial','B',14);
            $pdf->SetTextColor(0, 51, 102);
            $pdf->Cell(0, 10, 'SEGUIMIENTO DE CASO', 0, 1, 'C');
            $pdf->Cell(0, 10, 'SECRETARÍA DE PAZ Y CULTURA CIUDADANA', 0, 1, 'C');
            $pdf->Ln(10);

            // Marco
            $marcoX = 15;
            $marcoY = 70;
            $marcoW = 180;
            $marcoH = 200;
            $pdf->SetDrawColor(0, 102, 204);
            $pdf->Rect($marcoX, $marcoY, $marcoW, $marcoH);
            $pdf->Rect($marcoX + 1.5, $marcoY + 1.5, $marcoW - 3, $marcoH - 3);

            // Contenido
            $pdf->SetFont('Arial', '', 12);
            $pdf->SetXY($marcoX + 7, $marcoY + 10);
            $campos = [
                'Código Caso' => $_POST["codigo_caso"],
                'Fecha del Seguimiento' => $_POST["fecha_seguimiento"],
                'Tipo de Seguimiento' => $_POST["tipo_seguimiento"],
                'Acción Desarrollada' => $_POST["accion_desarrollada"],
                'Objetivo' => $_POST["objetivo"],
                'Medio de Atención' => $_POST["medio_atencion"],
                'Entidad' => $_POST["entidad"],
                'Profesional' => $_POST["profesional"],
                'Profesión' => $_POST["profesion"],
                'Tarjeta Profesional' => $_POST["tarjeta_profesional"],
                'Proyecto' => $_POST["proyecto"],
                'Organismo' => $_POST["organismo"],
                'Hora Inicio' => $_POST["hora_inicio"],
                'Hora Cierre' => $_POST["hora_cierre"],
                'Observaciones' => $_POST["observaciones"],
                'Tareas y Compromisos' => $_POST["tareas"]
            ];

            foreach ($campos as $campo => $valor) {
                $pdf->SetX($marcoX + 7);
                $pdf->MultiCell($marcoW - 14, 8, mb_convert_encoding("$campo: $valor", 'ISO-8859-1', 'UTF-8'));
                $pdf->Ln(1);
            }

            
           

            // Pie de página
            $pdf->SetY(-37);
            $pdf->SetDrawColor(200, 200, 200);
            $pdf->SetFont('Arial', 'I', 10);
            $pdf->Cell(0, 10, 'Sistema de Seguimiento al Caso- Alcaldía de Santiago de Cali', 0, 0, 'C');

            // Guardar y mostrar
            $nombre_pdf = "seguimiento_" . $_POST["codigo_caso"] . "_" . date("Ymd_His") . ".pdf";
            $ruta_pdf = $pdf_dir . "/" . $nombre_pdf;
            $pdf->Output("F", $ruta_pdf); // Guardar en servidor
            $pdf->Output("I", $nombre_pdf); // Mostrar al usuario
            exit;
        } else {
            $mensaje = "Error al registrar seguimiento: " . $stmt->error;
        }
    }
}
?>

<!-- HTML y formulario  -->


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Seguimiento</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #e6f0ff; padding: 20px; color: #003366; }
        h2 { color: #004080; }
        form { background-color: #f0f8ff; padding: 20px; border-radius: 10px; border: 2px solid #3399ff; max-width: 700px; margin: auto; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 8px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #3399ff; }
        input[type="submit"] { background-color: #007acc; color: white; cursor: pointer; }
        input[type="submit"]:hover { background-color: #005f99; }
        .resultado { background-color: #cce6ff; padding: 10px; border-radius: 5px; margin-top: 10px; }
        .mensaje { color: green; font-weight: bold; text-align: center; }
    </style>

            <li class="nav-item">
                <a href="index.php" class="nav-link">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-check" viewBox="0 0 16 16">
                  <path d="M7.293 1.5a1 1 0 0 1 1.414 0L11 3.793V2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v3.293l2.354 2.353a.5.5 0 0 1-.708.708L8 2.207l-5 5V13.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 1 0 1h-4A1.5 1.5 0 0 1 2 13.5V8.207l-.646.647a.5.5 0 1 1-.708-.708z"/>
                  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.707l.547.547 1.17-1.951a.5.5 0 1 1 .858.514"/>
                  </svg>
                  <p>Inicio</p>
                </a>
              </li>
              <br>



</head>
<body>
    <h1><center>Buscar Persona y Registrar Seguimiento</center></h1>
    <form method="post" enctype="multipart/form-data">
        <label for="numero_identificacion">Número de Identificación:</label>
        <input type="number" name="numero_identificacion" required>
        <input type="submit" name="buscar" value="Buscar">
    </form>

    <?php if (!empty($datos_formulario)) { ?>
        <div class="resultado">
            <p><strong>Nombre:</strong> <?= htmlspecialchars($datos_formulario['nombre']) ?></p>
            <p><strong>Organización:</strong> <?= htmlspecialchars($datos_formulario['nombre_organizacion']) ?></p>
            <p><strong>Entidad:</strong> <?= htmlspecialchars($datos_formulario['entidad']) ?></p>
        </div>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id_caso" value="<?= $datos_formulario['id_formulario'] ?>">

            <label>Código Caso:</label>
            <input type="number" name="codigo_caso" required>

            <label>Fecha del Seguimiento:</label>
            <input type="date" name="fecha_seguimiento" required>

            <div class="form-group">
                <label for="tipo_seguimiento">Tipo de Seguimiento</label>
                <select name="tipo_seguimiento" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>Juridíco</option>
                  <option>Psicosocial</option>
                  <option>Otro</option>
                  </select>
              </div>
            
               


            <label>Acción Desarrollada:</label>
            <textarea name="accion_desarrollada" required></textarea>

            <label>Objetivo del Seguimiento:</label>
            <input type="text" name="objetivo" required>

           <div class="form-group">
                <label for="medio_atencion">Medio de atención</label>
                <select name="medio_atencion" class="form-control custom-select"required>
                  <option selected disabled>Seleccione la opcion </option>
                  <option>Presencial</option>
                  <option>Virtual</option>
                  <option>Otro</option>
                  </select>
              </div>     
            
               <div class="form-group">
                <label for="entidad">Seleccione la entidad donde se adelanta el caso</label>
                <select name="entidad" class="form-control custom-select">
                  <option selected disabled>Seleccione  opción</option>  
                  <option>Secretaría de Seguridad y Justicia</option>
                  <option>Policia Nacional</option>
                  <option>Fiscalía General de la Nación</option>
                  <option>Defensoría del Pueblo</option>
                  <option>Personería</option>
                  <option>Unidad Nacional de Protección</option>
                  <option>Gobernaciónl</option>
                  <option>Otra</option>
                  </select>
            </di>

            <label>Profesional:</label>
            <input type="text" name="profesional" required>

            <label>Profesión:</label>
            <input type="text" name="profesion" required>

            <label>Tarjeta Profesional:</label>
            <input type="text" name="tarjeta_profesional">

            <label>Proyecto al que pertenece:</label>
            <input type="text" name="proyecto">

            <label>Organismo al que representa:</label>
            <input type="text" name="organismo">

            <label>Hora Inicio:</label>
            <input type="time" name="hora_inicio">

            <label>Hora Cierre:</label>
            <input type="time" name="hora_cierre">

            <label>Observaciones:</label>
            <textarea name="observaciones"></textarea>

            <label>Tareas y Compromisos:</label>
            <textarea name="tareas"></textarea>

            <label>Evidencias (archivo):</label>
            <input type="file" name="evidencias" accept=".pdf,.jpg,.png">

            <input type="submit" name="guardar" value="Registrar Seguimiento y Generar PDF">
        </form>
    <?php } ?>

    <?php if (!empty($mensaje)) echo "<p class='mensaje'>$mensaje</p>"; ?>
</body>
</html>
