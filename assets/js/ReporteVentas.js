const fechaInicioInput = document.getElementById('fechaInicio');
const fechaFinInput = document.getElementById('fechaFin');

const hoy = new Date();
const primerDiaMes = new Date(hoy.getFullYear(), hoy.getMonth(), 1);

// Asigna fechas por defecto al cargar la página
fechaInicioInput.value = primerDiaMes.toISOString().slice(0, 10);
fechaFinInput.value = hoy.toISOString().slice(0, 10);

async function cargarReporteVentas(fechaInicio, fechaFin) {
  const contenedor = document.getElementById('reporteVentas');
  contenedor.innerHTML = 'Cargando reporte...';

  try {
    const res = await fetch(`./controllers/HistorialController.php?fechaInicio=${fechaInicio}&fechaFin=${fechaFin}`);
    const data = await res.json();

    if (!data.success) {
      contenedor.innerHTML = `Error: ${data.message || 'No se pudo obtener el reporte'}`;
      return;
    }

    // Aquí se usa correctamente data.data
    if (!Array.isArray(data.data) || data.data.length === 0) {
      contenedor.innerHTML = '<p>No hay ventas en ese rango de fechas.</p>';
      return;
    }

    let html = `
      <table border="1" cellpadding="5" cellspacing="0">
        <thead>
          <tr>
            <th>Id Venta</th>
            <th>Fecha</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio Unitario</th>
            <th>Total Producto</th>
            <th>Método de Pago</th>
          </tr>
        </thead>
        <tbody>
    `;

    for (const v of data.data) {
      const fechaSolo = v.Fecha ? v.Fecha.split(' ')[0] : '';

      html += `
        <tr>
          <td>${v.Id_Venta}</td>
          <td>${fechaSolo}</td>
          <td>${v.Nombre_Producto}</td>
          <td>${v.Cantidad_Total}</td>
          <td>$${parseFloat(v.Precio_Unitario).toFixed(2)}</td>
          <td>$${parseFloat(v.Total_Producto).toFixed(2)}</td>
          <td>${v.Metodo_Pago}</td>
        </tr>
      `;
    }

    html += `</tbody></table>`;
    contenedor.innerHTML = html;
  } catch (error) {
    contenedor.innerHTML = `<p>Error al cargar reporte.</p>`;
    console.error(error);
  }
}

document.getElementById('btnFiltrar').addEventListener('click', () => {
  const fechaInicio = fechaInicioInput.value;
  const fechaFin = fechaFinInput.value;
  if (!fechaInicio || !fechaFin) {
    alert('Seleccione ambas fechas');
    return;
  }
  cargarReporteVentas(fechaInicio, fechaFin);
});

// Carga inicial automática
window.onload = () => {
  cargarReporteVentas(fechaInicioInput.value, fechaFinInput.value);
};
