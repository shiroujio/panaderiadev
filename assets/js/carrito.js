document.addEventListener("DOMContentLoaded", () => {
  // Verifica sesión activa
  fetch("./controllers/usuarioActivo.php", { credentials: "include" })
    .then(res => {
      if (!res.ok) throw new Error(`HTTP status ${res.status}`);
      return res.json();
    })
    .then(data => {
      if (!data.activo) {
        alert("Debes iniciar sesión para ver el carrito.");
        window.location.href = "inicio_sesion.html";
        return;
      }
      cargarMetodosPago();
      cargarCarrito();

      const btnFinalizar = document.getElementById("finalizarCompraBtn");
      if (btnFinalizar) btnFinalizar.addEventListener("click", finalizarCompra);
    })
    .catch(error => {
      console.error("Error al verificar sesión:", error);
      alert("Error al verificar sesión.");
      window.location.href = "inicio_sesion.html";
    });
});

// Inicializar carrito global desde localStorage o vacío
window.carrito = JSON.parse(localStorage.getItem("carrito")) || [];

function cargarCarrito() {
  console.log("Cargando carrito desde localStorage:", JSON.parse(localStorage.getItem("carrito")));


  const cont = document.getElementById("carritoItems");
  const totalElem = document.getElementById("totalCarrito");
  const btnFinalizar = document.getElementById("finalizarCompraBtn");

  if (!window.carrito.length) {
    cont.innerHTML = "<p>El carrito está vacío.</p>";
    totalElem.textContent = "C$0.00";
    if (btnFinalizar) btnFinalizar.disabled = true;
    return;
  }

  if (btnFinalizar) btnFinalizar.disabled = false;

  let total = 0;
  const filas = window.carrito.map((item, i) => {
    const precioNum = parseFloat(item.precio) || 0;
    const subtotal = precioNum * item.cantidad;
    total += subtotal;
    return `
      <tr>
        <td><img src="assets/imagenes/${item.Imagen || "default.png"}" class="img-carrito" alt="${item.nombre}" /></td>
        <td>${item.nombre}</td>
        <td>
          <button data-i="${i}" class="btn-disminuir" title="Disminuir cantidad">-</button>
          ${item.cantidad}
          <button data-i="${i}" class="btn-aumentar" title="Aumentar cantidad">+</button>
        </td>
        <td>C$${subtotal.toFixed(2)}</td>
        <td><button data-i="${i}" class="btn-eliminar" title="Eliminar producto">Eliminar</button></td>
      </tr>`;
  }).join("");

  cont.innerHTML = `<table class="tabla-carrito">
    <thead><tr><th></th><th>Producto</th><th>Cant</th><th>Subtotal</th><th></th></tr></thead>
    <tbody>${filas}</tbody>
  </table>`;

  totalElem.textContent = `C$${total.toFixed(2)}`;

  cont.querySelectorAll(".btn-aumentar").forEach(btn =>
    btn.addEventListener("click", () => cambiarCantidad(parseInt(btn.dataset.i), +1))
  );
  cont.querySelectorAll(".btn-disminuir").forEach(btn =>
    btn.addEventListener("click", () => cambiarCantidad(parseInt(btn.dataset.i), -1))
  );
  cont.querySelectorAll(".btn-eliminar").forEach(btn =>
    btn.addEventListener("click", () => eliminarItem(parseInt(btn.dataset.i)))
  );
}

function cambiarCantidad(i, delta) {
  const item = window.carrito[i];
  if (!item) return;

  const nuevaCantidad = item.cantidad + delta;

  if (nuevaCantidad < 1) {
    alert("La cantidad no puede ser menor a 1.");
    return;
  }
  if (typeof item.stock === "number" && nuevaCantidad > item.stock) {
    alert(`No hay suficiente stock para "${item.nombre}". Stock disponible: ${item.stock}.`);
    return;
  }

  item.cantidad = nuevaCantidad;
  guardarYMostrar();
}

function eliminarItem(i) {
  if (!window.carrito[i]) return;
  if (confirm(`¿Eliminar "${window.carrito[i].nombre}" del carrito?`)) {
    window.carrito.splice(i, 1);
    guardarYMostrar();
  }
}

function guardarYMostrar() {
  localStorage.setItem("carrito", JSON.stringify(window.carrito));
  cargarCarrito();
}

function cargarMetodosPago() {
  fetch("./controllers/MetodoPagoController.php")
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        const select = document.getElementById("metodoPagoSelect");
        select.innerHTML = '<option value="">Seleccione</option>';
        data.metodos.forEach(mp => {
          const option = document.createElement("option");
          option.value = mp.Id_Pago;
          option.textContent = mp.Forma_Pago;
          select.appendChild(option);
        });
      } else {
        alert("No hay métodos de pago disponibles");
      }
    })
    .catch(err => console.error("Error al cargar métodos de pago:", err));
}
function finalizarCompra() {
  const metodoPagoSelect = document.getElementById("metodoPagoSelect");
  const id_pago = parseInt(metodoPagoSelect.value);

  if (isNaN(id_pago) || id_pago <= 0) {
    alert("Selecciona un método de pago válido");
    return;
  }

  if (!window.carrito.length) {
    alert("El carrito está vacío");
    return;
  }

  const detalles = window.carrito.map(item => ({
    id_producto: item.id,
    precio_unitario: parseFloat(item.precio) || 0,
    cantidad: item.cantidad,
  }));

  fetch("./controllers/CarritoController.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    credentials: "include",
    body: JSON.stringify({ id_pago, detalles }),
  })
    .then(res => res.json())
    .then(data => {
      console.log("Respuesta del servidor:", data);

      // ✅ Compra exitosa
      if (data.success) {
        alert("Compra realizada con éxito");

        window.carrito = [];
        localStorage.removeItem("carrito");
        cargarCarrito();

        if (Array.isArray(data.factura)) {
          mostrarFactura(data.factura);
        }
        return;
      }

      // ⚠️ El servidor corrigió el carrito (por ejemplo: productos eliminados o cambio de stock)
     if (Array.isArray(data.carrito_actualizado)) {
  alert(data.message || "El carrito fue ajustado por cambios en el stock o productos descontinuados.");

  // Reconstruir carrito local con cantidades y stock reales
  window.carrito = data.carrito_actualizado.map(p => {
  const anterior = window.carrito.find(a => a.id == p.id_producto);
  return {
    id: String(p.id_producto),
    nombre: p.nombre || "Producto",
    precio: parseFloat(p.precio_unitario).toFixed(2),
    cantidad: p.cantidad,
    stock: p.stock ?? p.cantidad,
    Imagen: anterior?.Imagen || "default.png"
  };
});


  // Guardar en localStorage y actualizar vista
  guardarYMostrar();

  return; // Muy importante para no mostrar alerta de error abajo
}

      // ❌ Error inesperado
      alert("Error: " + (data.message || "Error inesperado"));
    })
    .catch(err => {
      console.error("Error al finalizar compra:", err);
      alert("Error al enviar la compra.");
    });
}



function mostrarFactura(factura) {
  const cont = document.getElementById("facturaSection");
  if (!cont) {
    console.error("No existe el contenedor #facturaSection en el DOM");
    return;
  }

  if (!factura || factura.length === 0) {
    cont.innerHTML = "<p>No se encontró la factura.</p>";
    cont.style.display = "block";
    return;
  }

  const cabecera = factura[0];
  let total = 0;
  const [fecha, hora] = cabecera.Fecha.split(" ");

  const filas = factura.map(r => {
    const precio = parseFloat(r.Precio_Unitario);
    const subtotal = r.Cantidad * precio;
    total += subtotal;
    return `
      <tr>
        <td>${r.Nombre_Producto}</td>
        <td>${r.Cantidad}</td>
        <td>C$${precio.toFixed(2)}</td>
        <td>C$${subtotal.toFixed(2)}</td>
      </tr>`;
  }).join("");

  cont.innerHTML = `
    <h2>Factura #${cabecera.Id_Venta}</h2>
    <p><strong>Fecha:</strong> ${fecha}</p>
    <p><strong>Hora:</strong> ${hora}</p>
    <p><strong>Método de Pago:</strong> ${cabecera.Metodo}</p>

    <table>
      <thead>
        <tr><th>Producto</th><th>Cantidad</th><th>Precio Unitario</th><th>Subtotal</th></tr>
      </thead>
      <tbody>${filas}</tbody>
      <tfoot>
        <tr>
          <td colspan="3" style="text-align:right"><strong>Total:</strong></td>
          <td><strong>C$${total.toFixed(2)}</strong></td>
        </tr>
      </tfoot>
    </table>

    <button id="cerrarFacturaBtn">Cerrar factura</button>
  `;
  cont.style.display = "block";

  const cerrarBtn = document.getElementById("cerrarFacturaBtn");
  if (cerrarBtn) cerrarBtn.addEventListener("click", () => {
    cont.style.display = "none";
    cont.innerHTML = "";
  });
}
