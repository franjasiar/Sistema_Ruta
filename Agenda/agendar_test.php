<?php
// agendar_test.php
require_once 'functions.php';

$citaManager = new CitaManager();

// Probar agendamiento
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'nombre' => 'Juan Pérez (Test)',
        'email' => 'test@ejemplo.com',
        'telefono' => '3001234567',
        'fecha' => date('Y-m-d'),
        'hora' => '10:00',
        'servicio' => 'Consulta General',
        'duracion' => 60,
        'notas' => 'Cita de prueba del sistema'
    ];
    
    $resultado = $citaManager->agendarCita($datos);
    
    if ($resultado['success']) {
        $mensaje = "✓ Cita agendada exitosamente! ID: #" . $resultado['id'];
        if ($resultado['email_enviado']) {
            $mensaje .= "<br>✓ Email de confirmación enviado (guardado en logs/)";
        }
    } else {
        $mensaje = "✗ Error: " . $resultado['error'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Prueba de Agendamiento</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .success { color: green; padding: 10px; background: #d4edda; }
        .error { color: red; padding: 10px; background: #f8d7da; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Prueba de Agendamiento</h2>
    
    <?php if (isset($mensaje)): ?>
        <div class="<?php echo $resultado['success'] ? 'success' : 'error'; ?>">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <p>Esta prueba creará una cita de prueba con datos predefinidos.</p>
        <button type="submit" class="btn">Probar Agendamiento</button>
    </form>
    
    <p style="margin-top: 20px;">
        <a href="index.php">← Volver al inicio</a>
    </p>
</body>
</html>