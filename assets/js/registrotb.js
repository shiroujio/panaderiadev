// Función para cargar roles desde php/registro.php vía GET
async function cargarRoles() {
  const select = document.getElementById('rol');
  try {
    const res = await fetch('php/registrotb.php');

    if (!res.ok) {
      throw new Error(`Error HTTP: ${res.status}`);
    }

    const text = await res.text();
    if (!text.trim().startsWith('[')) {
      throw new Error('Respuesta inesperada del servidor');
    }

    const roles = JSON.parse(text);

    if (roles.length === 0) {
      throw new Error('No se encontraron roles disponibles');
    }

    roles.forEach(rol => {
      const option = document.createElement('option');
      option.value = rol.Id_Rol;
      option.textContent = rol.Nombre_Rol;
      select.appendChild(option);
    });
  } catch (error) {
    console.error('Error al cargar roles:', error);
    const option = document.createElement('option');
    option.textContent = 'Error al cargar roles';
    option.disabled = true;
    select.appendChild(option);
  }
}

document.addEventListener('DOMContentLoaded', cargarRoles);

// Enviar formulario
document.getElementById('registroForm').addEventListener('submit', async function (e) {
  e.preventDefault();

  const formData = new FormData(this);
  const mensaje = document.getElementById('mensajeRegistro');

  try {
    const res = await fetch('php/registrotb.php', {
      method: 'POST',
      body: formData
    });

    const text = await res.text();
    mensaje.textContent = text;
    mensaje.style.color = text.includes('correctamente') ? 'green' : '#ff3333';
    mensaje.style.display = 'block';

    if (text.includes('correctamente')) {
      setTimeout(() => window.location.href = 'inicio_sesion.html', 2000);
    }
  } catch (err) {
    mensaje.textContent = 'Error de conexión con el servidor.';
    mensaje.style.color = '#ff3333';
    mensaje.style.display = 'block';
    console.error(err);
  }
});
