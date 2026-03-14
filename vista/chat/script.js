document.getElementById('chat-form').addEventListener('submit', function (e) {
  e.preventDefault();

  const nombre = document.getElementById('nombre').value;
  const identidad = document.getElementById('identidad').value;
  const mensaje = document.getElementById('mensaje').value;

  const chatBox = document.getElementById('chat-box');
  chatBox.innerHTML += `<p><strong>${nombre}</strong> (${identidad}): ${mensaje}</p>`;

  const respuesta = `
    <p><strong>Secretaría de Paz y Cultura Ciudadana - Ruta Distrital de Atención a Líderes Sociales</strong></p>
    <p>📍 Calle 14 N # 6N-23 Oficina 902 - Edificio San Marino</p>
    <p>📞 Teléfono/WhatsApp: +57-3002426981</p>
    <p>✉️ E-mail: orientacion_lideressociales@cali.gov.co</p>
  `;

  chatBox.innerHTML += `<div class="respuesta">${respuesta}</div>`;
  chatBox.scrollTop = chatBox.scrollHeight;

  // Limpiar campos
  document.getElementById('chat-form').reset();
});
