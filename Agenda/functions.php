<?php
// functions.php
session_start();

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'calendario_citas');

class Database {
    private $conn;
    
    public function __construct() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->conn->connect_error) {
            die("Error de conexión: " . $this->conn->connect_error);
        }
        
        $this->conn->set_charset("utf8");
    }
    
    public function getConnection() {
        return $this->conn;
    }
}

class CitaManager {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    // Obtener todas las citas de una fecha específica
    public function getCitasPorFecha($fecha) {
        $stmt = $this->db->prepare("SELECT * FROM citas WHERE fecha = ? ORDER BY hora");
        $stmt->bind_param("s", $fecha);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $citas = array();
        while ($row = $result->fetch_assoc()) {
            $citas[] = $row;
        }
        
        return $citas;
    }
    
    // Agendar nueva cita
    public function agendarCita($datos) {
        $stmt = $this->db->prepare("
            INSERT INTO citas (nombre_cliente, email_cliente, telefono, fecha, hora, servicio, duracion, notas) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param(
            "ssssssis",
            $datos['nombre'],
            $datos['email'],
            $datos['telefono'],
            $datos['fecha'],
            $datos['hora'],
            $datos['servicio'],
            $datos['duracion'],
            $datos['notas']
        );
        
        if ($stmt->execute()) {
            $id_cita = $stmt->insert_id;
            $this->enviarConfirmacion($datos, $id_cita);
            return array('success' => true, 'id' => $id_cita);
        } else {
            return array('success' => false, 'error' => $stmt->error);
        }
    }
    
    // Enviar correo de confirmación
    private function enviarConfirmacion($datos, $id_cita) {
        $to = $datos['email'];
        $subject = "Confirmación de cita #$id_cita";
        
        $message = "
        <html>
        <head>
            <title>Confirmación de Cita</title>
        </head>
        <body>
            <h2>Confirmación de Cita</h2>
            <p>Estimado/a {$datos['nombre']},</p>
            <p>Su cita ha sido programada exitosamente.</p>
            <p><strong>Detalles:</strong></p>
            <ul>
                <li><strong>Fecha:</strong> {$datos['fecha']}</li>
                <li><strong>Hora:</strong> {$datos['hora']}</li>
                <li><strong>Servicio:</strong> {$datos['servicio']}</li>
                <li><strong>Duración:</strong> {$datos['duracion']} minutos</li>
                <li><strong>Número de cita:</strong> #$id_cita</li>
            </ul>
            <p>Por favor, llegue 10 minutos antes de su cita.</p>
            <p>Si necesita cancelar o reprogramar, contáctenos con al menos 24 horas de anticipación.</p>
            <br>
            <p>Atentamente,<br>Su Empresa</p>
        </body>
        </html>
        ";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: citas@empresa.com" . "\r\n";
        
        // En un entorno real, usarías PHPMailer o similar
        // mail($to, $subject, $message, $headers);
        
        // Para propósitos de demostración, guardaremos en un archivo
        $log = "Correo enviado a: $to | Asunto: $subject | Fecha: " . date('Y-m-d H:i:s') . "\n";
        file_put_contents('correos.log', $log, FILE_APPEND);
    }
    
    // Obtener horas disponibles para una fecha
    public function getHorasDisponibles($fecha) {
        $config = $this->getConfiguracion();
        $citas = $this->getCitasPorFecha($fecha);
        
        $horasOcupadas = array();
        foreach ($citas as $cita) {
            $horasOcupadas[] = $cita['hora'];
        }
        
        $horasDisponibles = array();
        $hora_actual = strtotime($config['hora_inicio']);
        $hora_fin = strtotime($config['hora_fin']);
        $duracion = $config['duracion_cita'] * 60; // Convertir a segundos
        
        while ($hora_actual + $duracion <= $hora_fin) {
            $hora_formato = date('H:i', $hora_actual);
            
            if (!in_array($hora_formato, $horasOcupadas)) {
                $horasDisponibles[] = $hora_formato;
            }
            
            $hora_actual += $duracion;
        }
        
        return $horasDisponibles;
    }
    
    // Obtener configuración
    public function getConfiguracion() {
        $result = $this->db->query("SELECT * FROM configuracion LIMIT 1");
        return $result->fetch_assoc();
    }
    
    // Obtener reportes
    public function getReportes($fecha_inicio = null, $fecha_fin = null) {
        if ($fecha_inicio && $fecha_fin) {
            $stmt = $this->db->prepare("
                SELECT * FROM citas 
                WHERE fecha BETWEEN ? AND ? 
                ORDER BY fecha DESC, hora DESC
            ");
            $stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
        } else {
            $stmt = $this->db->prepare("
                SELECT * FROM citas 
                WHERE fecha >= CURDATE() 
                ORDER BY fecha, hora
            ");
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        $citas = array();
        while ($row = $result->fetch_assoc()) {
            $citas[] = $row;
        }
        
        return $citas;
    }
    
    // Verificar citas para recordatorios
    public function verificarRecordatorios() {
        $config = $this->getConfiguracion();
        $horas_recordatorio = $config['tiempo_recordatorio'];
        
        $stmt = $this->db->prepare("
            SELECT * FROM citas 
            WHERE fecha = DATE_ADD(CURDATE(), INTERVAL 1 DAY)
            AND estado = 'confirmada'
        ");
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        $citas_recordatorio = array();
        while ($row = $result->fetch_assoc()) {
            $citas_recordatorio[] = $row;
        }
        
        return $citas_recordatorio;
    }
}
?>