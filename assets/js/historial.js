document.addEventListener("DOMContentLoaded", async () => {
  const historialCont = document.getElementById("historialContainer");
  const facturaCont = document.getElementById("facturaSection"); // mismo contenedor que usas para mostrar factura

  try {
    const res = await fetch('./controllers/HistorialController.php');
    const data = await res.json();

    if (!data.success || !data.historial.length) {
      historialCont.innerHTML = "<p>No hay historial de compras.</p>";
      return;
    }

    // Mostrar tabla historial
    const tabla = document.createElement('table');
    tabla.innerHTML = `
      <thead>
        <tr>
          <th>ID</th><th>Fecha</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        ${data.historial.map(row => `
          <tr>
            <td>${row.Id_Venta}</td>
            <td>${row.Fecha}</td>
            <td><button class="ver-factura" data-id="${row.Id_Venta}">Ver factura</button></td>
          </tr>
        `).join('')}
      </tbody>
    `;
    historialCont.appendChild(tabla);

    historialCont.querySelectorAll(".ver-factura").forEach(btn => {
      btn.addEventListener("click", async () => {
        const id = btn.dataset.id;
        try {
          const res = await fetch('./controllers/HistorialController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_venta: id })
          });
          const data = await res.json();

          if (data.success && data.factura.length) {
            // Ocultar historial y mostrar factura usando tu función
            historialCont.style.display = "none";
            mostrarFactura(data.factura);
          } else {
            facturaCont.innerHTML = "<p>Error al cargar la factura.</p>";
            facturaCont.style.display = "block";
          }
        } catch (error) {
          facturaCont.innerHTML = "<p>Error de conexión.</p>";
          facturaCont.style.display = "block";
          console.error(error);
        }
      });
    });
  } catch (e) {
    historialCont.innerHTML = "<p>Error al cargar el historial.</p>";
    console.error(e);
  }
});

function mostrarFactura(factura) {
  const cont = document.getElementById("facturaSection");
  console.log('Contenedor factura:', cont);
  if (!cont) {
    console.error("No existe el contenedor #facturaSection en el DOM");
    return;
  }

  cont.innerHTML = "";

  if (!factura || factura.length === 0) {
    cont.innerHTML = "<p>No se encontró la factura.</p>";
    cont.style.display = "block";
    return;
  }

  const cabecera = factura[0];
  let total = 0;

  // Separar fecha y hora
  const [fecha, hora] = cabecera.Fecha.split(" ");

  const filas = factura
    .map((r) => {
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
    })
    .join("");

  const htmlFactura = `
    <h2>Factura #${cabecera.Id_Venta}</h2>
    <p><strong>Fecha:</strong> ${fecha}</p>
    <p><strong>Hora:</strong> ${hora}</p>
    <p><strong>Método de Pago:</strong> ${cabecera.Metodo}</p>

    <table>
      <thead>
        <tr>
          <th>Producto</th>
          <th>Cantidad</th>
          <th>Precio Unitario</th>
          <th>Subtotal</th>
        </tr>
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

  cont.innerHTML = htmlFactura;
  cont.style.display = "block";

  // Al cerrar la factura, vuelve a mostrar historial y limpia factura
  const cerrarBtn = document.getElementById("cerrarFacturaBtn");
  if (cerrarBtn) {
    cerrarBtn.addEventListener("click", () => {
      cont.style.display = "none";
      cont.innerHTML = "";
      const historialCont = document.getElementById("historialContainer");
      if (historialCont) {
        historialCont.style.display = "block";
      }
    });
  }
}
