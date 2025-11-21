document.addEventListener('DOMContentLoaded', () => {
  cargarCategorias();
  cargarMateriasPrimas();

  document.getElementById('btnAgregarDetalle').addEventListener('click', agregarDetalle);
  document.getElementById('formProducto').addEventListener('submit', enviarFormulario);
});

let detallesReceta = [];

async function cargarCategorias() {
  try {
    const res = await fetch('./controllers/ProductoControllerAD.php?accion=obtenerCategorias');
    const data = await res.json();
    const select = document.getElementById('categoriaProducto');
    data.forEach(cat => {
      const option = document.createElement('option');
      option.value = cat.id;
      option.textContent = cat.nombre;
      select.appendChild(option);
    });
  } catch (error) {
    console.error('Error cargando categorías:', error);
  }
}

async function cargarMateriasPrimas() {
  try {
    const res = await fetch('./controllers/MateriaPrimaController.php');
    const data = await res.json();
    const select = document.getElementById('materiaPrimaSelect');
    data.forEach(mat => {
      const option = document.createElement('option');
      option.value = mat.Id_MateriaPrima;
      option.textContent = mat.Nombre_MateriaPrima;
      select.appendChild(option);
    });
  } catch (error) {
    console.error('Error cargando materias primas:', error);
  }
}

function agregarDetalle() {
  const materiaPrimaSelect = document.getElementById('materiaPrimaSelect');
  const cantidadInput = document.getElementById('cantidadMateria');
  const id = materiaPrimaSelect.value;
  const nombre = materiaPrimaSelect.options[materiaPrimaSelect.selectedIndex].text;
  const cantidad = parseFloat(cantidadInput.value);

  if (!id || cantidad <= 0) {
    alert('Completa correctamente los campos.');
    return;
  }

  if (detallesReceta.some(mp => mp.id == id)) {
    alert('Ya se agregó esta materia prima.');
    return;
  }

  detallesReceta.push({ id, cantidad });
  actualizarTablaDetalles();
  materiaPrimaSelect.value = '';
  cantidadInput.value = '';
}

function actualizarTablaDetalles() {
  const tbody = document.querySelector('#tablaDetalles tbody');
  tbody.innerHTML = '';

  detallesReceta.forEach((detalle, index) => {
    const tr = document.createElement('tr');

    const tdMateria = document.createElement('td');
    tdMateria.textContent = document.querySelector(`#materiaPrimaSelect option[value="${detalle.id}"]`).textContent;
    tr.appendChild(tdMateria);

    const tdCantidad = document.createElement('td');
    tdCantidad.textContent = detalle.cantidad;
    tr.appendChild(tdCantidad);

    const tdAccion = document.createElement('td');
    const btnEliminar = document.createElement('button');
    btnEliminar.textContent = 'Eliminar';
    btnEliminar.className = 'btn-verde';
    btnEliminar.style.backgroundColor = '#dc3545';
    btnEliminar.addEventListener('click', () => {
      detallesReceta.splice(index, 1);
      actualizarTablaDetalles();
    });
    tdAccion.appendChild(btnEliminar);
    tr.appendChild(tdAccion);

    tbody.appendChild(tr);
  });
}

async function enviarFormulario(e) {
  e.preventDefault();
  const mensaje = document.getElementById('mensaje');
  mensaje.textContent = '';

  if (detallesReceta.length === 0) {
    mensaje.style.color = 'red';
    mensaje.textContent = 'Agrega al menos una materia prima.';
    return;
  }

  const form = e.target;
  const formData = new FormData(form);
  formData.append('receta', JSON.stringify(detallesReceta));

  try {
    const res = await fetch('./controllers/ProductoControllerAD.php', {
      method: 'POST',
      body: formData
    });

    const data = await res.json();

    if (data.success) {
      mensaje.style.color = 'green';
      mensaje.textContent = 'Producto guardado correctamente.';
      form.reset();
      detallesReceta = [];
      actualizarTablaDetalles();
    } else {
      mensaje.style.color = 'red';
      mensaje.textContent = data.error || 'Error al guardar.';
    }
  } catch (error) {
    mensaje.style.color = 'red';
    mensaje.textContent = 'Error de comunicación con el servidor.';
    console.error(error);
  }
}
