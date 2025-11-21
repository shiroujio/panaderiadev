document.addEventListener('DOMContentLoaded', () => {
  const tablaProveedoresBody = document.querySelector('#tablaProveedores tbody');
  const modal = document.getElementById('modalEditarProveedor');
  const idInput = document.getElementById('editIdProveedor');
  const nombreInput = document.getElementById('editNombreProveedor');
  const telInput = document.getElementById('editTelefonoProveedor');
  const correoInput = document.getElementById('editCorreoProveedor');
  const btnCancelar = document.getElementById('btnCancelarProveedor');
  const btnGuardar = document.getElementById('btnGuardarProveedor');

  async function cargarProveedores() {
    try {
      const resp = await fetch('./controllers/ProveedorController.php?accion=todos');
      if (!resp.ok) throw new Error('Error al cargar proveedores');

      const proveedores = await resp.json();
      tablaProveedoresBody.innerHTML = '';

      proveedores.forEach(p => {
  const isActivo = p.estado === 'activo';

  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td>${p.Id_Proveedor}</td>
    <td>${p.Nombre}</td>
    <td>${p.Telefono}</td>
    <td>${p.Correo}</td>
    <td>${p.estado}</td>
    <td>
      <button class="btn-editar"
              data-id="${p.Id_Proveedor}"
              data-nombre="${p.Nombre}"
              data-telefono="${p.Telefono}"
              data-correo="${p.Correo}"
              ${!isActivo ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''}>
        Editar
      </button>
      <button class="btn-estado" data-id="${p.Id_Proveedor}" data-estado="${p.estado}">
        ${p.estado === 'activo' ? 'Dar de baja' : 'Dar de alta'}
      </button>
    </td>
  `;
  tablaProveedoresBody.appendChild(tr);
});

      document.querySelectorAll('.btn-editar').forEach(btn => {
        btn.addEventListener('click', () => {
          idInput.value = btn.dataset.id;
          nombreInput.value = btn.dataset.nombre;
          telInput.value = btn.dataset.telefono;
          correoInput.value = btn.dataset.correo;
          modal.style.display = 'block';
        });
      });

      document.querySelectorAll('.btn-estado').forEach(btn => {
        btn.addEventListener('click', async () => {
          const id = btn.dataset.id;
          const nuevoEstado = btn.dataset.estado === 'activo' ? 'inactivo' : 'activo';
          if (!confirm(`¿Deseas cambiar el estado a ${nuevoEstado}?`)) return;

          const resp = await fetch('./controllers/ProveedorController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              action: 'cambiar_estado',
              id: parseInt(id),
              estado: nuevoEstado
            })
          });

          const data = await resp.json();
          alert(data.mensaje);
          if (data.success) cargarProveedores();
        });
      });
    } catch (err) {
      alert('Error cargando proveedores.');
    }
  }

  btnCancelar.addEventListener('click', () => {
    modal.style.display = 'none';
  });

  btnGuardar.addEventListener('click', async () => {
    const id = parseInt(idInput.value);
    const nombre = nombreInput.value.trim();
    const telefono = telInput.value.trim();
    const correo = correoInput.value.trim();

    if (!nombre || !telefono || !correo) {
      alert('Todos los campos son obligatorios.');
      return;
    }

    const resp = await fetch('./controllers/ProveedorController.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        action: 'editar_proveedor',
        id,
        nombre,
        telefono,
        correo
      })
    });

    const data = await resp.json();
    alert(data.mensaje);
    if (data.success) {
      modal.style.display = 'none';
      cargarProveedores();
    }
  });

  cargarProveedores();
});
