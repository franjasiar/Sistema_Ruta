<?php
// guardar_cita.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Obtener y validar datos del formulario
        $fecha = $_POST['fecha'] ?? null;
        $hora = $_POST['hora'] ?? null;
        $tipo_atencion = $_POST['tipo_atencion'] ?? null;
        $usuario_id = !empty($_POST['usuario_id']) ? $_POST['usuario_id'] : null; // Ahora puede ser NULL
        $nombre = $_POST['nombre'] ?? null;
        $telefono = $_POST['telefono'] ?? null;
        $email = $_POST['email'] ?? null;
        $disponible = isset($_POST['disponible']) ? 1 : 0;
        
        // Validaciones básicas
        $errores = [];
        
        if (empty($fecha)) {
            $errores[] = "La fecha es requerida";
        }
        
        if (empty($hora)) {
            $errores[] = "La hora es requerida";
        }
        
        if (empty($tipo_atencion)) {
            $errores[] = "El tipo de atención es requerido";
        }
        
        if (empty($nombre)) {
            $errores[] = "El nombre es requerido";
        }
        
        if (empty($telefono)) {
            $errores[] = "El teléfono es requerido";
        }
        
        if (empty($email)) {
            $errores[] = "El email es requerido";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El email no es válido";
        }
        
        // Si hay errores, redirigir con mensaje
        if (!empty($errores)) {
            $mensaje_error = implode(". ", $errores);
            header("Location: formulario_cita.php?mensaje=" . urlencode($mensaje_error) . "&tipo=error");
            exit;
        }
        
        // Verificar si ya existe una cita en esa fecha y hora
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM citas WHERE fecha = ? AND hora = ?");
        $stmt->execute([$fecha, $hora]);
        if ($stmt->fetchColumn() > 0) {
            $errores[] = "Ya existe una cita programada en esta fecha y hora";
            header("Location: formulario_cita.php?mensaje=" . urlencode($errores[0]) . "&tipo=error");
            exit;
        }
        
        // Preparar la consulta SQL
        $sql = "INSERT INTO citas (fecha, hora, tipo_atencion, disponible, usuario_id, nombre, telefono, email) 
                VALUES (:fecha, :hora, :tipo_atencion, :disponible, :usuario_id, :nombre, :telefono, :email)";
        
        $stmt = $pdo->prepare($sql);
        
        // Ejecutar la consulta con los datos
        $resultado = $stmt->execute([
            ':fecha' => $fecha,
            ':hora' => $hora,
            ':tipo_atencion' => $tipo_atencion,
            ':disponible' => $disponible,
            ':usuario_id' => $usuario_id,
            ':nombre' => $nombre,
            ':telefono' => $telefono,
            ':email' => $email
        ]);
        
        if ($resultado) {
            // Redirigir con mensaje de éxito
            header("Location: formulario_cita.php?mensaje=" . urlencode("Cita agendada exitosamente") . "&tipo=exito");
            exit;
        } else {
            throw new Exception("Error al guardar la cita");
        }
        
    } catch (PDOException $e) {
        // Manejar errores de base de datos
        header("Location: formulario_cita.php?mensaje=" . urlencode("Error de base de datos: " . $e->getMessage()) . "&tipo=error");
        exit;
    } catch (Exception $e) {
        header("Location: formulario_cita.php?mensaje=" . urlencode($e->getMessage()) . "&tipo=error");
        exit;
    }
} else {
    // Si no es POST, redirigir al formulario
    header("Location: formulario_cita.php");
    exit;
}
?>