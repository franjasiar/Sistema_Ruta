<?php
session_start();

// Inicializar el paso actual si no existe
if (!isset($_SESSION['paso'])) {
    $_SESSION['paso'] = 0;
    $_SESSION['conversacion'] = [];
}

// Manejar limpieza de conversación
if (isset($_GET['limpiar'])) {
    $_SESSION['conversacion'] = [];
    $_SESSION['paso'] = 0;
    header("Location: " . str_replace("?limpiar=1", "", $_SERVER['REQUEST_URI']));
    exit;
}

// Capturar entrada del usuario
$input = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : "";

// Agregar mensaje del usuario a la conversación si existe
if (!empty($input)) {
    $_SESSION['conversacion'][] = ['usuario' => $input];
}

// Pasos de la conversación
switch ($_SESSION['paso']) {
    case 0:
        $respuesta = "👋 ¡Hola! Bienvenido al Chatbot de la Ruta Distrital de Promoción, Prevención y Protección inicial de las Violencias Individuales y Colectivas contra Líderes, Lideresas Sociales, Defensores y Defensoras de Derechos Humanos, Organizaciones y Movimientos Sociales de la Secretaría de Paz y Cultura Ciudadana. ¿Cuál es tu nombre?";
        $_SESSION['paso'] = 1;
        break;

    case 1:
        $_SESSION['nombre'] = $input;
        $respuesta = "✅ Gracias, " . htmlspecialchars($_SESSION['nombre']) . ". Por favor, ingresa tu número de identificación.";
        $_SESSION['paso'] = 2;
        break;

    case 2:
        $_SESSION['identificacion'] = $input;
        $respuesta = "📞 Perfecto. Ahora ingresa tu número de contacto.";
        $_SESSION['paso'] = 3;
        break;

    case 3:
        $_SESSION['contacto'] = $input;
        $respuesta = "ℹ️ Gracias. Finalmente, ¿cuál es la razón de tu consulta?<br><br>
                      <div class='opciones-consulta'>
                        <div class='opcion' data-value='ruta'>📋 Ruta de Atención</div>
                        <div class='opcion' data-value='general'>🏢 Información General</div>
                      </div>";
        $_SESSION['paso'] = 4;
        break;

    case 4:
        $_SESSION['razon'] = strtolower($input);

        if ($_SESSION['razon'] === "ruta") {
            $respuesta = "📌 <b>Ruta Distrital de Promoción, Prevención y Protección inicial</b><br><br>
                          
                          <b>Contacto:</b><br>
                          ☎️ Tel/WhatsApp: <b>3002426981</b><br>
                          📧 Email: <b>orientacion_lideressociales@cali.gov.co</b><br>
                          📍 Ubicación: Edificio San Marino, Calle 14N # 6N - 23 Oficina 902 - piso 9<br><br>
                          
                          <b>Servicios:</b><br>
                          • Atención a líderes sociales<br>
                          • Protección contra violencias<br>
                          • Asesoría en derechos humanos<br>
                          • Apoyo a organizaciones sociales";
        } else {
            $respuesta = "📌 <b>Información General - Secretaría de Paz y Cultura Ciudadana</b><br><br>
                          
                          📍 <b>Ubicación:</b> Edificio San Marino, Calle 14N # 6N - 23<br><br>
                          
                          <b>📞 Líneas de Contacto:</b><br>
                          • Línea nacional: <b>01 8000 222 195</b><br>
                          • Líneas locales: <b>195 - +57 6028879020</b><br>
                          • Línea gratuita: <b>01 8000 512 734</b><br>
                          • Línea anticorrupción: <b>157</b><br><br>
                          
                          <b>Servicios:</b><br>
                          • Cultura ciudadana<br>
                          • Construcción de paz<br>
                          • Prevención de violencias<br>
                          • Participación comunitaria";
        }

        // Agregar opción para nueva consulta
        $respuesta .= "<br><div class='nueva-consulta'>¿Necesitas otra consulta? Escribe <b>'hola'</b> para comenzar de nuevo.</div>";
        
        // No reiniciamos inmediatamente para permitir ver la información
        $_SESSION['paso'] = 5;
        break;
        
    case 5:
        if (strtolower($input) === "hola") {
            $respuesta = "¡Hola de nuevo! ¿En qué puedo ayudarte? ¿Cuál es tu nombre?";
            $_SESSION['paso'] = 1;
        } else {
            $respuesta = "Para realizar una nueva consulta, escribe <b>'hola'</b>.";
        }
        break;

    default:
        $respuesta = "⚠️ Ha ocurrido un error. Reiniciando conversación.";
        $_SESSION['paso'] = 0;
        break;
}

// Agregar respuesta del bot a la conversación
$_SESSION['conversacion'][] = ['bot' => $respuesta];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot - Ruta</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --color-primary: #0d47a1;
            --color-secondary: #ff6f00;
            --color-accent: #4caf50;
            --color-light: #f5f7f9;
            --color-dark: #333;
            --color-bot: #e8eaf6;
            --color-user: #e3f2fd;
            --color-warning: #ff9800;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7f9 0%, #e4e8f0 100%);
            color: var(--color-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        header {
            background: var(--color-primary);
            color: white;
            padding: 15px 20px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
        }
        
        header img {
            height: 60px;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        
        .header-content h1 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .header-content p {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .chat-container {
            flex: 1;
            max-width: 800px;
            width: 100%;
            margin: 20px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        
        .chat-header {
            background: var(--color-primary);
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .chat-controls {
            display: flex;
            gap: 10px;
        }
        
        .btn-clear {
            background: var(--color-warning);
            color: white;
            border: none;
            border-radius: 20px;
            padding: 8px 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        
        .btn-clear:hover {
            background: #f57c00;
        }
        
        .chat-header i {
            font-size: 1.2rem;
        }
        
        .chat-box {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-height: 500px;
            background: var(--color-light);
        }
        
        .message {
            max-width: 80%;
            padding: 12px 16px;
            border-radius: 18px;
            position: relative;
            line-height: 1.5;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .bot-message {
            align-self: flex-start;
            background: var(--color-bot);
            color: var(--color-dark);
            border-bottom-left-radius: 5px;
        }
        
        .user-message {
            align-self: flex-end;
            background: var(--color-primary);
            color: white;
            border-bottom-right-radius: 5px;
        }
        
        .chat-form {
            display: flex;
            padding: 15px;
            background: white;
            border-top: 1px solid #e0e0e0;
        }
        
        .chat-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 24px;
            outline: none;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .chat-input:focus {
            border-color: var(--color-primary);
        }
        
        .chat-submit {
            margin-left: 10px;
            padding: 12px 20px;
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 24px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .chat-submit:hover {
            background: #1565c0;
        }
        
        .opciones-consulta {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }
        
        .opcion {
            background: var(--color-secondary);
            color: white;
            padding: 10px 15px;
            border-radius: 20px;
            cursor: pointer;
            transition: transform 0.2s, background 0.2s;
            text-align: center;
            flex: 1;
            min-width: 150px;
        }
        
        .opcion:hover {
            background: #e65100;
            transform: translateY(-2px);
        }
        
        .nueva-consulta {
            margin-top: 15px;
            padding: 10px;
            background: #e8f5e9;
            border-radius: 8px;
            border-left: 4px solid var(--color-accent);
        }
        
        .chat-info {
            text-align: center;
            padding: 10px;
            font-size: 0.8rem;
            color: #666;
            background: #fff3e0;
            border-top: 1px solid #ffe0b2;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn-home {
            background: var(--color-accent);
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        
        .btn-home:hover {
            background: #388e3c;
        }
        
        .empty-chat {
            text-align: center;
            padding: 30px;
            color: #666;
            font-style: italic;
        }
        
        /* Responsive */
        @media (max-width: 600px) {
            .chat-container {
                margin: 10px;
                border-radius: 12px;
            }
            
            .message {
                max-width: 90%;
            }
            
            .opciones-consulta {
                flex-direction: column;
            }
            
            header {
                flex-direction: column;
                text-align: center;
                padding: 10px;
            }
            
            .header-content h1 {
                font-size: 1.2rem;
            }
            
            .chat-header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            
            .chat-controls {
                width: 100%;
                justify-content: center;
            }
            
            .chat-info {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <img src="../LOGO_SPCC.png" alt="SPCC">
        <div class="header-content">
            <h1>Secretaría de Paz y Cultura Ciudadana</h1>
            <p>Chatbot Secretaría de Paz y Cultura Ciudadana Ruta Distrital de Atención a Líderes, Lideresas, Defensores, Defensoras de DDHH</p>
        </div>
    </header>
    
    <div class="chat-container">
        <div class="chat-header">
            <div>
                <i class="fas fa-robot"></i>
                <span>Asistente Virtual</span>
            </div>
            <div class="chat-controls">
                <a href="?limpiar=1" class="btn-clear">
                    <i class="fas fa-broom"></i> Limpiar Chat
                </a>
            </div>
        </div>
        
        <div class="chat-box" id="chatBox">
            <?php
            // Mostrar historial de conversación
            if (!empty($_SESSION['conversacion'])) {
                foreach ($_SESSION['conversacion'] as $mensaje) {
                    if (isset($mensaje['usuario'])) {
                        echo '<div class="message user-message"><strong>Tú:</strong> ' . htmlspecialchars($mensaje['usuario']) . '</div>';
                    } else {
                        echo '<div class="message bot-message"><strong>Bot:</strong> ' . $mensaje['bot'] . '</div>';
                    }
                }
            } else {
                echo '<div class="empty-chat">La conversación está vacía. ¡Comienza a chatear!</div>';
            }
            ?>
        </div>
        
        <form method="post" class="chat-form">
            <input type="text" name="mensaje" class="chat-input" placeholder="Escribe tu mensaje..." required autocomplete="off">
            <button type="submit" class="chat-submit">
                Enviar <i class="fas fa-paper-plane"></i>
            </button>
        </form>
        
        <div class="chat-info">
            <div>
                <i class="fas fa-info-circle"></i> Este chatbot está diseñado para brindarte información general sobre nuestros servicios.
            </div>
            <a href="../index.php" class="btn-home">
                <i class="fas fa-home"></i> Volver al Inicio
            </a>
        </div>
    </div>

    <script>
        // Desplazar al final del chat
        function scrollToBottom() {
            const chatBox = document.getElementById('chatBox');
            chatBox.scrollTop = chatBox.scrollHeight;
        }
        
        // Inicializar eventos para las opciones clickeables
        document.addEventListener('DOMContentLoaded', function() {
            scrollToBottom();
            
            // Agregar funcionalidad a las opciones
            const opciones = document.querySelectorAll('.opcion');
            opciones.forEach(opcion => {
                opcion.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    document.querySelector('input[name="mensaje"]').value = value;
                    document.querySelector('form').submit();
                });
            });
            
            // Confirmación para limpiar el chat
            const btnClear = document.querySelector('.btn-clear');
            if (btnClear) {
                btnClear.addEventListener('click', function(e) {
                    if (!confirm('¿Estás seguro de que deseas limpiar la conversación? Se perderá todo el historial.')) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
</body>
</html>