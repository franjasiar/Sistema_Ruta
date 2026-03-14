<?php
session_start();
include 'includes/conexion.php';

if(isset($_POST['enviar'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $mensaje = $_POST['mensaje'];
    $tipo = $_POST['tipo_consulta'];
    
    // Aquí iría el código para enviar el correo o guardar en BD
    $exito = "Mensaje enviado correctamente. Pronto te contactaremos.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Alcaldía de Cali</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-6">
            <h2 class="text-primary mb-4"><i class="bi bi-envelope-paper-fill me-2"></i>Contáctanos</h2>
            
            <?php if(isset($exito)): ?>
                <div class="alert alert-success"><?php echo $exito; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Tipo de consulta</label>
                    <select class="form-select" name="tipo_consulta" required>
                        <option value="">Seleccione una opción</option>
                        <option value="queja">Información general</option>
                        <option value="asesoria">Solicitar asesoría jurídica</option>
                        <option value="informacion">Atención de vulneración de DDHH</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nombre completo</label>
                    <input type="text" class="form-control" name="nombre" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mensaje</label>
                    <textarea class="form-control" name="mensaje" rows="5" required></textarea>
                </div>
                <button type="submit" name="enviar" class="btn btn-primary">
                    <i class="bi bi-send-check"></i> Enviar mensaje
                </button>
            </form>
        </div>
        
        <div class="col-lg-6">
            <div class="bg-light p-4 rounded">
                <h4 class="text-primary mb-4"><i class="bi bi-geo-alt-fill me-2"></i>Información de contacto</h4>
                
                <div class="mb-4">
                    <h5><i class="bi bi-building text-primary"></i> Subsecretaría de Derechos Humanos y Construcción de Paz</h5>
                    <p class="mb-1">Calle 14 N # 6N-23 Oficina 902 Edificio San Marino, Santiago de Cali</p>
                    <p class="mb-1">Horario: Lunes a Viernes 8:00 AM - 5:00 PM</p>
                </div>
                
                <div class="mb-4">
                    <h5><i class="bi bi-telephone text-primary"></i> Líneas de atención</h5>
                    <p class="mb-1"><strong>Tel:</strong> +57 (602) 8879020 - 195</p>
                    <p class="mb-1"><strong>Movil:</strong> +57 300 242 6981</p>
                    <p class="mb-1"><strong>WhatsApp:</strong> +57 300 242 6981</p>
                </div>
                
                <div class="mb-4">
                    <h5><i class="bi bi-envelope text-primary"></i> Correo electrónico</h5>
                    <p class="mb-1">orientacion_lideressociales@cali.gov.co</p>
                    
                </div>
                
                <div class="mapa mt-4">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d418.61455130492465!2d-76.53391970698166!3d3.4577047933039675!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e30a66e9adf700b%3A0xa015b99825176786!2sEdificio%20San%20Marino!5e0!3m2!1ses!2sco!4v1771224168309!5m2!1ses!2sco" 
                        width="600" 
                        height="250" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                       
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
