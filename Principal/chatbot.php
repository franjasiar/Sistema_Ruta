<?php
session_start();
include 'includes/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat de Atención - Alcaldía de Cali</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
    <style>
        /* Estilos mejorados para el chat */
        :root {
            --primary-blue: #0055a4;
            --secondary-blue: #0093d7;
            --accent-blue: #002d5a;
            --light-bg: #f8faff;
            --message-bot: #f0f2f5;
            --message-user: #0055a4;
            --shadow-sm: 0 2px 10px rgba(0,0,0,0.05);
            --shadow-md: 0 5px 20px rgba(0,85,164,0.1);
            --shadow-lg: 0 10px 30px rgba(0,85,164,0.15);
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9edf5 100%);
            min-height: 100vh;
        }

        /* Tarjeta principal del chat */
        .chat-card {
            border: none;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            background: white;
            margin-top: 30px;
            margin-bottom: 30px;
        }

        /* Header del chat mejorado */
        .chat-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            padding: 25px 30px;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .chat-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .chat-header h5 {
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chat-header i {
            font-size: 2rem;
            background: rgba(255,255,255,0.2);
            padding: 10px;
            border-radius: 15px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .chat-header small {
            display: block;
            font-size: 0.9rem;
            opacity: 0.9;
            margin-top: 8px;
            position: relative;
            z-index: 1;
        }

        /* Contenedor de mensajes */
        .chat-messages {
            height: 450px;
            overflow-y: auto;
            padding: 30px;
            background: linear-gradient(135deg, #ffffff, #f8faff);
            scroll-behavior: smooth;
        }

        /* Estilo de los mensajes */
        .message {
            margin-bottom: 20px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Mensaje del bot */
        .bot-message .message-wrapper {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .bot-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: var(--shadow-sm);
            flex-shrink: 0;
        }

        .bot-content {
            background: white;
            border-radius: 20px 20px 20px 5px;
            padding: 15px 20px;
            max-width: 80%;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(0,85,164,0.1);
            position: relative;
        }

        .bot-content::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 15px;
            width: 15px;
            height: 15px;
            background: white;
            transform: rotate(45deg);
            border-left: 1px solid rgba(0,85,164,0.1);
            border-bottom: 1px solid rgba(0,85,164,0.1);
        }

        .bot-content p {
            margin: 0;
            color: #2c3e50;
            line-height: 1.5;
        }

        /* Mensaje del usuario */
        .user-message .message-wrapper {
            display: flex;
            align-items: flex-start;
            justify-content: flex-end;
            gap: 12px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: var(--shadow-sm);
            flex-shrink: 0;
        }

        .user-content {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 20px 20px 5px 20px;
            padding: 15px 20px;
            max-width: 80%;
            box-shadow: var(--shadow-md);
            position: relative;
            color: white;
        }

        .user-content::after {
            content: '';
            position: absolute;
            right: -8px;
            top: 15px;
            width: 15px;
            height: 15px;
            background: var(--secondary-blue);
            transform: rotate(45deg);
            border-right: 1px solid rgba(255,255,255,0.2);
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .user-content p {
            margin: 0;
            color: white;
        }

        /* Footer del chat */
        .chat-footer {
            padding: 25px 30px;
            background: white;
            border-top: 2px solid rgba(0,85,164,0.05);
        }

        .input-group {
            background: var(--light-bg);
            border-radius: 50px;
            padding: 5px;
            border: 2px solid transparent;
            transition: all 0.3s;
        }

        .input-group:focus-within {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(0,85,164,0.1);
        }

        .input-group input {
            border: none;
            background: transparent;
            padding: 15px 20px;
            font-size: 1rem;
        }

        .input-group input:focus {
            box-shadow: none;
            outline: none;
        }

        .input-group button {
            border-radius: 50px !important;
            padding: 12px 30px;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border: none;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }

        .input-group button:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-md);
        }

        /* Temas de consulta frecuente */
        .topics-section {
            margin-top: 40px;
            padding: 30px;
            background: white;
            border-radius: 30px;
            box-shadow: var(--shadow-md);
        }

        .topics-section h5 {
            color: var(--primary-blue);
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topics-section h5 i {
            font-size: 1.8rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .topic-badge {
            background: linear-gradient(135deg, #f8faff, #eef2f9);
            color: var(--primary-blue);
            padding: 15px 25px;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: var(--shadow-sm);
        }

        .topic-badge:hover {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            border-color: transparent;
        }

        .topic-badge i {
            font-size: 1.2rem;
            transition: transform 0.3s;
        }

        .topic-badge:hover i {
            transform: scale(1.2);
        }

        /* Indicador de escritura */
        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 15px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 20px;
        }

        .typing-indicator span {
            width: 8px;
            height: 8px;
            background: var(--primary-blue);
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-indicator span:nth-child(1) { animation-delay: 0s; }
        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); opacity: 0.6; }
            30% { transform: translateY(-10px); opacity: 1; }
        }

        /* Scrollbar personalizada */
        .chat-messages::-webkit-scrollbar {
            width: 6px;
        }

        .chat-messages::-webkit-scrollbar-track {
            background: transparent;
        }

        .chat-messages::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border-radius: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .chat-header h5 {
                font-size: 1.2rem;
            }
            
            .bot-content, .user-content {
                max-width: 90%;
            }
            
            .topic-badge {
                padding: 12px 20px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <!-- Tarjeta principal del chat -->
            <div class="chat-card">
                <div class="chat-header">
                    <h5>
                        <i class="bi bi-shield-check"></i>
                        <div>
                            Asistente Virtual - Ruta de Atención
                            <small>Protección de Derechos Humanos</small>
                        </div>
                    </h5>
                </div>
                
                <!-- Área de mensajes -->
                <div class="chat-messages" id="chatMessages">
                    <!-- Mensaje de bienvenida mejorado -->
                    <div class="message bot-message mb-3">
                        <div class="message-wrapper">
                            <div class="bot-avatar">
                                <i class="bi bi-robot"></i>
                            </div>
                            <div class="bot-content">
                                <p><strong>¡Bienvenido al sistema de atención!</strong></p>
                                <p class="mt-2">Soy el Asistente Virtual de la Ruta de Atención a lideres amenazados - Secretaría de Derechos Humanos. Estoy aquí para orientarte sobre:</p>
                                <ul class="mt-2 mb-0" style="color: #2c3e50;">
                                    <li>Rutas de atención a líderes amenazados</li>
                                    <li>Medidas de protección</li>
                                    <li>Denuncias y acompañamiento jurídico</li>
                                    <li>Contactos de emergencia</li>
                                </ul>
                                <p class="mt-2"><small>¿En qué puedo ayudarte hoy?</small></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer con input -->
                <div class="chat-footer">
                    <form id="chatForm" onsubmit="enviarMensaje(event)">
                        <div class="input-group">
                            <input type="text" class="form-control" id="mensajeInput" 
                                   placeholder="Escribe tu mensaje aquí..." required>
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-send me-2"></i>Enviar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Temas de consulta frecuente mejorados -->
            <div class="topics-section">
                <h5>
                    <i class="bi bi-lightbulb"></i>
                    Temas de consulta frecuente
                </h5>
                <div class="d-flex flex-wrap gap-3">
                    <span class="topic-badge" onclick="consultarTema('rutas')">
                        <i class="bi bi-shield-exclamation"></i>
                        Ruta de atención a líderes amenazados
                    </span>
                    <span class="topic-badge" onclick="consultarTema('proteccion')">
                        <i class="bi bi-shield-lock"></i>
                        Medidas de Protección
                    </span>
                    <span class="topic-badge" onclick="consultarTema('discriminacion')">
                        <i class="bi bi-gavel"></i>
                        Denuncias y Acompañamiento
                    </span>
                    <span class="topic-badge" onclick="consultarTema('contacto')">
                        <i class="bi bi-telephone"></i>
                        Contacto de emergencia
                    </span>
                </div>
            </div>
            
            <!-- Información adicional -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="d-flex align-items-center p-3 bg-white rounded-4 shadow-sm">
                        <i class="bi bi-clock-history text-primary fs-1 me-3"></i>
                        <div>
                            <small class="text-muted">Horario de atención</small>
                            <p class="mb-0 fw-bold">Lunes a Viernes 8:00 AM - 5:00 PM</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center p-3 bg-white rounded-4 shadow-sm">
                        <i class="bi bi-headset text-primary fs-1 me-3"></i>
                        <div>
                            <small class="text-muted">Tiempo de respuesta</small>
                            <p class="mb-0 fw-bold">Generalmente en menos de 1 minuto</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<!-- Template para indicador de escritura -->
<div id="typingTemplate" style="display: none;">
    <div class="typing-indicator">
        <span></span>
        <span></span>
        <span></span>
    </div>
</div>

<script>
// Variable para controlar el indicador de escritura
let typingTimeout;

function enviarMensaje(event) {
    event.preventDefault();
    const mensaje = document.getElementById('mensajeInput').value;
    
    if(mensaje.trim() === '') return;
    
    agregarMensajeUsuario(mensaje);
    document.getElementById('mensajeInput').value = '';
    
    // Mostrar indicador de escritura
    mostrarTypingIndicator();
    
    // Simular respuesta del bot
    setTimeout(() => {
        ocultarTypingIndicator();
        responderMensaje(mensaje);
    }, 1500);
}

function mostrarTypingIndicator() {
    const chat = document.getElementById('chatMessages');
    const template = document.getElementById('typingTemplate').innerHTML;
    chat.innerHTML += `<div class="typing-container" id="typingIndicator">${template}</div>`;
    chat.scrollTop = chat.scrollHeight;
}

function ocultarTypingIndicator() {
    const indicator = document.getElementById('typingIndicator');
    if(indicator) {
        indicator.remove();
    }
}

function agregarMensajeUsuario(mensaje) {
    const chat = document.getElementById('chatMessages');
    const mensajeHTML = `
        <div class="message user-message mb-3">
            <div class="message-wrapper">
                <div class="user-content">
                    <p>${mensaje}</p>
                </div>
                <div class="user-avatar">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </div>
    `;
    chat.innerHTML += mensajeHTML;
    chat.scrollTop = chat.scrollHeight;
}

function responderMensaje(mensaje) {
    const chat = document.getElementById('chatMessages');
    let respuesta = '';
    let icono = 'bi-info-circle';
    
    // Respuestas mejoradas del chatbot
    if(mensaje.toLowerCase().includes('hola') || mensaje.toLowerCase().includes('buenos') || mensaje.toLowerCase().includes('saludos')) {
        respuesta = '¡Hola! Encantado de saludarte. ¿En qué tema relacionado con derechos humanos y protección a líderes sociales puedo orientarte hoy?';
        icono = 'bi-emoji-smile';
    } 
    else if(mensaje.toLowerCase().includes('ruta') || mensaje.toLowerCase().includes('atención') || mensaje.toLowerCase().includes('líderes') && mensaje.toLowerCase().includes('amenazados')) {
        respuesta = `📍 <strong>Ruta de atención a líderes amenazados:</strong><br><br>
        🏢 <strong>Oficina:</strong> Subsecretaría de Derechos Humanos y Construcción de Paz<br>
        📫 <strong>Dirección:</strong> Calle 14N # 6N-23, Edificio San Marino Oficina 902<br>
        📞 <strong>Teléfono/WhatsApp 24/7:</strong> +57 300 242 6981<br>
        📧 <strong>Email:</strong> orientacion_lideressociales@cali.gov.co<br><br>
        <em>⚠️ En caso de emergencia, este canal está disponible las 24 horas.</em>`;
        icono = 'bi-shield-exclamation';
    } 
    else if(mensaje.toLowerCase().includes('protección') || mensaje.toLowerCase().includes('medidas')) {
        respuesta = `🛡️ <strong>Medidas de Protección disponibles:</strong><br><br>
        • <strong>Esquemas individuales:</strong> Acompañamiento personalizado<br>
        • <strong>Protección colectiva:</strong> Para organizaciones y comunidades<br>
        • <strong>Acompañamiento psicosocial:</strong> Apoyo emocional y psicológico<br>
        • <strong>Asesoría jurídica:</strong> Representación legal gratuita<br><br>
        📅 Solicita una cita en nuestra agenda para evaluación personalizada.`;
        icono = 'bi-shield-shaded';
    } 
    else if(mensaje.toLowerCase().includes('denuncia') || mensaje.toLowerCase().includes('jurídico') || mensaje.toLowerCase().includes('psicosocial')) {
        respuesta = `⚖️ <strong>Denuncias y Acompañamiento:</strong><br><br>
        <strong>Para denunciar vulneración de DDHH en liderazgo social:</strong><br><br>
        📞 <strong>Línea 24/7:</strong> +57 300 242 6981<br>
        🏢 <strong>Oficina:</strong> Calle 14N # 6N-23, Of. 902<br>
        📧 <strong>Email:</strong> orientacion_lideressociales@cali.gov.co<br><br>
        <strong>Acompañamiento disponible:</strong><br>
        • Psicosocial: Apoyo emocional especializado<br>
        • Jurídico: Asesoría legal gratuita<br>
        • Acompañamiento en procesos judiciales`;
        icono = 'bi-gavel';
    } 
    else if(mensaje.toLowerCase().includes('contacto') || mensaje.toLowerCase().includes('emergencia') || mensaje.toLowerCase().includes('teléfono')) {
        respuesta = `📞 <strong>Contactos de emergencia 24/7:</strong><br><br>
        <strong>Línea exclusiva líderes sociales:</strong><br>
        📱 <strong>Teléfono/WhatsApp:</strong> +57 300 242 6981<br><br>
        <strong>Oficina principal:</strong><br>
        🏢 Calle 14N # 6N-23, Edificio San Marino Oficina 902<br>
        📧 orientacion_lideressociales@cali.gov.co<br><br>
        <em>⏰ Atención presencial: Lun-Vie 8am-5pm<br>
        📞 Línea de emergencia: 24/7</em>`;
        icono = 'bi-telephone';
    } 
    else {
        respuesta = '🤝 Gracias por tu mensaje. Para brindarte la mejor orientación, ¿podrías especificar si tu consulta es sobre:\n\n• Rutas de atención a líderes amenazados\n• Medidas de protección\n• Denuncias y acompañamiento\n• Contactos de emergencia\n\nO si lo prefieres, un asesor especializado te contactará pronto.';
        icono = 'bi-question-circle';
    }
    
    const botHTML = `
        <div class="message bot-message mb-3">
            <div class="message-wrapper">
                <div class="bot-avatar">
                    <i class="bi ${icono}"></i>
                </div>
                <div class="bot-content">
                    <p>${respuesta}</p>
                </div>
            </div>
        </div>
    `;
    chat.innerHTML += botHTML;
    chat.scrollTop = chat.scrollHeight;
}

function consultarTema(tema) {
    const input = document.getElementById('mensajeInput');
    let mensaje = '';
    
    switch(tema) {
        case 'rutas':
            mensaje = '¿Cuál es la ruta de atención a líderes amenazados?';
            break;
        case 'proteccion':
            mensaje = '¿Qué medidas de protección están disponibles?';
            break;
        case 'discriminacion':
            mensaje = '¿Cómo denunciar situaciones de vulneración de DDHH en líderes sociales?';
            break;
        case 'contacto':
            mensaje = 'Números de contacto de emergencia 24/7';
            break;
    }
    
    input.value = mensaje;
    enviarMensaje(new Event('submit'));
}

// Permitir enviar con Enter
document.getElementById('mensajeInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        enviarMensaje(new Event('submit'));
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>