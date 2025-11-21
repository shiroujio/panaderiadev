document.addEventListener('DOMContentLoaded', () => {
  const tablaMateriasBody = document.querySelector('#tablaMaterias tbody');
  const modalEditar = document.getElementById('modalEditar');
  const editIdInput = document.getElementById('editId');
  const editNombreInput = document.getElementById('editNombre');
  const editDescripcionInput = document.getElementById('editDescripcion');
  const btnGuardarEdicion = document.getElementById('btnGuardarEdicion');
  const btnCancelarEdicion = document.getElementById('btnCancelarEdicion');

  // Mostrar y ocultar modal
  const mostrarModal = () => modalEditar.style.display = 'flex';
  const ocultarModal = () => modalEditar.style.display = 'none';

  // Cerrar modal al hacer clic fuera del contenido
  modalEditar.addEventListener('click', (e) => {
    if (e.target === modalEditar) ocultarModal();
  });

  // Cerrar modal con tecla ESC
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') ocultarModal();
  });

  // Cargar lista de materias primas
  async function cargarMaterias() {
    try {
      const resp = await fetch('./controllers/MateriaPrimaController.php?accion=todas');
      if (!resp.ok) throw new Error('Error en la petición');

      const materias = await resp.json();
      tablaMateriasBody.innerHTML = '';

    materias.forEach(m => {
  const isActivo = m.estado === 'activo';

  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td>${m.Id_MateriaPrima}</td>
    <td>${m.Nombre_MateriaPrima}</td>
    <td>${m.Descripcion || ''}</td>
    <td>${m.estado}</td>
    <td>
      <button class="btn-editar" 
              data-id="${m.Id_MateriaPrima}" 
              data-nombre="${m.Nombre_MateriaPrima}" 
              data-descripcion="${m.Descripcion || ''}"
              ${!isActivo ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''}>
        Editar
      </button>
      <button class="btn-cambiar-estado" data-id="${m.Id_MateriaPrima}" data-estado="${m.estado}">
        ${m.estado === 'activo' ? 'Dar de baja' : 'Dar de alta'}
      </button>
    </td>
  `;
  tablaMateriasBody.appendChild(tr);
});

      agregarEventosTabla();
    } catch (error) {
      alert('Error cargando materias primas.');
    }
  }

  // Agregar eventos a los botones de la tabla
  function agregarEventosTabla() {
    // Editar
    tablaMateriasBody.querySelectorAll('.btn-editar').forEach(btn => {
      btn.addEventListener('click', () => {
        editIdInput.value = btn.dataset.id;
        editNombreInput.value = btn.dataset.nombre;
        editDescripcionInput.value = btn.dataset.descripcion;
        mostrarModal();
      });
    });

    // Cambiar estado
    tablaMateriasBody.querySelectorAll('.btn-cambiar-estado').forEach(btn => {
      btn.addEventListener('click', async () => {
        const id = btn.dataset.id;
        const nuevoEstado = btn.dataset.estado === 'activo' ? 'inactivo' : 'activo';

        if (!confirm(`¿Seguro que deseas cambiar el estado a "${nuevoEstado}"?`)) return;

        try {
          const resp = await fetch('./controllers/MateriaPrimaController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              action: 'cambiar_estado',
              id: parseInt(id, 10),
              estado: nuevoEstado
            }),
          });
          const data = await resp.json();
          alert(data.mensaje);
          if (data.success) cargarMaterias();
        } catch (error) {
          alert('Error al cambiar estado');
        }
      });
    });
  }

  // Guardar edición
  btnGuardarEdicion.addEventListener('click', async () => {
    const id = parseInt(editIdInput.value, 10);
    const nombre = editNombreInput.value.trim();
    const descripcion = editDescripcionInput.value.trim();

    if (!nombre) {
      alert('El nombre es obligatorio');
      return;
    }

    try {
      const resp = await fetch('./controllers/MateriaPrimaController.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'editar_materia',
          id,
          nombre,
          descripcion
        }),
      });
      const data = await resp.json();
      alert(data.mensaje);
      if (data.success) {
        ocultarModal();
        cargarMaterias();
      }
    } catch (error) {
      alert('Error al guardar la edición');
    }
  });

  // Cancelar edición
  btnCancelarEdicion.addEventListener('click', ocultarModal);

  // Inicializar
  cargarMaterias();
});
