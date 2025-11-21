document.addEventListener("DOMContentLoaded", () => {
  const detalleCompra = [];
  let indiceEdicion = -1; // índice para saber si estamos editando (-1 = no)

  function mostrarCompra() {
    document.getElementById('interfaz_compra').style.display = 'block';
    document.getElementById('modalProveedor').style.display = 'none';
    document.getElementById('modalMateria').style.display = 'none';
  }

  function ocultarCompra() {
    document.getElementById('interfaz_compra').style.display = 'none';
  }

  // Mostrar modal proveedor
  document.getElementById("btnProveedorNoExiste").addEventListener("click", () => {
    ocultarCompra();
    document.getElementById("modalProveedor").style.display = 'block';
  });

  // Cancelar proveedor
  document.getElementById("btnCancelarProveedor").addEventListener("click", () => {
    mostrarCompra();
  });

  // Mostrar modal materia
  document.getElementById("btnMateriaNoExiste").addEventListener("click", () => {
    ocultarCompra();
    document.getElementById("modalMateria").style.display = 'block';
  });

  // Cancelar materia
  document.getElementById("btnCancelarMateria").addEventListener("click", () => {
    mostrarCompra();
  });

  // Guardar proveedor
  document.getElementById("btnGuardarProveedor").addEventListener("click", async () => {
    const nombre = document.getElementById("nuevo_nombre_prov").value.trim();
    const telefono = document.getElementById("nuevo_tel_prov").value.trim();
    const correo = document.getElementById("nuevo_correo_prov").value.trim();

    if (!nombre || !telefono || !correo) return alert("Todos los campos son requeridos");

    const res = await fetch('./controllers/ProveedorController.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'agregar_proveedor', nombre, telefono, correo })
    });

    const data = await res.json();
    alert(data.mensaje);
    if (data.success) {
      mostrarCompra();
      cargarProveedores();
    }
  });

  // Guardar materia
  document.getElementById("btnGuardarMateria").addEventListener("click", async () => {
    const nombre = document.getElementById("nuevo_nombre_mat").value.trim();
    const descripcion = document.getElementById("nuevo_desc_mat").value.trim();

    if (!nombre || !descripcion) return alert("Todos los campos son requeridos");

    const res = await fetch('./controllers/MateriaPrimaController.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'agregar_materia', nombre, descripcion })
    });

    const data = await res.json();
    alert(data.mensaje);
    if (data.success) {
      mostrarCompra();
      cargarMaterias();
    }
  });

  // Agregar o actualizar detalle
  document.getElementById("btnAgregarDetalle").addEventListener("click", () => {
    const id = document.getElementById("id_materia").value;
    const nombre = document.querySelector(`#id_materia option:checked`).textContent;
    const cantidad = parseInt(document.getElementById("cantidad").value);

    if (!id || isNaN(cantidad) || cantidad <= 0) {
      return alert("Campos inválidos");
    }

    if (indiceEdicion === -1) {
      // Validar que no se agregue materia repetida si no estamos editando
      if (detalleCompra.some(item => item.id_materia === id)) {
        return alert("Esta materia prima ya está agregada al detalle.");
      }

      detalleCompra.push({ id_materia: id, nombre, cantidad });
    } else {
      // Editando el detalle existente
      // Validar que no se cambie a un id ya existente en otro índice
      if (detalleCompra.some((item, idx) => item.id_materia === id && idx !== indiceEdicion)) {
        return alert("Esta materia prima ya está agregada al detalle.");
      }

      detalleCompra[indiceEdicion] = { id_materia: id, nombre, cantidad };
      indiceEdicion = -1;

      document.getElementById("btnAgregarDetalle").textContent = "Agregar Detalle";
    }

    limpiarCamposDetalle();
    renderDetalle();
  });

  function limpiarCamposDetalle() {
    document.getElementById("id_materia").value = "";
    document.getElementById("cantidad").value = "";
  }

  function renderDetalle() {
    const cuerpo = document.getElementById("detalleTabla");
    if (detalleCompra.length === 0) {
      cuerpo.innerHTML = `<tr><td colspan="3" style="text-align:center;">No hay detalles agregados</td></tr>`;
      return;
    }

    cuerpo.innerHTML = detalleCompra.map((p, index) => `
      <tr>
        <td>${p.nombre}</td>
        <td>${p.cantidad}</td>
        <td>
          <button type="button" class="btn-editar" data-index="${index}">Editar</button>
          <button type="button" class="btn-eliminar" data-index="${index}">Eliminar</button>
        </td>
      </tr>
    `).join('');

    // Asignar eventos a botones Editar
    document.querySelectorAll('.btn-editar').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const idx = parseInt(e.target.getAttribute('data-index'));
        const item = detalleCompra[idx];
        document.getElementById("id_materia").value = item.id_materia;
        document.getElementById("cantidad").value = item.cantidad;
        indiceEdicion = idx;
        document.getElementById("btnAgregarDetalle").textContent = "Actualizar Detalle";
      });
    });

    // Asignar eventos a botones Eliminar
    document.querySelectorAll('.btn-eliminar').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const idx = parseInt(e.target.getAttribute('data-index'));
        if (confirm("¿Seguro que quieres eliminar este detalle?")) {
          detalleCompra.splice(idx, 1);
          // Si estaba editando ese detalle, resetear edición
          if (indiceEdicion === idx) {
            indiceEdicion = -1;
            limpiarCamposDetalle();
            document.getElementById("btnAgregarDetalle").textContent = "Agregar Detalle";
          }
          renderDetalle();
        }
      });
    });
  }

  // Guardar compra con confirmación
  document.getElementById("btnGuardarCompra").addEventListener("click", async () => {
    const id_proveedor = document.getElementById("id_proveedor").value;
    const total = parseFloat(document.getElementById("total_compra").value);

    if (!id_proveedor || detalleCompra.length === 0) {
      return alert("Selecciona proveedor y al menos un detalle");
    }
    if (isNaN(total) || total <= 0) {
      return alert("Debes ingresar un total válido mayor a cero.");
    }

    // Confirmación antes de enviar
    const confirmar = confirm("¿Los datos ingresados son correctos? ¿Desea continuar con la compra?");
    if (!confirmar) return;

    const res = await fetch("./controllers/CompraController.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        action: "registrar_compra",
        id_compra: document.getElementById("id_compra").value.trim(),
        id_proveedor,
        total,
        detalle: detalleCompra
      })
    });

    const data = await res.json();
    alert(data.mensaje);
    if (data.success) location.reload();
  });

  // Cargar selects
  async function cargarProveedores() {
    const res = await fetch('./controllers/ProveedorController.php');
    const data = await res.json();
    const select = document.getElementById('id_proveedor');
    select.innerHTML = '<option value="">-- Seleccione --</option>' +
      data.map(p => `<option value="${p.Id_Proveedor}">${p.Nombre}</option>`).join('');
  }

  async function cargarMaterias() {
    const res = await fetch('./controllers/MateriaPrimaController.php');
    const data = await res.json();
    const select = document.getElementById('id_materia');
    select.innerHTML = '<option value="">-- Seleccione --</option>' +
      data.map(m => `<option value="${m.Id_MateriaPrima}">${m.Nombre_MateriaPrima}</option>`).join('');
  }

  cargarProveedores();
  cargarMaterias();
  renderDetalle(); // inicializar tabla vacía
});
