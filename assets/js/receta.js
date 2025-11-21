async function cargarProductos() {
  const res = await fetch("controllers/RecetaController.php?productos=1");
  const data = await res.json();
  const select = document.getElementById("productoSelect");
  select.innerHTML = "";
  data.forEach(p => {
    const opt = document.createElement("option");
    opt.value = p.Id_Producto;
    opt.textContent = `(${p.Id_Producto}) ${p.Nombre_Producto}`; // <--- aquí
    select.appendChild(opt);
  });
}


async function cargarMaterias() {
  const res = await fetch("controllers/RecetaController.php?materias=1");
  const data = await res.json();
  const select = document.getElementById("materiaSelect");
  select.innerHTML = "";
  data.forEach(mp => {
    const opt = document.createElement("option");
    opt.value = mp.Id_MateriaPrima;
    opt.textContent = `(${mp.Id_MateriaPrima}) ${mp.Nombre_MateriaPrima}`; // Corregido
    select.appendChild(opt);
  });
}

async function guardarReceta() {
  const id_producto = document.getElementById("productoSelect").value;
  const id_materia = document.getElementById("materiaSelect").value;
  const cantidad = document.getElementById("cantidadInput").value;

  // Validaciones básicas
  if (!cantidad || isNaN(cantidad) || parseInt(cantidad) <= 0) {
    alert("⚠️ La cantidad debe ser un número mayor que cero.");
    return;
  }
  if (!id_producto || !id_materia) {
    alert("⚠️ Debes seleccionar un producto y una materia prima.");
    return;
  }

  try {
    const res = await fetch("controllers/RecetaController.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        id_producto: parseInt(id_producto),
        id_materia: parseInt(id_materia),
        cantidad: parseInt(cantidad)
      })
    });

    const data = await res.json();

    // Aquí muestras el mensaje exacto que llega del backend
    if (data.success) {
      alert("✅ " + data.message);
    } else {
      alert("❌ " + data.message);
    }
  } catch (error) {
    alert("❌ Error al conectar con el servidor.");
    console.error(error);
  }
}


// Asegúrate de que las funciones se ejecuten una vez que todo el DOM esté cargado
document.addEventListener("DOMContentLoaded", () => {
  cargarProductos();
  cargarMaterias();

  // Conectar el botón desde JS en vez de usar onclick en HTML
  document.getElementById("guardarBtn").addEventListener("click", guardarReceta);
});
