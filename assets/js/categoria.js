// Función global para editar categoría
function editarCategoria(id, nombre, estado) {
  const mensaje = document.getElementById("mensaje");
  const btnGuardar = document.getElementById("btnGuardar");
  const btnCancelar = document.getElementById("btnCancelar");

  if (estado === "inactivo") {
    mensaje.style.color = "red";
    mensaje.textContent = "No se puede editar una categoría inactiva";
    return;
  }

  mensaje.textContent = "";
  document.getElementById("idCategoria").value = id;
  document.getElementById("nombreCategoria").value = nombre;

  // Habilitar botones Guardar y Cancelar visual y funcionalmente
  btnGuardar.disabled = false;
  btnGuardar.style.opacity = "1";
  btnGuardar.style.cursor = "pointer";

  btnCancelar.disabled = false;
  btnCancelar.style.opacity = "1";
  btnCancelar.style.cursor = "pointer";
}

document.addEventListener("DOMContentLoaded", () => {
  cargarCategorias();

  const btnGuardar = document.getElementById("btnGuardar");
  const btnCancelar = document.getElementById("btnCancelar");
  const btnNuevo = document.getElementById("btnNuevo");
  const mensaje = document.getElementById("mensaje");
  const form = document.getElementById("formCategoria");

  // Deshabilitar botones Guardar y Cancelar inicialmente
  [btnGuardar, btnCancelar].forEach(btn => {
    btn.disabled = true;
    btn.style.opacity = "0.5";
    btn.style.cursor = "not-allowed";
  });

  // Activar formulario al hacer clic en "Agregar nueva categoría"
  btnNuevo.addEventListener("click", () => {
    form.reset();
    document.getElementById("idCategoria").value = "";
    mensaje.textContent = "";

    // Habilitar botones
    btnGuardar.disabled = false;
    btnGuardar.style.opacity = "1";
    btnGuardar.style.cursor = "pointer";

    btnCancelar.disabled = false;
    btnCancelar.style.opacity = "1";
    btnCancelar.style.cursor = "pointer";
  });

  // Evento para Cancelar edición
  btnCancelar.addEventListener("click", () => {
    form.reset();
    mensaje.textContent = "";
    [btnGuardar, btnCancelar].forEach(btn => {
      btn.disabled = true;
      btn.style.opacity = "0.5";
      btn.style.cursor = "not-allowed";
    });
  });

  // Guardar (agregar o editar)
  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const id = document.getElementById("idCategoria").value;
    const nombre = document.getElementById("nombreCategoria").value.trim();

    if (!nombre) {
      mensaje.style.color = "red";
      mensaje.textContent = "Nombre requerido";
      return;
    }

    const formData = new FormData();
    formData.append("id", id);
    formData.append("nombre", nombre);

    try {
      const res = await fetch("./controllers/CategoriaController.php", {
        method: "POST",
        body: formData,
      });

      const data = await res.json();

      if (data.success) {
        mensaje.style.color = "green";
        mensaje.textContent = id ? "Categoría actualizada correctamente" : "Categoría agregada correctamente";
        form.reset();
        cargarCategorias();

        // Deshabilitar botones nuevamente
        [btnGuardar, btnCancelar].forEach(btn => {
          btn.disabled = true;
          btn.style.opacity = "0.5";
          btn.style.cursor = "not-allowed";
        });
      } else {
        mensaje.style.color = "red";
        mensaje.textContent = data.error;
      }
    } catch (e) {
      mensaje.style.color = "red";
      mensaje.textContent = "Error al comunicar con el servidor.";
    }
  });
});

// Cargar categorías en tabla
async function cargarCategorias() {
  const tbody = document.querySelector("#tablaCategorias tbody");
  tbody.innerHTML = "";

  try {
    const res = await fetch("./controllers/CategoriaController.php?accion=obtener");
    const data = await res.json();

    data.forEach(cat => {
      const estadoBtnTexto = cat.estado === "activo" ? "Dar de baja" : "Dar de alta";
      const estadoBtnColor = cat.estado === "activo" ? "red" : "green";
      const isActivo = cat.estado === "activo";

      const btnEditar = `
        <button 
          class="btn-editar" 
          onclick="editarCategoria(${cat.Id_Categoria}, \`${cat.Nombre_Categoria}\`, '${cat.estado}')" 
          id="btnEditar-${cat.Id_Categoria}" 
          ${!isActivo ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''}>
          Editar
        </button>`;

      const btnEstado = `
        <button 
          onclick="cambiarEstado(${cat.Id_Categoria})" 
          style="background-color:${estadoBtnColor};color:white;">
          ${estadoBtnTexto}
        </button>`;

      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>${cat.Id_Categoria}</td>
        <td>${cat.Nombre_Categoria}</td>
        <td>${cat.estado}</td>
        <td>${btnEditar} ${btnEstado}</td>`;
      tbody.appendChild(tr);
    });
  } catch (e) {
    console.error("Error cargando categorías", e);
  }
}

// Cambiar estado de categoría
async function cambiarEstado(id) {
  if (!confirm("¿Estás seguro de cambiar el estado de esta categoría?")) return;

  try {
    const formData = new FormData();
    formData.append("id", id);

    const res = await fetch("./controllers/CategoriaController.php?accion=cambiarEstado", {
      method: "POST",
      body: formData,
    });

    const data = await res.json();

    if (data.success) {
      cargarCategorias();
    } else {
      alert("Error: " + data.error);
    }
  } catch (e) {
    alert("Error al cambiar el estado");
  }
}
