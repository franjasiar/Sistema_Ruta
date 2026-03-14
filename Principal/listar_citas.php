<?php
// listar_citas.php
require_once 'config.php';

// Obtener todas las citas
$stmt = $pdo->query("
    SELECT c.*, u.nombre as usuario_nombre 
    FROM citas c 
    LEFT JOIN usuarios u ON c.usuario_id = u.id 
    ORDER BY c.fecha DESC, c.hora DESC
");
$citas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Citas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #4CAF50;
            color: white;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .disponible {
            color: green;
            font-weight: bold;
        }
        
        .no-disponible {
            color: red;
            font-weight: bold;
        }
        
        .btn-nuevo {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .btn-nuevo:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Listado de Citas</h1>
        
        <a href="formulario_cita.php" class="btn-nuevo">+ Nueva Cita</a>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Tipo de Atención</th>
                    <th>Usuario</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Disponible</th>
                    <th>Fecha Creación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($citas as $cita): ?>
                <tr>
                    <td><?php echo $cita['id']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($cita['fecha'])); ?></td>
                    <td><?php echo $cita['hora']; ?></td>
                    <td><?php echo htmlspecialchars($cita['tipo_atencion']); ?></td>
                    <td><?php echo htmlspecialchars($cita['usuario_nombre'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($cita['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($cita['telefono']); ?></td>
                    <td><?php echo htmlspecialchars($cita['email']); ?></td>
                    <td class="<?php echo $cita['disponible'] ? 'disponible' : 'no-disponible'; ?>">
                        <?php echo $cita['disponible'] ? 'Sí' : 'No'; ?>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($cita['creada_en'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>