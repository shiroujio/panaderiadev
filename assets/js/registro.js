document.addEventListener('DOMContentLoaded', () => {
  const formulario = document.getElementById('registroForm');
  const mensaje = document.getElementById('mensajeRegistro');

  if (!formulario) {
    console.error('No se encontró el formulario con ID "registroForm".');
    return;
  }

  formulario.addEventListener('submit', async function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    mensaje.style.display = 'none';

    try {
      const res = await fetch('./controllers/RegistroController.php', {
        method: 'POST',
        body: formData
      });

      const text = await res.text();

      mensaje.textContent = text;
      mensaje.style.color = text.toLowerCase().includes('correctamente') ? 'green' : '#ff3333';
      mensaje.style.display = 'block';

      // Redirige si fue exitoso
      if (text.toLowerCase().includes('correctamente')) {
        setTimeout(() => {
          window.location.href = 'inicio_sesion.html';
        }, 2000);
      }
    } catch (err) {
      console.error('Error de conexión:', err);
      mensaje.textContent = 'Error de conexión con el servidor.';
      mensaje.style.color = '#ff3333';
      mensaje.style.display = 'block';
    }
  });
});
