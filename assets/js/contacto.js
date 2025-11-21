document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('contactForm');
  const respuesta = document.getElementById('respuestaContacto');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(form);

    try {
      const res = await fetch('./controllers/contacto.php', {
        method: 'POST',
        body: formData
      });

      const result = await res.text();
      respuesta.textContent = result;
      respuesta.style.color = result.includes('éxito') ? 'green' : 'red';
      form.reset();
    } catch (error) {
      respuesta.textContent = 'Error al enviar el mensaje. Intenta más tarde.';
      respuesta.style.color = 'red';
    }
  });
});
