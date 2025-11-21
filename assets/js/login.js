document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('loginForm');
  const errorMsg = document.getElementById('mensajeError');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    errorMsg.textContent = '';

    const nombreUsuario = form.usuario.value.trim();
    const contrasena = form.contrasena.value;

    if (!nombreUsuario || !contrasena) {
      errorMsg.textContent = 'Completa todos los campos.';
      return;
    }

    try {
      const response = await fetch('./controllers/login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ nombre_usuario: nombreUsuario, contrasena })
      });

      const data = await response.json();

      if (data.success) {
        window.location.href = 'index.html'; // Redirigir tras login exitoso
      } else {
        // Mostrar mensaje especial si está bloqueado
        if (data.bloqueado && data.tiempo_restante) {
          errorMsg.textContent = `Cuenta bloqueada. Intenta de nuevo en ${data.tiempo_restante} minuto(s).`;
        } else {
          errorMsg.textContent = data.message || 'Error al iniciar sesión.';
        }
      }
    } catch (err) {
      console.error(err);
      errorMsg.textContent = 'Error de red. Inténtalo de nuevo.';
    }
  });
});
